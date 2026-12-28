// Serverless port of cv-modern.php -> GET /api/cv returns generated PDF (same layout).
const REDIS_URL = process.env.UPSTASH_REDIS_REST_URL || process.env.KV_REST_API_URL || '';
const REDIS_TOKEN = process.env.UPSTASH_REDIS_REST_TOKEN || process.env.KV_REST_API_TOKEN || '';
const K_PORTFOLIO = 'pf:portfolio';

const GL = 500;
const W = {
  ' ': 278, '.': 278, ',': 278, '-': 333, '/': 278, '&': 667, "'": 191, '(': 333, ')': 333, ':': 278,
  a: 556, b: 556, c: 500, d: 556, e: 556, f: 278, g: 556, h: 556, i: 222, j: 222, k: 500, l: 222,
  m: 833, n: 556, o: 556, p: 556, q: 556, r: 333, s: 500, t: 278, u: 556, v: 500, w: 722, x: 500, y: 500, z: 500,
  J: 500, I: 278, W: 944, M: 833
};
for (const c of 'ABCDEFGHIJKLMNOPQRSTUVWXYZ') W[c] = 667;
for (const c of '0123456789') W[c] = 556;

const clean = (v) => String(v ?? '').replace(/[^\x20-\x7E]/g, '').replace(/[\\()]/g, (m) => '\\' + m);
const text = (x, y, size, v, font = 'F1', color = '0.08 0.16 0.27') => `${color} rg BT /${font} ${size} Tf 1 0 0 1 ${x} ${y} Tm (${clean(v)}) Tj ET\n`;
const line = (x1, y1, x2, y2) => `0.82 0.87 0.94 RG 0.7 w ${x1} ${y1} m ${x2} ${y2} l S\n`;
function textWidth(v, size) {
  let sum = 0;
  for (const ch of String(v)) sum += W[ch] ?? (ch === ch.toLowerCase() && ch !== ch.toUpperCase() ? GL : 556);
  return (sum * size) / 1000;
}
function wrapText(value, maxWidth, size) {
  const lines = [];
  let current = '';
  for (const word of String(value).split(' ')) {
    const candidate = current === '' ? word : `${current} ${word}`;
    if (current !== '' && textWidth(candidate, size) > maxWidth) { lines.push(current); current = word; }
    else current = candidate;
  }
  if (current !== '') lines.push(current);
  return lines;
}
function paragraph(x, y, size, value, maxWidth, font = 'F1', color = '0.08 0.16 0.27', leading = 16) {
  let out = '';
  wrapText(value, maxWidth, size).forEach((l, i) => { out += text(x, y - i * leading, size, l, font, color); });
  return out;
}

async function loadPortfolio() {
  if (!REDIS_URL || !REDIS_TOKEN) return {};
  try {
    const res = await fetch(REDIS_URL, {
      method: 'POST',
      headers: { Authorization: `Bearer ${REDIS_TOKEN}`, 'Content-Type': 'application/json' },
      body: JSON.stringify(['GET', K_PORTFOLIO])
    });
    if (!res.ok) return {};
    const data = await res.json();
    return data.result ? JSON.parse(data.result) : {};
  } catch { return {}; }
}

