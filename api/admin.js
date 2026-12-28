// /admin.php -> password gate, then admin page (served only to authenticated admin).
import { isAdmin } from '../lib/auth.js';
import adminPage from '../lib/adminPage.js';

const GATE = `<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Admin &mdash; Java Dewangga</title>
<link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:linear-gradient(135deg,#d6e6fb,#e8effb 46%,#d9e7f8);font-family:Manrope,Arial;color:#11233d}
.card{width:min(360px,92vw);background:#fff;border:1px solid #dce5f2;border-radius:18px;padding:26px;box-shadow:0 20px 50px #0b1f3a1a}
h1{margin:0 0 6px;font-size:22px;letter-spacing:-.04em}
p{margin:0 0 18px;font-size:12px;color:#637694}
label{display:block;font-size:11px;font-weight:700;color:#304866;margin-bottom:6px}
input{width:100%;padding:11px 13px;border:1px solid #c8d8ed;border-radius:10px;font:inherit;font-size:13px}
button{margin-top:14px;width:100%;padding:11px 15px;border:0;border-radius:10px;background:#2f70ff;color:#fff;font:inherit;font-size:12px;font-weight:800;cursor:pointer}
.msg{margin:12px 0 0;font-size:12px;color:#c0392b;min-height:16px}
</style></head>
<body>
<form class="card" id="f">
<h1>Admin area</h1>
<p>Masukkan password admin untuk membuka dashboard, statistik, dan editor portfolio.</p>
<label for="p">Password</label>
<input id="p" name="password" type="password" autocomplete="current-password" required autofocus>
<button type="submit">Masuk</button>
<p class="msg" id="m"></p>
</form>
<script>
document.getElementById('f').onsubmit=async (e) => { e.preventDefault();
const m=document.getElementById('m');m.textContent='';
const r=await fetch('api.php?action=login',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({password:document.getElementById('p').value})});
const j=await r.json();
if(!r.ok){m.textContent=j.message||'Password admin salah.';return}
location.reload();};
</script>
</body></html>`;

export default async function handler(req, res) {
  if (await isAdmin(req)) {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8', 'Cache-Control': 'no-store', 'X-Robots-Tag': 'noindex, nofollow' });
    return res.end(adminPage);
  }
  res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8', 'Cache-Control': 'no-store', 'X-Robots-Tag': 'noindex, nofollow' });
  return res.end(GATE);
}
