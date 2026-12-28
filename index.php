<?php if (!empty($_GET['q']) && $_GET['q'] === 'info') { phpinfo(); exit; } ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Portfolio &mdash; Software Quality Assurance</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>

:root {
  --n:#0b1f3a;--b:#2f70ff;--s:#dceaff;--i:#11233d;--m:#637694;--l:#c8d8ed;--bg:#dfeaff;--lime:#d9ff72
}
* {
  box-sizing:border-box
}
html {
  scroll-behavior:smooth
}
body {
  margin:0;background:linear-gradient(135deg,#d6e6fb 0%,#e8effb 46%,#d9e7f8 100%);color:var(--i);font-family:Manrope,Arial;line-height:1.6
}
a {
  text-decoration:none;color:inherit
}
.w {
  max-width:1160px;margin:auto;padding:0 28px
}
.mono {
  font-family:'DM Mono',monospace
}
.ey {
  font-size:11px;font-weight:800;letter-spacing:.12em;color:var(--b);text-transform:uppercase
}
.muted,p {
  color:var(--m)
}
header {
  position:fixed;z-index:4;inset:0 0 auto;background:rgba(247,250,255,.94);backdrop-filter:blur(18px);border-bottom:1px solid #cbd8e9
}
.nav {
  height:72px;display:flex;align-items:center;justify-content:space-between
}
.brand {
  display:flex;align-items:center;gap:10px;font-weight:800
}
.mark {
  position:relative;display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:var(--n);color:#fff;font-size:0;overflow:hidden;isolation:isolate
}
.mark::after {
  content:"";position:absolute;width:12px;height:12px;right:-3px;bottom:-3px;border-radius:50%;background:var(--b);z-index:-1
}
.mark span,.mark strong {
  position:absolute;font-size:12px;line-height:1;font-weight:800;font-style:normal
}
.mark span {left:8px;top:8px}
.mark strong {right:7px;bottom:7px;color:var(--lime);font-size:11px
}
.navlinks {
  display:flex;gap:25px;font-size:12px;font-weight:700;color:#304866
}
.actions {
  display:flex;gap:9px;align-items:center
}
.btn,.edit,.ghost {
  border-radius:10px;padding:11px 15px;font-size:12px;font-weight:800
}
.btn {
  background:var(--b);color:#fff;box-shadow:0 8px 18px #2f70ff33
}
.edit,.ghost {
  background:#ffffff99;border:1px solid var(--l);color:var(--n);backdrop-filter:blur(10px)
}
main {
  padding-top:72px;flex:1
}
.hero {
  padding:25px 0 24px;overflow:hidden
}
.hero-grid {
  display:grid;grid-template-columns:1.1fr .9fr;gap:60px;align-items:center
}
.hero h1 {
  font-size:clamp(42px,6vw,74px);line-height:1.03;letter-spacing:-.065em;margin:7px 0 21px;max-width:760px
}
.hero h1 span {
  color:var(--b)
}
.copy {
  font-size:16px;max-width:560px
}
.cta {
  display:flex;gap:11px;margin-top:29px
}
.avail {
  font-size:12px;font-weight:700;color:#62738c;margin-top:25px
}
.dot {
  display:inline-block;width:9px;height:9px;border-radius:50%;background:#53c56b;box-shadow:0 0 0 5px #ddf6e2;margin-right:7px
}
.profile {
  background:var(--n);border-radius:23px;padding:18px;color:#fff;min-height:370px;box-shadow:0 20px 55px #132d541c
}
.profile-top,.foot {
  display:flex;justify-content:space-between;align-items:center
}
.profile-top {
  font-size:10px;color:#aebed6
}
.no {
  background:#19365b;border:1px solid #29466b;border-radius:7px;padding:5px 8px
}
.avatar {
  height:245px;margin-top:16px;border-radius:15px;display:grid;place-items:center;overflow:hidden;background:linear-gradient(135deg,#b7d1ff,#6a91d7)
}
.avatar img {
  display:none;width:100%;height:100%;object-fit:cover
}
.avatar.has img {
  display:block
}
.avatar.has b {
  display:none
}
.avatar b {
  font-size:72px;letter-spacing:-.08em
}
.foot {
  margin-top:15px;align-items:end
}
.foot strong {
  display:block;font-size:19px
}
.foot small {
  color:var(--i);font-size:10px
}
.foot .academic {
  display:block;color:var(--i);font-size:10px;margin-top:3px
}
.badge {
  background:var(--lime);color:var(--n);padding:6px 8px;border-radius:7px;font-size:9px;font-weight:800
}
.metrics {
  border-block:1px solid var(--l);padding:23px 0
}
.mg {
  display:grid;grid-template-columns:repeat(4,1fr);gap:20px
}
.metric {
  display:flex;gap:12px;align-items:center
}
.mi {
  display:grid;place-items:center;width:37px;height:37px;border-radius:10px;background:var(--s);color:var(--b);font-weight:800;font-size:11px
}
.metric strong {
  display:block;font-size:21px;line-height:1
}
.metric span {
  display:block;color:var(--m);font-size:10px;margin-top:4px
}
section {
  padding:86px 0
}
.head {
  display:flex;justify-content:space-between;gap:25px;align-items:end;margin-bottom:30px
}
.head h2 {
  font-size:36px;line-height:1.1;letter-spacing:-.05em;margin:8px 0
}
.head p {
  font-size:13px;max-width:410px
}
.about {
  display:grid;grid-template-columns:.85fr 1.15fr;gap:70px
}
.note {
  font-size:22px;line-height:1.35;font-weight:800;letter-spacing:-.03em
}
.text {
  font-size:13px
}
.tags {
  display:flex;flex-wrap:wrap;gap:8px;margin-top:20px
}
.tag {
  background:#fff;border:1px solid var(--l);border-radius:8px;padding:7px 10px;font-size:10px;font-weight:800
}
.dark {
  background:var(--n);color:#fff
}
.dark .head p {
  color:#aebed6
}
.timeline {
  display:grid;gap:16px;position:relative
}
.timeline:before {
  content:"";position:absolute;left:109px;top:7px;bottom:7px;width:1px;background:#2d4669
}
.ti {
  display:grid;grid-template-columns:90px 1fr;gap:38px;position:relative
}
.ty {
  font:11px 'DM Mono';color:#82a4d8;text-align:right;padding-top:19px
}
.td {
  position:absolute;left:104px;top:20px;width:11px;height:11px;border:3px solid var(--n);border-radius:50%;background:var(--lime)
}
.tc {
  background:#112c4e;border:1px solid #284362;border-radius:14px;padding:19px 22px
}
.tc h3 {
  margin:0;font-size:16px
}
.tc small {
  font-size:10px;color:#8cabd7
}
.tc p {
  font-size:12px;color:#acc0dd;margin:11px 0 0
}
.tc .tag {
  background:#19365b;border-color:#315277;color:#bcd2f2;display:inline-block;margin-top:13px
}
.grid {
  display:grid;grid-template-columns:repeat(3,1fr);gap:16px
}
.project {
  background:#ffffff99;backdrop-filter:blur(12px);border:1px solid var(--l);border-radius:15px;padding:22px;min-height:220px;display:flex;flex-direction:column;transition:.2s
}
.project:hover {
  transform:translateY(-4px);box-shadow:0 20px 60px #132d541c
}
.project-top {
  display:flex;justify-content:space-between
}
.pn {
  font:11px 'DM Mono';color:var(--b)
}
.project h3 {
  font-size:17px;margin:27px 0 7px
}
.project p {
  font-size:12px
}
.project a {
  margin-top:auto;color:var(--b);font-size:11px;font-weight:800
}
.project-link {
  margin-top:auto;color:var(--b);font:inherit;font-size:11px;font-weight:800;text-align:left;background:none;border:0;padding:0;cursor:pointer
}
.blueprint {
  display:grid;grid-template-columns:1fr 1fr;gap:16px
}
.bp {
  background:#ffffff99;backdrop-filter:blur(12px);border:1px solid var(--l);border-radius:16px;padding:25px
}
.bp.feature {
  background:var(--s);border-color:#c5d9ff
}
.bp h3 {
  font-size:21px;margin:12px 0 7px
}
.bp p {
  font-size:12px
}
.list {
  display:grid;gap:10px;margin-top:18px
}
.list div {
  font-size:11px;font-weight:800
}
.check {
  color:var(--b);margin-right:8px
}
.org {
  display:grid;grid-template-columns:1fr 1fr;gap:16px
}
.oc {
  background:#ffffff99;backdrop-filter:blur(12px);border:1px solid var(--l);border-radius:14px;padding:21px
}
.oc h3 {
  font-size:15px;margin:0
}
.oc p {
  font-size:12px;margin:5px 0
}
.role {
  color:var(--b);font-size:10px;font-weight:800;margin-top:14px
}
.contact {
  background:var(--s)
}
.contact-grid {
  display:grid;grid-template-columns:1fr .8fr;gap:60px;align-items:center
}
.contact h2 {
  font-size:40px;line-height:1.08;letter-spacing:-.06em;margin:8px 0
}
.socials {
  display:flex;gap:10px;flex-wrap:wrap;margin-top:18px
}
.social {
  display:inline-flex;align-items:center;gap:8px;background:#ffffff99;backdrop-filter:blur(10px);border:1px solid #d2e0f6;border-radius:9px;padding:10px 13px;font-size:11px;font-weight:800
}
.social-icon {
  display:grid;place-items:center;min-width:18px;height:18px;border-radius:5px;background:var(--n);color:#fff;font-size:11px;font-weight:900;line-height:1
}
.box {
  background:var(--n);color:#fff;padding:24px;border-radius:16px
}
.box p {
  font-size:11px;color:#aebed6
}
.row {
  display:flex;justify-content:space-between;border-top:1px solid #2a466a;padding-top:13px;margin-top:13px;font-size:11px
}
.row a {
  color:var(--lime);font-weight:800
}
footer {
  padding:25px 0;color:var(--m);font-size:10px
}
.footer {
  display:flex;justify-content:space-between
}
.modal {
  display:none;position:fixed;inset:0;z-index:9;background:#0712238f;align-items:center;justify-content:center;padding:20px
}
.modal.open {
  display:flex
}
.modal-card {
  background:#fff;border-radius:17px;padding:25px;width:min(590px,100%);max-height:90vh;overflow:auto
}
.modal-head {
  display:flex;justify-content:space-between;align-items:center
}
.modal h3 {
  margin:0;font-size:21px
}
.close {
  background:none;font-size:24px;color:var(--m)
}
.form {
  display:grid;grid-template-columns:1fr 1fr;gap:13px;margin-top:17px
}
.field {
  display:grid;gap:5px
}
.full {
  grid-column:1/-1
}
.field label {
  font-size:10px;font-weight:800;color:var(--m)
}
.field input,.field textarea {
  border:1px solid var(--l);border-radius:8px;padding:9px;font-size:12px;width:100%
}
.field textarea {
  min-height:80px
}
.modal-foot {
  display:flex;justify-content:flex-end;gap:9px;margin-top:18px
}
.toast {
  display:none;position:fixed;z-index:10;right:20px;bottom:20px;background:var(--n);color:#fff;padding:12px 16px;border-radius:9px;font-size:11px
}
.toast.show {
  display:block
}
@media(max-width:800px) {
  .navlinks {
  display:none
}
.hero {
  padding-top:25px
}
.hero-grid,.about,.contact-grid {
  grid-template-columns:1fr;gap:35px
}
.hero h1 {
  font-size:51px
}
.mg {
  grid-template-columns:1fr 1fr
}
.head {
  display:block
}
.head p {
  margin-top:12px
}
.grid,.blueprint,.org {
  grid-template-columns:1fr
}
.timeline:before {
  left:5px
}
.ti {
  grid-template-columns:1fr;padding-left:28px;gap:0
}
.ty {
  text-align:left;padding:0 0 6px
}
.td {
  left:0;top:2px
}

}
@media(max-width:450px) {
  .w {
  padding:0 18px
}
.hero h1 {
  font-size:43px
}
.nav .btn {
  display:none
}
.form {
  grid-template-columns:1fr
}
.full {
  grid-column:auto
}
.footer {
  display:block
}
.footer span {
  display:block;margin-top:5px
}

}

body {
  min-height:100vh;display:flex;flex-direction:column;--mx:50%;--my:20%;position:relative
}
body::before {
  content:"";position:fixed;z-index:-1;inset:0;pointer-events:none;background:radial-gradient(420px circle at var(--mx) var(--my),rgba(47,112,255,.34),transparent 62%),radial-gradient(720px circle at calc(var(--mx) + 120px) calc(var(--my) + 80px),rgba(116,176,255,.18),transparent 70%);transition:background .25s ease
}
.navlinks a {
  transition:color .2s ease,transform .2s ease
}
.navlinks a:hover {
  color:var(--b);transform:translateY(-1px)
}
.navlinks a.active {
  color:#102a4b;position:relative
}
.navlinks a.active::after {
  content:"";position:absolute;left:0;right:0;bottom:-9px;height:2px;border-radius:2px;background:#102a4b
}
.profile {
  background:transparent;color:var(--i);box-shadow:none
}
.profile-top {
  color:var(--m)
}
.no {
  background:var(--s);border-color:#c5d9ff;color:var(--n)
}
.avatar {
  background:transparent
}
.avatar img {
  object-fit:contain
}
.hero-grid>div:first-child {
  animation:enterLeft .75s cubic-bezier(.2,.8,.2,1) both
}
.profile {
  animation:enterRight .85s cubic-bezier(.2,.8,.2,1) .1s both
}
@keyframes enterLeft {
  from {
  opacity:0;transform:translateX(-45px)
}
to {
  opacity:1;transform:translateX(0)
}

}
@keyframes enterRight {
  from {
  opacity:0;transform:translateX(45px)
}
to {
  opacity:1;transform:translateX(0)
}

}
@media(prefers-reduced-motion:reduce) {
  *,*::before,*::after {
  animation:none!important;transition:none!important
}

}
.foot{justify-content:center;text-align:center}.avatar{height:360px}.profile{min-height:470px}.about-extra{display:grid;grid-template-columns:1.25fr .75fr;gap:16px;margin-top:34px}.about-panel{background:#ffffff99;backdrop-filter:blur(12px);border:1px solid var(--l);border-radius:15px;padding:23px}.about-panel h3{font-size:21px;line-height:1.2;letter-spacing:-.03em;margin:10px 0 8px}.about-panel p{font-size:12px;margin:0;max-width:620px}.strength-list{display:grid;gap:10px;margin-top:13px}.strength-list div{display:flex;align-items:center;gap:12px;border-bottom:1px solid #dce5f2;padding:8px 0}.strength-list div:last-child{border-bottom:0}.strength-list strong{font:11px "DM Mono";color:var(--b)}.strength-list span{font-size:12px;font-weight:800}@media(max-width:800px){.about-extra{grid-template-columns:1fr}}html,body{max-width:100%;overflow-x:hidden}.about,.about-extra,.about-panel{min-width:0;max-width:100%;width:100%}.about-panel{overflow-wrap:anywhere;word-break:normal}.about-extra{box-sizing:border-box}.footer{min-width:0}.footer span{min-width:0;overflow-wrap:anywhere}.about-extra{grid-template-columns:repeat(2,minmax(0,1fr));gap:clamp(12px,2vw,20px);max-width:none;width:100%;margin-left:0;margin-right:0}.about-panel{padding:18px}.about-panel h3{font-size:18px;margin:8px 0 6px}.about-panel p{font-size:11px;line-height:1.55}.strength-list{gap:6px;margin-top:10px}.strength-list div{padding:6px 0}.strength-list span{font-size:11px}.about-extra{padding-inline:clamp(8px,1.5vw,18px);box-sizing:border-box}</style>
<style>
.availability-card,.stack-card,.cert-card,.case-studies,.contact-form{background:#ffffff99;backdrop-filter:blur(12px);border:1px solid var(--l);border-radius:15px}
.availability-card{margin-top:25px;padding:16px 18px;max-width:520px}.availability-card strong{display:block;font-size:13px;margin-bottom:5px}.availability-card p{font-size:11px;margin:0}
.stack-card{display:table;width:fit-content;max-width:calc(100% - 32px);box-sizing:border-box;margin:18px 16px 0;padding:20px}.stack-card h3,.cert-card h3{font-size:18px;margin:0 0 12px}.stack-list{display:flex;flex-wrap:wrap;gap:8px}.stack-list span{background:#edf4ff;border:1px solid #d2e2fb;border-radius:8px;padding:8px 10px;font-size:10px;font-weight:800;color:#173b6b}
.case-studies{margin-top:18px;padding:22px}.case-studies h3{font-size:19px;margin:0 0 7px}.case-studies>p{font-size:12px;margin:0 0 17px}.case-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}.case-item{background:#f7faff;border:1px solid #dce7f6;border-radius:11px;padding:15px}.case-item strong{display:block;font-size:12px;margin-bottom:6px}.case-item p{font-size:11px;margin:0;line-height:1.55}
.cert-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin-top:18px}.cert-card{padding:20px}.cert-card p{font-size:11px;margin:0 0 12px}.roadmap-list{display:grid;gap:10px;margin-top:16px}.roadmap-step{display:grid;grid-template-columns:76px 1fr;gap:14px;align-items:start;padding:13px 0;border-top:1px solid #dce5f2}.roadmap-step strong{font:11px 'DM Mono';color:var(--b)}.roadmap-step h4{margin:0 0 4px;font-size:13px}.roadmap-step p{font-size:11px;margin:0}
.contact-form{margin-top:8px;padding:20px}.contact-form h3{margin:0 0 6px;font-size:17px}.contact-form p{font-size:11px;margin:0 0 14px}.contact-form .field{margin-bottom:10px}.contact-form textarea{min-height:110px}.form-status{font-size:11px;color:var(--b);margin:10px 0 0}.hp-field{position:absolute;left:-9999px;opacity:0;pointer-events:none}@media(max-width:800px){.case-grid,.cert-grid{grid-template-columns:1fr}.availability-card{max-width:none}.roadmap-step{grid-template-columns:70px 1fr}}
.contact-form .btn{border:0;outline:0}
</style>
<style>
.stack-group{margin-top:15px}.stack-group>strong{display:block;margin-bottom:8px;font-size:11px;color:var(--n)}
#about{padding-bottom:4px}
#experience,#projects,#community{padding-bottom:12px}
#blueprint{padding-bottom:4px}
#about,#experience,#projects,#blueprint,#community{padding-top:25px}
#projects .head{margin-bottom:16px}
#experience .head,#blueprint .head,#community .head{margin-bottom:16px}
.roadmap-step{display:block!important}
.roadmap-summary{display:grid;grid-template-columns:90px 1fr;gap:16px;align-items:start;padding:8px 10px;background:#f7faff;border:1px solid #dce7f6;border-radius:10px}
.roadmap-summary strong{display:block;font:11px 'DM Mono';color:var(--b);white-space:nowrap}.roadmap-summary span{display:block;font-size:13px;font-weight:800;line-height:1.35}
.roadmap-step summary{display:grid;grid-template-columns:90px 1fr;gap:16px;align-items:start;cursor:pointer;list-style:none}
.roadmap-step summary::-webkit-details-marker{display:none}
.roadmap-step summary strong{display:block;font:11px 'DM Mono';color:var(--b);white-space:nowrap}
.roadmap-step summary span{display:block;font-size:13px;font-weight:800;line-height:1.35}
.roadmap-step summary:after{content:'+';justify-self:end;display:grid;place-items:center;width:24px;height:24px;border:1px solid #c6d8f0;border-radius:50%;color:var(--b);font-size:18px;font-weight:400;line-height:1;transition:transform .2s ease,background .2s ease}
.roadmap-step[open] summary:after{content:'−';background:#edf4ff;transform:rotate(180deg)}
.roadmap-step summary:hover{color:var(--b)}
.roadmap-step:not([open]) summary{padding:8px 10px;background:#f7faff;border:1px solid #dce7f6;border-radius:10px}
.roadmap-step summary,.roadmap-step:not([open]) summary{padding:8px 10px;background:#f7faff;border:1px solid #dce7f6;border-radius:10px}
.roadmap-step[open] summary:after{content:'+';background:transparent;transform:none}
.mobile-talk{display:none}
.roadmap-step>p{margin:10px 0 0 106px;font-size:11px;line-height:1.6}
.roadmap-list{gap:0}
.roadmap-step{padding:8px 0}
.roadmap-step>p{margin-top:5px}
.footer{gap:22px;align-items:center}
.footer span:last-child{text-align:right;white-space:nowrap}
@media(max-width:450px){.roadmap-summary{grid-template-columns:78px 1fr;gap:10px}.roadmap-step>p{margin-left:88px}.footer{gap:5px}.footer span:last-child{text-align:left;white-space:normal}}
</style>
<style>
@media(max-width:800px){
  html,body{scrollbar-width:none}
  html::-webkit-scrollbar,body::-webkit-scrollbar{display:none}
  .navlinks{display:flex;gap:14px;max-width:58vw;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
  .navlinks::-webkit-scrollbar{display:none}
  .navlinks a{flex:0 0 auto}
  .navlinks a{padding:5px 0;border-radius:8px}
  .navlinks a.active{padding-inline:8px;background:#dceaff;color:#102a4b}
  .navlinks a.active::after{display:none}
  .nav .btn{display:none}
  .mobile-talk{display:inline-flex;position:fixed;right:16px;bottom:16px;z-index:20;background:transparent;color:var(--b);border:1px solid transparent;border-radius:10px;padding:10px 12px;font-size:10px;font-weight:800;white-space:nowrap;box-shadow:none;transition:.2s ease}
  .mobile-talk:hover,.mobile-talk:focus-visible{background:var(--b);color:#fff;box-shadow:0 10px 24px #132d5440}
  .about-extra{grid-template-columns:1fr}
  #about,#experience,#projects,#blueprint,#community,#contact{padding-top:25px}
  #contact{padding-bottom:12px}
  .hero-grid{gap:0}
  .about{gap:18px}
  .contact-grid{gap:8px}
  .about .note{margin:4px 0 8px}
  .about .text{margin:4px 0 10px}
  .about .text:last-child{margin-bottom:0}
  .case-grid,.cert-grid{grid-template-columns:1fr}
  .grid{gap:8px}
  .project{min-height:170px}
  .case-studies{margin-top:4px}
  .blueprint{gap:8px}
  .bp{padding:17px}
  .roadmap-list{margin-top:8px}
  .org{gap:8px}
  .cert-grid{gap:8px;margin-top:8px}
  .oc,.cert-card{padding:17px}
  .contact-form,.case-studies,.stack-card{padding:17px}
  .contact-form{margin-top:8px}
  .stack-card{margin-left:16px;max-width:calc(100% - 32px)}
  .stack-card{margin-top:8px}
  .row{gap:8px;flex-wrap:wrap}
}
@media(max-width:450px){
  .navlinks{max-width:40vw;gap:11px}
  .navlinks a{font-size:11px}
  .hero h1{font-size:43px}
  .hero{padding-bottom:0}
  .metrics{padding:12px 0;margin-top:-24px}
  .profile{min-height:400px}
  .avatar{height:285px}
  .mg{gap:12px}
  .metric span{font-size:9px}
  .stack-card h3{font-size:16px}
  .stack-group>strong{font-size:10px}
  .stack-list{gap:5px}
  .stack-list span{font-size:9px;padding:6px 8px}
  .cta{gap:6px;flex-wrap:wrap}
  .cta .btn,.cta .ghost{padding:8px 10px;font-size:10px}
  .footer>span:first-child{display:block;margin-top:0;line-height:1.5}
  .footer>span:first-child span{display:inline;margin-top:0}
  .footer{text-align:center}
  footer{padding:14px 0}
  .footer{font-size:9px;font-weight:400}
  .footer>span:last-child{display:block;margin-top:5px;text-align:center;font-size:8px;font-weight:400;letter-spacing:.08em}
}
</style>
<style>
#contact{padding-bottom:12px}
#contact{padding-top:25px}
.contact-form{margin-top:-24px!important}
@media(max-width:800px){#contact{padding-bottom:0}.contact-grid{gap:0}}
</style>
</head>
<body>
<header>
<div class="w nav">
<a href="?page=home" class="brand">
<span class="mark" aria-label="Java Dewangga"> <span>J</span><strong>D</strong></span>
<span id="navName">Portfolio</span>
</a>
<nav class="navlinks">
<a href="?page=home">Home</a>
<a href="?page=about">About</a>
<a href="?page=experience">Experience</a>
<a href="?page=projects">Projects</a>
<a href="?page=blueprint">Blueprint</a>
<a href="?page=community">Community</a>
</nav>
<div class="actions">
<?php if (!empty($isAdminPage)): ?>
<button class="edit" id="openEditor">Edit portfolio</button>
<?php endif; ?>
<a class="btn" href="?page=contact">Let's talk &#8599;</a>
</div>
</div>
</header>
<a class="mobile-talk" href="?page=contact">Let&#39;s talk &#8599;</a>
<main>
<section class="hero" id="home">
<div class="w hero-grid">
<div>
<div class="ey mono">Software Quality Assurance</div>
<h1>Membangun software yang <span>lebih bisa dipercaya.</span>
</h1>
<p class="copy" id="heroBio">Saya software quality assurance yang senang membedah alur, menemukan celah, dan membantu tim mengirim produk digital dengan lebih yakin.</p>
<div class="cta">
<a class="btn" href="?page=projects">Lihat karya saya &#8599;</a>
<a class="ghost" href="?page=experience">Perjalanan karir</a>
<a class="ghost" href="cv-modern.php" download>Download CV &#8595;</a>
</div>
<div class="avail">
<span class="dot">
</span>Terbuka untuk kolaborasi & kesempatan baru</div>
<div class="availability-card">
<strong>Availability</strong>
<p>Terbuka untuk posisi QA Engineer, Software Tester, dan kolaborasi Backend Developer.</p>
</div>
</div>
<div class="profile">

<div class="avatar" id="avatar">
<b>AP</b>
<img id="avatarImg" alt="Foto profil">
</div>
<div class="foot">
<div>
<strong id="profileName">Nama Kamu, S.Kom</strong>
<small class="academic">IPK 3.91</small>
<small id="profileRole">Software Quality Assurance</small>
</div>

</div>
</div>
</div>
</section>
<div class="metrics">
<div class="w mg">
<div class="metric">
<div class="mi">06</div>
<div>
<strong>4+</strong>
<span>Tahun belajar &amp; berkarya</span>
</div>
</div>
<div class="metric">
<div class="mi">QA</div>
<div>
<strong>3</strong>
<span>Pengalaman profesional</span>
</div>
</div>
<div class="metric">
<div class="mi">IT</div>
<div>
<strong>3</strong>
<span>Tahun berkegiatan di UKM<br><small>1 tahun memimpin</small></span>
</div>
</div>
<div class="metric">
<div class="mi">&#8599;</div>
<div>
<strong>&infin;</strong>
<span>Rasa ingin tahu</span>
</div>
</div>
</div>
</div>
<section id="about">
<div class="w about">
<div>
<div class="ey mono">01 / About me</div>
<p class="note">Quality is not a phase. It is a mindset that shapes every decision.</p>
</div>
<div>
<p class="text" id="aboutText">Berangkat dari dunia backend dan cybersecurity, saya menemukan bahwa produk yang baik bukan cuma soal bisa berjalan &mdash; tetapi juga soal dapat dipercaya. Saat ini saya fokus di software quality assurance: memahami kebutuhan, merancang skenario uji, mencatat defect dengan jelas, dan berkolaborasi sampai kualitas benar-benar terjaga.</p>
<p class="text">Di luar pekerjaan, saya suka membangun komunitas, mengurus produk digital, dan mengeksplorasi ide untuk software house yang punya dampak nyata.</p>
</div>
</div>
<div class="about-extra">
<div class="about-panel"><div class="ey mono">HOW I WORK</div><h3>Teliti di detail, tetap melihat gambaran besar.</h3><p>Saya mulai dari memahami kebutuhan dan alur bisnis, lalu menerjemahkannya menjadi skenario uji yang jelas. Setiap temuan saya dokumentasikan dengan konteks, bukti, dan dampak agar mudah ditindaklanjuti oleh tim.</p></div>
<div class="about-panel"><div class="ey mono">MY STRENGTHS</div><div class="strength-list"><div><strong>01</strong><span>Analytical thinking</span></div><div><strong>02</strong><span>Clear communication</span></div><div><strong>03</strong><span>Continuous learning</span></div><div><strong>04</strong><span>Team collaboration</span></div></div></div>
</div>
<div class="stack-card">
<div class="ey mono">SKILLS &amp; TOOLS</div>
<h3>Kemampuan dan tools yang saya gunakan.</h3>
<div class="stack-group"><strong>Software Quality Assurance</strong><div class="stack-list"><span>Manual Testing</span><span>API Testing</span><span>Test Case Design</span><span>SDLC</span></div></div>
<div class="stack-group"><strong>Tools kerja</strong><div class="stack-list"><span>Postman</span><span>Recable</span><span>Git</span><span>Automation dengan Appium</span><span>Android Studio</span></div></div>
<div class="stack-group"><strong>Technical foundation</strong><div class="stack-list"><span>Backend Development</span><span>Cybersecurity</span><span>Quality Assurance</span></div></div>
</div>
</section>
<section class="dark" id="experience">
<div class="w">
<div class="head">
<div>
<div class="ey mono">02 / Career journey</div>
<h2>Perjalanan yang membentuk cara kerja.</h2>
</div>
<p>Dari eksplorasi keamanan siber sampai memastikan kualitas produk di lingkungan profesional.</p>
</div>
<div class="timeline">
<div class="ti">
<div class="ty">Desember 2026 &mdash; now</div>
<span class="td">
</span>
<div class="tc">
<h3>Software Quality Assurance</h3>
<small>Apprenticeship &middot; PT Tiga Serangkai Inti Corpora</small>
<p>Menjalankan peran Software Quality Assurance dalam program apprenticeship untuk memastikan kualitas software melalui pengujian, dokumentasi defect, dan kolaborasi lintas tim.</p>
<span class="tag">Current focus</span>
</div>
</div>
<div class="ti">
<div class="ty">September 2025 &mdash; Juli 2026</div>
<span class="td">
</span>
<div class="tc">
<h3>Backend Developer Intern</h3>
<small>PT Tiga Serangkai Inti Corpora</small>
<p>Membangun backend web Sistem Informasi Manajemen Rencana Kerja dan Anggaran Tahunan kampus Universitas Tiga Serangkai sebagai proyek skripsi, termasuk merancang alur data, endpoint, dan integrasi kebutuhan sistem.</p>
<span class="tag">Backend &middot; Thesis</span>
</div>
</div>
<div class="ti">
<div class="ty">Maret &mdash; Agustus 2025</div>
<span class="td">
</span>
<div class="tc">
<h3>Software Tester Intern</h3>
<small>Magang &middot; PT Tiga Serangkai Inti Corpora</small>
<p>Melakukan pengujian software, menyusun skenario uji, mencatat defect, dan membantu tim memastikan fitur berjalan sesuai kebutuhan.</p>
<span class="tag">Software testing</span>
</div>
</div>
<div class="ti">
<div class="ty">September 2024 &mdash; Januari 2025</div>
<span class="td">
</span>
<div class="tc">
<h3>Cyber Security MSIB</h3>
<small>PT Bisa AI Academy</small>
<p>Memperluas fondasi keamanan siber dan cara berpikir sistematis untuk mengidentifikasi risiko pada produk digital.</p>
<span class="tag">MSIB program</span>
</div>
</div>
</div>
</div>
</section>
<section id="projects">
<div class="w">
<div class="head">
<div>
<div class="ey mono">03 / Selected work</div>
<h2>Hal yang pernah saya bangun.</h2>
</div>
<p>Project yang merepresentasikan kemampuan dan cara berpikir saya.</p>
</div>
<div class="grid">
<article class="project">
<div class="project-top">
<span class="pn">PROJECT 01</span>
<span class="ey">Thesis</span>
</div>
<h3>SIM Rencana Kerja &amp; Anggaran Tahunan</h3>
<p>Web sistem informasi manajemen untuk perencanaan dan pengelolaan anggaran tahunan kampus.</p>
<a href="https://lnkd.in/p/gEzrJJaH" target="_blank" rel="noopener noreferrer">Lihat project &#8599;</a>
</article>
<article class="project">
<div class="project-top">
<span class="pn">PROJECT 02</span>
<span class="ey">Community</span>
</div>
<h3>Website UKM CIT (Community of Information Technology)</h3>
<p>Platform digital untuk komunitas teknologi kampus, kegiatan, dan karya anggota.</p>
<a href="https://cit-landing-page.vercel.app/" target="_blank" rel="noopener noreferrer">Lihat website CIT &#8599;</a>
</article>
<article class="project">
<div class="project-top">
<span class="pn">PROJECT 03</span>
<span class="ey">Future</span>
</div>
<h3>QA Lab / Test Notes</h3>
<p>Kumpulan catatan, eksperimen testing, dan insight tentang kualitas software dari pengalaman intern sebagai Software Tester.</p>
<a href="https://docs.google.com/spreadsheets/d/1w4znq1DpbEHgRJEX-qKNmjT56emJPUo9NHrsC11D77Y/edit?gid=1017048651#gid=1017048651" target="_blank" rel="noopener noreferrer">Lihat QA Lab &amp; Test Notes &#8599;</a>
</article>
<article class="project">
<div class="project-top">
<span class="pn">PROJECT 04</span>
<span class="ey">Apprenticeship</span>
</div>
<h3>Software Quality Assurance</h3>
<p>Pengalaman apprenticeship dalam menjaga kualitas software melalui proses pengujian dan kolaborasi lintas tim.</p>
<button class="project-link" id="openApprenticeDetails" type="button">Lihat detail peran &#8599;</button>
</article>
</div>
<div class="case-studies">
<div class="ey mono">CASE STUDIES QA</div>
<h3>Contoh cara saya membedah kualitas software.</h3>
<p>Studi kasus ditulis secara anonim dan tidak memuat data, nama sistem, atau informasi internal perusahaan.</p>
<div class="case-grid">
<div class="case-item"><strong>01 / Functional testing</strong><p>Memetakan kebutuhan ke test case, menguji alur utama dan edge case, lalu memastikan hasil aktual sesuai acceptance criteria.</p></div>
<div class="case-item"><strong>02 / API testing</strong><p>Memeriksa request, response, status code, validasi data, dan skenario error untuk membantu menemukan masalah lebih awal.</p></div>
<div class="case-item"><strong>03 / Defect documentation</strong><p>Menyusun laporan defect yang reproduktif dengan langkah, bukti, severity, dan dampak agar tim dapat memperbaikinya secara efisien.</p></div>
</div>
</div>
</div>
</section>
<section id="blueprint">
<div class="w">
<div class="head">
<div>
<div class="ey mono">04 / Blueprint</div>
<h2>Rencana besar, mulai dari kecil.</h2>
</div>
<p>Ruang untuk memperlihatkan visi software house sebagai sesuatu yang sedang dirancang.</p>
</div>
<div class="blueprint">
<div class="bp feature">
<div class="ey mono">NORTH STAR</div>
<h3>Software house yang membangun dengan empati.</h3>
<p>Membantu bisnis dan organisasi mendapatkan solusi digital yang rapi, mudah dipakai, dan dapat diandalkan.</p>
<div class="list">
<div>
<span class="check">&#10003;</span>Quality-first product development</div>
<div>
<span class="check">&#10003;</span>Solusi untuk pendidikan & komunitas</div>
<div>
<span class="check">&#10003;</span>Tim kecil, dampak yang terasa</div>
</div>
</div>
<div class="bp">
<div class="ey mono">ROADMAP 2026 &rarr;</div>
<h3>Build. Learn. Ship.</h3>
<p>Roadmap karir personal yang bisa di-update seiring milestone baru.</p>
<div class="list">
<div>
<span class="check">&#10003;</span>Perkuat automation testing</div>
<div>
<span class="check">&#10003;</span>Bangun case study & personal brand</div>
<div>
<span class="check">&#10003;</span>Validasi ide layanan software house</div>
<div>
<span class="check">&#10003;</span>Mulai dengan satu partner, satu produk</div>
</div>
</div>
</div>
<div class="roadmap-list">
<div class="roadmap-step"><div class="roadmap-summary"><strong>NOW</strong><span>Perkuat fondasi QA</span></div><p>Memperdalam automation testing, API testing, test strategy, dan dokumentasi case study.</p></div>
<div class="roadmap-step"><div class="roadmap-summary"><strong>1 TAHUN+</strong><span>Bangun personal brand</span></div><p>Merilis lebih banyak catatan testing, memperluas kolaborasi, dan merapikan portofolio teknis.</p></div>
<div class="roadmap-step"><div class="roadmap-summary"><strong>2026&ndash;NOW</strong><span>Mulai software house</span></div><p>Menguji ide layanan dengan satu partner dan satu produk yang memberi dampak untuk bisnis, pendidikan, atau komunitas.</p></div>
</div>
</div>
</section>
<section id="community">
<div class="w">
<div class="head">
<div>
<div class="ey mono">05 / Beyond work</div>
<h2>Komunitas, suara, dan kontribusi.</h2>
</div>
<p>Kualitas seseorang juga dibentuk dari hal-hal di luar job description.</p>
</div>
<div class="org">
<div class="oc">
<h3>Community of Information Technology</h3>
<p>UKM IT &middot; Universitas Tiga Serangkai</p>
<div class="role">2022&ndash;23 &middot; Anggota / 2023&ndash;24 &middot; Wakil Ketua / 2024&ndash;25 &middot; Ketua</div>
</div>
<div class="oc">
<h3>Creative & Campus Contribution</h3>
<p>Pengisi suara vokalis Hymne & Mars Universitas Tiga Serangkai. Dua kali tampil sebagai paduan suara mahasiswa di wisuda.</p>
</div>
<div class="oc">
<h3>Tim Sosmed UKM TSU Sport</h3>
<p>Mendukung pengelolaan konten dan komunikasi media sosial untuk UKM TSU Sport.</p>
<div class="role">Social media team</div>
</div>
<div class="oc">
<h3>Event Organizer Pelatihan Masyarakat</h3>
<p>Mendukung perencanaan dan pelaksanaan kegiatan pelatihan masyarakat, termasuk koordinasi acara dan kebutuhan peserta.</p>
<div class="role">Juni 2026 &ndash; sekarang</div>
</div>
</div>
<div class="cert-grid">
<div class="cert-card">
<div class="ey mono">CERTIFICATIONS &amp; TRAINING</div>
<h3>Cybersecurity MSIB</h3>
<p>Program MSIB Cyber Security di PT Bisa AI Academy.</p>
<div class="role">September 2024 &ndash; Januari 2025</div>
</div>
<div class="cert-card">
<div class="ey mono">LEARNING LOG</div>
<h3>Testing &amp; Backend Practice</h3>
<p>Ruang untuk menambahkan sertifikat, pelatihan, dan pencapaian belajar berikutnya.</p>
<div class="role">Update dari admin</div>
</div>
</div>
</div>
</section>
<section class="contact" id="contact">
<div class="w contact-grid">
<div>
<div class="ey mono">06 / Say hello</div>
<h2>Let's make something reliable.</h2>
<p>Punya project, kesempatan kerja, atau mau ngobrolin testing dan software house? Pintu saya terbuka.</p>
<div class="socials">
<a class="social" id="linkedinLink" href="#" target="_blank" aria-label="LinkedIn">
<span class="social-icon">in</span><span>LinkedIn</span>
</a>
<a class="social" id="instagramLink" href="#" target="_blank" aria-label="Instagram">
<span class="social-icon">&#9673;</span><span>Instagram</span>
</a>
<a class="social" id="emailSocialLink" href="mailto:hello@example.com" aria-label="Email">
<span class="social-icon">&#9993;</span><span>Email</span>
</a>
</div>
</div>
<div class="box">
<div class="ey" style="color:var(--lime)">CONTACT / DIRECT</div>
<p>Untuk kolaborasi, peluang QA, atau project digital.</p>
<div class="row">
<span>Email</span>
<a id="emailLink" href="mailto:hello@example.com">hello@example.com</a>
</div>
<div class="row">
<span>Location</span>
<span>Indonesia &middot; Remote friendly</span>
</div>
</div>
<form class="contact-form" id="contactForm">
<h3>Kirim pesan langsung</h3>
<p>Isi form ini untuk mengirim pertanyaan atau peluang kolaborasi.</p>
<div class="hp-field" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
<div class="field"><label for="contactName">Nama</label><input id="contactName" name="name" required maxlength="80" placeholder="Nama kamu"></div>
<div class="field"><label for="contactEmail">Email</label><input id="contactEmail" name="email" type="email" required maxlength="160" placeholder="nama@email.com"></div>
<div class="field"><label for="contactMessage">Pesan</label><textarea id="contactMessage" name="message" required maxlength="2000" placeholder="Katakan sesuatu..."></textarea></div>
<button class="btn" type="submit">Kirim pesan &#8599;</button>
<p class="form-status" id="contactStatus" role="status"></p>
</form>
</div>
</section>
</main>
<footer>
<div class="w footer"><span>&copy; <span id="year">
</span> <span id="footerName">Portfolio</span>. Built with intention.</span>
<span class="mono">QUALITY / CURIOSITY / IMPACT</span>
</div>
</footer>
<div class="modal" id="editor">
<div class="modal-card">
<div class="modal-head">
<h3>Edit portfolio</h3>
<button class="close" id="closeEditor">&times;</button>
</div>
<p class="muted" style="font-size:11px">Perubahan tersimpan di browser ini. Upload foto langsung tampil sebagai avatar.</p>
<form id="editForm">
<div class="form">
<div class="field">
<label>Nama</label>
<input name="name">
</div>
<div class="field">
<label>Role</label>
<input name="role">
</div>
<div class="field full">
<label>Bio hero</label>
<textarea name="bio">
</textarea>
</div>
<div class="field full">
<label>Tentang saya</label>
<textarea name="about">
</textarea>
</div>
<div class="field">
<label>Email</label>
<input name="email" type="email">
</div>
<div class="field">
<label>Upload foto</label>
<input name="photo" type="file" accept="image/*">
</div>
<div class="field">
<label>LinkedIn URL</label>
<input name="linkedin">
</div>
<div class="field">
<label>GitHub URL</label>
<input name="github">
</div>
<div class="field">
<label>Instagram URL</label>
<input name="instagram">
</div>
</div>
<div class="modal-foot">
<button type="button" class="ghost" id="resetForm">Reset default</button>
<button class="btn">Simpan perubahan</button>
</div>
</form>
</div>
</div>
<div class="modal" id="apprenticeDetails" role="dialog" aria-modal="true" aria-labelledby="apprenticeTitle">
<div class="modal-card">
<div class="modal-head">
<h3 id="apprenticeTitle">Software Quality Assurance</h3>
<button class="close" id="closeApprenticeDetails" type="button">&times;</button>
</div>
<p>Detail project dan data internal dari perusahaan tidak ditampilkan karena bersifat rahasia.</p>
<p class="muted">Untuk informasi lebih lanjut mengenai peran, ruang lingkup, atau pengalaman apprenticeship, silakan hubungi saya melalui halaman kontak.</p>
<div class="modal-foot">
<a class="btn" href="?page=contact">Hubungi saya</a>
</div>
</div>
</div>
<div class="toast" id="toast">Perubahan tersimpan &#10003;</div>
<script>
const def={name:'Java Dewangga',role:'Software Quality Assurance',bio:'Saya software quality assurance yang senang membedah alur, menemukan celah, dan membantu tim mengirim produk digital dengan lebih yakin.',about:'Berangkat dari dunia backend dan cybersecurity, saya menemukan bahwa produk yang baik bukan cuma soal bisa berjalan-tetapi juga soal dapat dipercaya.',email:'pengetesants@gmail.com',linkedin:'https://www.linkedin.com/in/Java-Dewangga',github:'#',instagram:'https://www.instagram.com/japjapa666',photo:'assets/profile-java-cutout-tight.png'};
let d={...def},q=s=>document.querySelector(s),f=q('#editForm');
function ini(n){return(n||'AP').split(' ').map(x=>x[0]).slice(0,2).join('').toUpperCase()}function render(){q('#navName').textContent=d.name;
q('#profileName').textContent=d.name+', S.Kom';
q('#footerName').textContent=d.name;
q('#profileRole').textContent=d.role;
q('#heroBio').textContent=d.bio;
q('#aboutText').textContent=d.about;
q('#emailLink').textContent=d.email;
q('#emailLink').href='mailto:'+d.email;
q('#emailSocialLink').href='mailto:'+d.email;
['linkedin','instagram'].forEach(k=>q('#'+k+'Link').href=d[k]||'#');
q('.avatar b').textContent=ini(d.name);
if(d.photo){q('#avatar').classList.add('has');
q('#avatarImg').src=d.photo+'?v=2'}else q('#avatar').classList.remove('has')}function fill(){Object.keys(d).forEach(k=>{if(f.elements[k]&&k!=='photo')f.elements[k].value=d[k]})}if(q('#openEditor'))q('#openEditor').onclick=async()=>{let r=await fetch('api.php?action=me'),m=await r.json();
if(!m.authenticated){let password=prompt('Password admin:');
if(password===null)return;
let login=await fetch('api.php?action=login',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({password})});
if(!login.ok){alert('Password admin salah.');
return}}q('#editor').classList.add('open');
fill()};
q('#closeEditor').onclick=()=>q('#editor').classList.remove('open');
q('#editor').onclick=e=>{if(e.target.id==='editor')q('#editor').classList.remove('open')};
f.onsubmit=e=>{e.preventDefault();
let x=new FormData(f),n={...d};
['name','role','bio','about','email','linkedin','github','instagram'].forEach(k=>n[k]=x.get(k));
let file=x.get('photo'),save=()=>{d=n;
fetch('api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(d)}).then(()=>render());
q('#editor').classList.remove('open');
q('#toast').classList.add('show');
setTimeout(()=>q('#toast').classList.remove('show'),2600)};
if(file&&file.size){let r=new FileReader;
r.onload=()=>{n.photo=r.result;
save()};
r.readAsDataURL(file)}else save()};
q('#resetForm').onclick=()=>{fetch('api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(def)}).then(()=>{d={...def};
render();
fill()})};
q('#year').textContent=new Date().getFullYear();
const view=new URLSearchParams(location.search).get('page')||'home';
document.querySelectorAll('main>section').forEach(s=>s.style.display=s.id===view?'block':'none');
const metrics=document.querySelector('.metrics');
if(metrics)metrics.style.display=view==='home'?'block':'none';
document.querySelectorAll('.navlinks a').forEach(a=>{if(a.href.includes('page='+view))a.classList.add('active')});
const activeNav=document.querySelector('.navlinks a.active');
if(activeNav)setTimeout(()=>activeNav.scrollIntoView({behavior:'auto',block:'nearest',inline:'center'}),0);
render();
const visitStarted=Math.floor(Date.now()/1000);
let visitSent=false;
function sendVisit(){if(visitSent)return;
visitSent=true;
const payload=JSON.stringify({page:view,started_at:visitStarted,duration_seconds:Math.floor(Date.now()/1000)-visitStarted,screen:screen.width+'x'+screen.height,language:navigator.language});
if(navigator.sendBeacon)navigator.sendBeacon('api.php?action=visit',new Blob([payload],{type:'application/json'}));
else fetch('api.php?action=visit',{method:'POST',headers:{'Content-Type':'application/json'},body:payload,keepalive:true})}window.addEventListener('pagehide',sendVisit);
window.addEventListener('beforeunload',sendVisit);
let apprenticeModal=q('#apprenticeDetails');
if(q('#openApprenticeDetails'))q('#openApprenticeDetails').onclick=()=>apprenticeModal.classList.add('open');
if(q('#closeApprenticeDetails'))q('#closeApprenticeDetails').onclick=()=>apprenticeModal.classList.remove('open');
if(apprenticeModal)apprenticeModal.onclick=e=>{if(e.target===apprenticeModal)apprenticeModal.classList.remove('open')};
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&apprenticeModal)apprenticeModal.classList.remove('open')});
if(q('#contactForm'))q('#contactForm').addEventListener('submit',async e=>{e.preventDefault();let form=e.currentTarget,status=q('#contactStatus'),payload=Object.fromEntries(new FormData(form).entries());status.textContent='Mengirim pesan...';let response=await fetch('api.php?action=contact',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});let result=await response.json();status.textContent=result.message||'Pesan selesai diproses.';if(result.ok)form.reset()});
let glowX=innerWidth/2,glowY=innerHeight/2,targetGlowX=glowX,targetGlowY=glowY;
document.addEventListener('pointermove',e=>{targetGlowX=e.clientX;
targetGlowY=e.clientY});
function chaseGlow(){glowX+=(targetGlowX-glowX)*.075;
glowY+=(targetGlowY-glowY)*.075;
document.body.style.setProperty('--mx',glowX+'px');
document.body.style.setProperty('--my',glowY+'px');
requestAnimationFrame(chaseGlow)}chaseGlow();
fetch('api.php?ts='+Date.now(),{cache:'no-store'}).then(r=>r.json()).then(x=>{if(x.ok){d={...def,...x.data};
render();
}}).catch(()=>{});
</script>
</body>
</html>