function buildPdf(data) {
  const name = String(data.name || 'Java Dewangga');
  const role = String(data.role || 'Software Quality Assurance');
  const email = String(data.email || 'pengetesants@gmail.com');
  const linkedin = String(data.linkedin || '');
  const instagram = String(data.instagram || '');

  let s = '0.05 0.13 0.24 rg 0 642 612 150 re f\n0.74 1 0.18 rg 50 680 5 72 re f\n';
  s += text(75, 735, 27, name, 'F2', '1 1 1');
  s += text(75, 710, 12, role, 'F1', '0.72 0.82 0.94');
  s += text(75, 674, 9, 'QUALITY ASSURANCE  /  BACKEND  /  CYBERSECURITY', 'F2', '0.74 1 0.18');

  s += text(50, 610, 9, 'PROFILE', 'F2', '0.18 0.44 0.88') + line(50, 600, 562, 600);
  s += paragraph(50, 578, 9, 'Software Quality Assurance professional with a foundation in backend development and cybersecurity. Focused on functional testing, API testing, clear defect reporting, and building reliable digital products with teams.', 150, 'F1', '0.08 0.16 0.27', 14);

  s += text(50, 480, 9, 'SKILLS AND TOOLS', 'F2', '0.18 0.44 0.88') + line(50, 470, 205, 470);
  const skills = ['Manual Testing', 'API Testing', 'Test Case Design', 'SDLC', 'Postman', 'Recable', 'Git', 'Automation with Appium', 'Android Studio', 'Backend Development', 'Cybersecurity'];
  let y = 448;
  for (const skill of skills) {
    s += `0.18 0.44 0.88 rg 50 ${y - 2} 4 4 re f\n` + text(62, y - 1, 9, skill);
    y -= 18;
  }
  s += text(50, 235, 9, 'CONTACT', 'F2', '0.18 0.44 0.88') + line(50, 225, 205, 225);
  s += text(50, 203, 9, email) + text(50, 185, 8, linkedin) + text(50, 169, 8, instagram);

  s += text(235, 610, 9, 'EXPERIENCE', 'F2', '0.18 0.44 0.88') + line(235, 600, 562, 600);
  const experiences = [
    ['DEC 2026 - PRESENT', 'Software Quality Assurance Apprentice', 'PT Tiga Serangkai Inti Corpora', 'Software testing, defect documentation, and quality collaboration across teams.'],
    ['SEP 2025 - JUL 2026', 'Backend Developer Intern', 'PT Tiga Serangkai Inti Corpora', 'Built backend web system for annual campus work plans and budget management.'],
    ['MAR - AUG 2025', 'Software Tester Intern', 'PT Tiga Serangkai Inti Corpora', 'Created test scenarios, tested features, and documented software defects.'],
    ['SEP 2024 - JAN 2025', 'Cyber Security MSIB', 'PT Bisa AI Academy', 'Strengthened cybersecurity fundamentals and systematic risk analysis.']
  ];
  y = 578;
  for (const e of experiences) {
    s += text(235, y, 8, e[0], 'F2', '0.18 0.44 0.88');
    s += text(235, y - 17, 11, e[1], 'F2');
    s += text(235, y - 33, 9, e[2], 'F1', '0.34 0.43 0.55');
    s += paragraph(235, y - 49, 9, e[3], 322, 'F1', '0.08 0.16 0.27', 14);
    y -= 86;
  }
  s += text(235, 190, 9, 'COMMUNITY AND LEADERSHIP', 'F2', '0.18 0.44 0.88') + line(235, 180, 562, 180);
  s += text(235, 160, 9, 'Community of Information Technology', 'F2');
  s += text(235, 145, 8, 'Member, Vice Chair, and Chair | 2022 - 2025', 'F1', '0.34 0.43 0.55');
  s += text(235, 120, 9, 'Event Organizer Pelatihan Masyarakat | June 2026 - Present');
  s += text(235, 104, 8, 'Social media team - UKM TSU Sport', 'F1', '0.34 0.43 0.55');

  const objects = [
    '<< /Type /Catalog /Pages 2 0 R >>',
    '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
    '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
    '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
    '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>',
    `<< /Length ${Buffer.byteLength(s, 'latin1')} >>\nstream\n${s}endstream`
  ];
  let pdf = '%PDF-1.4\n%\xE2\xE3\xCF\xD3\n';
  const offsets = [0];
  objects.forEach((obj, n) => {
    offsets.push(Buffer.byteLength(pdf, 'latin1'));
    pdf += `${n + 1} 0 obj\n${obj}\nendobj\n`;
  });
  const xref = Buffer.byteLength(pdf, 'latin1');
  pdf += `xref\n0 ${objects.length + 1}\n0000000000 65535 f \n`;
  for (let i = 1; i <= objects.length; i++) pdf += String(offsets[i]).padStart(10, '0') + ' 00000 n \n';
  pdf += `trailer\n<< /Size ${objects.length + 1} /Root 1 0 R >>\nstartxref\n${xref}\n%%EOF`;
  return Buffer.from(pdf, 'latin1');
}

export default async function handler(req, res) {
  const data = await loadPortfolio();
  const pdf = buildPdf(data);
  res.writeHead(200, {
    'Content-Type': 'application/pdf',
    'Content-Disposition': 'attachment; filename="Java-Dewangga-CV.pdf"',
    'Content-Length': pdf.length,
    'Cache-Control': 'no-store'
  });
  res.end(pdf);
}
