// Serverless port of api.php. Storage = Upstash Redis REST (env from Vercel KV / Upstash integration).
import crypto from 'node:crypto';

const REDIS_URL = process.env.UPSTASH_REDIS_REST_URL || process.env.KV_REST_API_URL || '';
const REDIS_TOKEN = process.env.UPSTASH_REDIS_REST_TOKEN || process.env.KV_REST_API_TOKEN || '';
const ADMIN_PASSWORD = process.env.PORTFOLIO_ADMIN_PASSWORD || 'admin123';
const SECRET = process.env.PORTFOLIO_SESSION_SECRET || crypto.createHash('sha256').update('pf-session:' + ADMIN_PASSWORD).digest('hex');

const DEFAULTS = {
  name: 'Nama Kamu',
  role: 'Software Quality Assurance',
  bio: 'Saya software quality assurance yang senang membedah alur, menemukan celah, dan membantu tim mengirim produk digital dengan lebih yakin.',
  about: 'Berangkat dari dunia backend dan cybersecurity, saya menemukan bahwa produk yang baik bukan cuma soal bisa berjalan—tetapi juga soal dapat dipercaya.',
  email: 'example@email.com',
  linkedin: '#', github: '#', instagram: '#', photo: ''
};

const K_PORTFOLIO = 'pf:portfolio';
const K_MESSAGES = 'pf:messages';
const K_VISITS = 'pf:visits';

async function redis(cmd) {
  if (!REDIS_URL || !REDIS_TOKEN) throw new Error('Storage belum dikonfigurasi (UPSTASH/KV env kosong).');
  const res = await fetch(REDIS_URL, {
    method: 'POST',
    headers: { Authorization: `Bearer ${REDIS_TOKEN}`, 'Content-Type': 'application/json' },
    body: JSON.stringify(cmd)
  });
  if (!res.ok) throw new Error('Redis error ' + res.status);
  const data = await res.json();
  return data.result;
}
const getJson = async (key, fallback) => {
  const raw = await redis(['GET', key]);
  if (!raw) return fallback;
  try { const v = JSON.parse(raw); return v ?? fallback; } catch { return fallback; }
};
const setJson = (key, value) => redis(['SET', key, JSON.stringify(value)]);

function isoJakarta(d = new Date()) {
  const t = new Date(d.getTime() + 7 * 3600 * 1000);
  return t.toISOString().replace(/\.\d{3}Z$/, '+07:00');
}
function parseTime(s) { const v = Date.parse(s || ''); return Number.isNaN(v) ? false : v; }

function send(res, payload, status = 200, extraHeaders = {}) {
  res.writeHead(status, { 'Content-Type': 'application/json; charset=utf-8', 'Access-Control-Allow-Origin': '*', 'Cache-Control': 'no-store', ...extraHeaders });
  res.end(JSON.stringify(payload));
}

function readBody(req) {
  return new Promise((resolve) => {
    const chunks = [];
    req.on('data', (c) => chunks.push(c));
    req.on('end', () => resolve(Buffer.concat(chunks).toString('utf8').replace(/^\uFEFF/, '')));
    req.on('error', () => resolve(''));
  });
}
function parseJson(text) { try { return JSON.parse(text); } catch { return null; } }

function cookies(req) {
  const out = {};
  for (const part of String(req.headers.cookie || '').split(';')) {
    const i = part.indexOf('=');
    if (i > 0) out[part.slice(0, i).trim()] = decodeURIComponent(part.slice(i + 1).trim());
  }
  return out;
}
function sign(exp) { return crypto.createHmac('sha256', SECRET).update(String(exp)).digest('hex').slice(0, 32); }
function makeToken() {
  const exp = Date.now() + 7 * 24 * 3600 * 1000;
  return `${exp}.${sign(exp)}`;
}
function isAdmin(req) {
  const token = cookies(req).pf_admin;
  if (!token) return false;
  const [exp, sig] = token.split('.');
  if (!exp || !sig || Number(exp) < Date.now()) return false;
  return sig === sign(exp);
}
function cookieHeader(token, maxAge) {
  return `pf_admin=${token}; Path=/; HttpOnly; SameSite=Lax; Secure; Max-Age=${maxAge}`;
}

function clientIp(req) { return (req.headers['x-forwarded-for'] || '').split(',')[0].trim() || 'unknown'; }
function ipHash(req) { return crypto.createHash('sha256').update(clientIp(req) + 'portofolio').digest('hex'); }

