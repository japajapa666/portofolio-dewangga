// Shared helpers: Upstash REST + admin auth (scrypt password in Redis, random session secret).
import crypto from 'node:crypto';

export const REDIS_URL = process.env.UPSTASH_REDIS_REST_URL || process.env.KV_REST_API_URL || '';
export const REDIS_TOKEN = process.env.UPSTASH_REDIS_REST_TOKEN || process.env.KV_REST_API_TOKEN || '';
export const K_PASS = 'pf:admin_pass';
export const K_SECRET = 'pf:sess';

export async function redis(cmd) {
  if (!REDIS_URL || !REDIS_TOKEN) throw new Error('Storage belum dikonfigurasi (UPSTASH/KV env kosong).');
  const res = await fetch(REDIS_URL, {
    method: 'POST',
    headers: { Authorization: `Bearer ${REDIS_TOKEN}`, 'Content-Type': 'application/json' },
    body: JSON.stringify(cmd)
  });
  if (!res.ok) throw new Error('Redis error ' + res.status);
  return (await res.json()).result;
}
export const getJson = async (key, fallback) => {
  const raw = await redis(['GET', key]);
  if (!raw) return fallback;
  try { return JSON.parse(raw) ?? fallback; } catch { return fallback; }
};
export const setJson = (key, value) => redis(['SET', key, JSON.stringify(value)]);

export function hashPassword(password) {
  const salt = crypto.randomBytes(16).toString('hex');
  const hash = crypto.scryptSync(password, salt, 32).toString('hex');
  return `scrypt$${salt}$${hash}`;
}
export function checkPassword(password, stored) {
  const [scheme, salt, hash] = String(stored || '').split('$');
  if (scheme !== 'scrypt' || !salt || !hash) return false;
  const a = crypto.scryptSync(String(password), salt, 32);
  const b = Buffer.from(hash, 'hex');
  return a.length === b.length && crypto.timingSafeEqual(a, b);
}

export async function getStoredPassword() {
  return (await redis(['GET', K_PASS])) || null;
}
export async function verifySync(password) {
  const stored = await getStoredPassword();
  if (stored) return checkPassword(password, stored);
  const fallback = process.env.PORTFOLIO_ADMIN_PASSWORD || 'admin123';
  const a = Buffer.from(String(password)); const b = Buffer.from(fallback);
  return a.length === b.length && crypto.timingSafeEqual(a, b);
}
export async function getSecret() {
  if (process.env.PORTFOLIO_SESSION_SECRET) return process.env.PORTFOLIO_SESSION_SECRET;
  let s = await redis(['GET', K_SECRET]);
  if (!s) {
    s = crypto.randomBytes(32).toString('hex');
    const ok = await redis(['SET', K_SECRET, s, 'NX']);
    if (ok !== 'OK') s = (await redis(['GET', K_SECRET])) || s;
  }
  return s;
}
export const signToken = (secret, exp) => crypto.createHmac('sha256', secret).update(String(exp)).digest('hex').slice(0, 32);
export async function makeToken() {
  const exp = Date.now() + 7 * 24 * 3600 * 1000;
  return `${exp}.${signToken(await getSecret(), exp)}`;
}
export function cookieToken(req) {
  for (const part of String(req.headers.cookie || '').split(';')) {
    const i = part.indexOf('=');
    if (i > 0 && part.slice(0, i).trim() === 'pf_admin') return decodeURIComponent(part.slice(i + 1).trim());
  }
  return '';
}
export async function isAdmin(req) {
  const token = cookieToken(req);
  if (!token) return false;
  const [exp, sig] = token.split('.');
  if (!exp || !sig || Number(exp) < Date.now()) return false;
  try { return sig === signToken(await getSecret(), exp); } catch { return false; }
}
export const cookieHeader = (token, maxAge) =>
  `pf_admin=${token}; Path=/; HttpOnly; SameSite=Lax; Secure; Max-Age=${maxAge}`;