export default async function handler(req, res) {
  if (req.method === 'OPTIONS') {
    res.writeHead(204, {
      'Access-Control-Allow-Origin': '*',
      'Access-Control-Allow-Headers': 'Content-Type',
      'Access-Control-Allow-Methods': 'GET, POST, OPTIONS'
    });
    return res.end();
  }

  const url = new URL(req.url, 'http://localhost');
  const action = url.searchParams.get('action') || '';
  if (action === 'envcheck') {
    return send(res, { ok: true, env: Object.keys(process.env).filter((k) => /KV|UPSTASH|REDIS/i.test(k)).sort() });
  }
  const method = req.method || 'GET';
  const bodyText = method === 'POST' ? await readBody(req) : '';
  const body = bodyText ? parseJson(bodyText) : null;

  try {
    if (action === 'contact') {
      if (!body || typeof body !== 'object') return send(res, { ok: false, message: 'Data pesan tidak valid.' }, 400);
      if (String(body.website || '').trim() !== '') return send(res, { ok: true, message: 'Pesan diterima.' });
      const name = String(body.name || '').trim();
      const email = String(body.email || '').trim();
      const text = String(body.message || '').trim();
      if (!name || name.length > 80 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || email.length > 160 || !text || text.length > 2000) {
        return send(res, { ok: false, message: 'Mohon isi nama, email, dan pesan dengan benar.' }, 422);
      }
      const messages = await getJson(K_MESSAGES, []);
      const hash = ipHash(req);
      const recent = messages.some((m) => (m.ip_hash || '') === hash && parseTime(m.created_at) > Date.now() - 60000);
      if (recent) return send(res, { ok: false, message: 'Tunggu sebentar sebelum mengirim pesan lagi.' }, 429);
      messages.push({
        id: crypto.randomBytes(8).toString('hex'),
        name, email, message: text,
        created_at: isoJakarta(),
        ip_hash: hash,
        user_agent: String(req.headers['user-agent'] || '').slice(0, 500)
      });
      const cutoff = Date.now() - 90 * 24 * 3600 * 1000;
      const kept = messages.filter((m) => { const t = parseTime(m.created_at); return t === false || t >= cutoff; }).slice(-200);
      await setJson(K_MESSAGES, kept);
      return send(res, { ok: true, message: 'Pesan berhasil dikirim. Terima kasih!' });
    }

    if (action === 'visit') {
      if (!body || typeof body !== 'object') return send(res, { ok: false, message: 'Visit payload tidak valid.' }, 400);
      const now = Math.floor(Date.now() / 1000);
      const started = body.started_at ? parseInt(body.started_at, 10) : now;
      const record = {
        id: crypto.randomBytes(8).toString('hex'),
        visitor_name: String(body.visitor_name || '').trim() || 'Anonymous',
        gender: null,
        page: String(body.page || '').trim() || 'home',
        started_at: isoJakarta(new Date((started > 0 ? started : now) * 1000)),
        ended_at: isoJakarta(new Date(now * 1000)),
        duration_seconds: Math.max(0, Math.min(86400, parseInt(body.duration_seconds ?? (now - started), 10) || 0)),
        referrer: String(req.headers.referer || body.referrer || 'Direct').slice(0, 500),
        user_agent: String(req.headers['user-agent'] || '').slice(0, 500),
        ip_hash: ipHash(req),
        screen: String(body.screen || 'unknown').slice(0, 40),
        language: String(body.language || 'unknown').slice(0, 40)
      };
      const visits = await getJson(K_VISITS, []);
      visits.push(record);
      const cutoff = Date.now() - 90 * 24 * 3600 * 1000;
      const kept = visits.filter((v) => { const t = parseTime(v.started_at); return t === false || t >= cutoff; }).slice(-500);
      await setJson(K_VISITS, kept);
      return send(res, { ok: true });
    }

    if (action === 'messages') {
      if (!isAdmin(req)) return send(res, { ok: false, message: 'Login admin diperlukan.' }, 401);
      const messages = (await getJson(K_MESSAGES, [])).slice().reverse().slice(0, 100).map((m) => ({
        name: m.name || 'Anonymous', email: m.email || '', message: m.message || '', created_at: m.created_at || ''
      }));
      return send(res, { ok: true, messages });
    }

    if (action === 'stats') {
      if (!isAdmin(req)) return send(res, { ok: false, message: 'Login admin diperlukan.' }, 401);
      const visits = (await getJson(K_VISITS, [])).slice().reverse();
      const by_page = {};
      let totalDuration = 0;
      for (const v of visits) { by_page[v.page] = (by_page[v.page] || 0) + 1; totalDuration += parseInt(v.duration_seconds || 0, 10) || 0; }
      return send(res, {
        ok: true,
        summary: { total: visits.length, average_duration: visits.length ? Math.round(totalDuration / visits.length) : 0, by_page },
        visits: visits.slice(0, 100)
      });
    }

    if (action === 'me') return send(res, { ok: true, authenticated: isAdmin(req) });

    if (action === 'login') {
      const password = body && typeof body === 'object' ? String(body.password ?? '') : '';
      const a = Buffer.from(password), b = Buffer.from(ADMIN_PASSWORD);
      if (a.length !== b.length || !crypto.timingSafeEqual(a, b)) return send(res, { ok: false, message: 'Password admin salah.' }, 401);
      return send(res, { ok: true, message: 'Login admin berhasil.' }, 200, { 'Set-Cookie': cookieHeader(makeToken(), 7 * 24 * 3600) });
    }

    if (action === 'logout') {
      return send(res, { ok: true }, 200, { 'Set-Cookie': cookieHeader('', 0) });
    }

    if (method === 'GET') {
      const data = await getJson(K_PORTFOLIO, {});
      return send(res, { ok: true, data: { ...DEFAULTS, ...data } });
    }

    if (!isAdmin(req)) return send(res, { ok: false, message: 'Login admin diperlukan untuk mengubah portfolio.' }, 401);
    if (!body || typeof body !== 'object') return send(res, { ok: false, message: 'Payload JSON tidak valid.' }, 400);
    const current = await getJson(K_PORTFOLIO, {});
    const next = { ...DEFAULTS, ...current };
    for (const key of Object.keys(DEFAULTS)) {
      if (Object.prototype.hasOwnProperty.call(body, key) && typeof body[key] === 'string') next[key] = body[key].trim();
    }
    await setJson(K_PORTFOLIO, next);
    return send(res, { ok: true, data: next, message: 'Portfolio berhasil disimpan di server.' });
  } catch (err) {
    return send(res, { ok: false, message: String(err && err.message ? err.message : err) }, 500);
  }
}
