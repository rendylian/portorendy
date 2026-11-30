<?php
function asset_url($base, $fallback = '') {
  foreach (array('', '.jpg', '.jpeg', '.png', '.webp', '.gif') as $ext) {
    $path = __DIR__ . '/' . $base . $ext;
    if (is_file($path)) {
      return rawurlencode($base . $ext);
    }
  }
  return $fallback;
}

$heroSrc = asset_url('foto-rendy');
if ($heroSrc === '') {
  $heroSrc = asset_url('LHS00333.jpg');
}
$ap1Src = asset_url('ap1', 'ap1.jpeg');
$ap2Src = asset_url('ap2', 'ap2.jpeg');
$ap3Src = asset_url('ap3', 'ap3.jpeg');
$ap4Src = asset_url('ap4', 'ap4.jpeg');
$webSrc = asset_url('proyek-website', 'proyek-website.jpg');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Rendy Julian Haerra – Web, Mobile &amp; Sistem Informasi</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@400;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
  color-scheme:dark;
  --accent:#f5c518;
  --accent-soft:rgba(245,197,24,.18);
  --accent-border:rgba(245,197,24,.32);
  --accent-dark:#b8860b;
  --bg:#08080a;
  --surface:#111115;
  --card:#15151a;
  --ink:#f4f0e4;
  --muted:#a39e93;
  --line:#26262e;
  --mx:50%;
  --my:50%;
  box-sizing:border-box;
  padding-top:env(safe-area-inset-top,0px);
  padding-bottom:env(safe-area-inset-bottom,0px);
}
:root[data-accent="cyan"]{
  --accent:#38bdf8;
  --accent-soft:rgba(56,189,248,.18);
  --accent-border:rgba(56,189,248,.35);
  --accent-dark:#0284c7;
}
:root[data-accent="emerald"]{
  --accent:#10b981;
  --accent-soft:rgba(16,185,129,.18);
  --accent-border:rgba(16,185,129,.35);
  --accent-dark:#059669;
}

html{scroll-behavior:smooth;scroll-padding-top:calc(env(safe-area-inset-top,0px) + 96px)}
*,*::before,*::after{box-sizing:border-box}
body{
  margin:0;
  background:var(--bg);
  color:var(--ink);
  font-family:Poppins,system-ui,sans-serif;
  line-height:1.65;
  overflow-x:hidden;
}
body::before{
  content:"";
  position:fixed;
  inset:0;
  background-image:radial-gradient(rgba(255,255,255,.04) 1px,transparent 1px);
  background-size:28px 28px;
  pointer-events:none;
  z-index:-1;
}
a{color:inherit;text-decoration:none}
:focus-visible{outline:2px solid var(--accent);outline-offset:3px}

/* SCROLL PROGRESS BAR */
.progress-bar{
  position:fixed;
  top:0;left:0;
  height:3px;
  width:0%;
  background:linear-gradient(90deg,var(--accent-dark),var(--accent),#fff);
  z-index:50;
  transition:width .08s linear;
}

/* NAVBAR */
.navwrap{position:sticky;top:env(safe-area-inset-top,0px);z-index:30;padding:14px 20px 0}
.nav{
  max-width:1120px;
  margin:0 auto;
  background:rgba(17,17,21,.78);
  backdrop-filter:blur(16px);
  -webkit-backdrop-filter:blur(16px);
  border:1px solid var(--accent-border);
  border-radius:999px;
  display:flex;
  align-items:center;
  gap:10px;
  padding:9px 12px 9px 16px;
  position:relative;
  transition:box-shadow .25s,border-color .25s;
}
.nav.scrolled{box-shadow:0 14px 36px rgba(0,0,0,.75),0 0 24px var(--accent-soft)}
.brand{display:flex;align-items:center;gap:10px;color:#fff;font-weight:700;font-size:15.5px;letter-spacing:-.01em;white-space:nowrap}
.logo{
  width:36px;height:36px;border-radius:50%;flex-shrink:0;
  background:var(--accent);color:#08080a;
  display:grid;place-items:center;
  font-family:"JetBrains Mono",monospace;font-weight:700;font-size:14px;
  transition:background .25s,transform .25s;
}
.brand:hover .logo{transform:rotate(-8deg) scale(1.05)}
.links{display:flex;gap:2px;margin-left:auto;align-items:center;list-style:none;padding:0;margin-block:0}
.links a{color:#d8d3c3;font-size:13px;padding:6px 10px;border-radius:999px;transition:color .2s,background .2s;white-space:nowrap}
.links a:hover{color:#fff;background:rgba(255,255,255,.08)}
.links a.active{color:var(--accent);font-weight:600}
.links a.cta{background:var(--accent);color:#08080a;font-weight:600;padding:8px 20px;margin-left:6px}
.links a.cta:hover,.links a.cta.active{background:#fff;color:#08080a}

/* THEME DOTS */
.theme-dots{display:flex;gap:6px;align-items:center;padding:4px 8px;background:rgba(255,255,255,.05);border-radius:999px;margin-left:4px}
.dot{width:14px;height:14px;border-radius:50%;border:2px solid transparent;cursor:pointer;padding:0;transition:transform .15s}
.dot:hover{transform:scale(1.2)}
.dot[aria-pressed="true"]{border-color:#fff;transform:scale(1.15)}

.burger{display:none;margin-left:auto;background:none;border:0;color:#fff;padding:8px;cursor:pointer;border-radius:50%}
@media(max-width:1080px){
  .burger{display:block}
  .links{
    position:absolute;left:0;right:0;top:calc(100% + 10px);
    background:var(--surface);border:1px solid var(--accent-border);
    border-radius:24px;flex-direction:column;align-items:stretch;
    padding:14px;gap:4px;box-shadow:0 20px 40px rgba(0,0,0,.6);
    opacity:0;visibility:hidden;transform:translateY(-8px);transition:.22s;
  }
  .links.open{opacity:1;visibility:visible;transform:none}
  .links a{display:block;text-align:center;padding:10px}
  .links a.cta{margin:6px 0 0}
  .theme-dots{justify-content:center;margin:6px auto 0}
}

/* HERO */
.hero{
  position:relative;
  max-width:1120px;
  margin:0 auto;
  padding:28px 20px 64px;
  min-height:610px;
  overflow:hidden;
  display:grid;
  grid-template-columns:1.1fr .9fr;
  align-items:center;
  gap:20px;
}
#bg-canvas{position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:0;opacity:.65}
.hero-content{position:relative;z-index:2;padding-bottom:24px}
.pill-badge{
  display:inline-flex;align-items:center;gap:8px;
  padding:6px 14px;border-radius:999px;
  background:var(--accent-soft);border:1px solid var(--accent-border);
  color:var(--accent);font-size:13px;font-weight:500;margin-bottom:14px;
}
.pulse-dot{width:8px;height:8px;border-radius:50%;background:var(--accent);box-shadow:0 0 10px var(--accent);animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(.85)}}

.hero h1{
  margin:0;
  font:400 clamp(54px,8.2vw,104px)/.95 Anton,Impact,sans-serif;
  letter-spacing:.01em;
  background:linear-gradient(120deg,#fff 15%,var(--accent) 60%,var(--accent-dark) 100%);
  -webkit-background-clip:text;background-clip:text;color:transparent;
}

.hero-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:26px}

/* HERO PORTRAIT PHOTO */
.hero-photo{
  position:relative;
  z-index:2;
  align-self:end;
  display:flex;
  justify-content:center;
  align-items:flex-end;
  padding-bottom:6px;
  pointer-events:none;
}
.hero-photo::before{
  content:"";
  position:absolute;
  width:340px;
  height:340px;
  bottom:36px;
  border-radius:50%;
  background:radial-gradient(circle,var(--accent-soft) 0%,transparent 70%);
  filter:blur(26px);
  z-index:-1;
  transition:background .3s;
}
.hero-photo img{
  display:block;
  width:auto;
  height:520px;
  max-width:100%;
  object-fit:contain;
  object-position:bottom center;
  filter:drop-shadow(0 18px 30px rgba(0,0,0,.9));
}

/* DIAGONAL BAND */
.band{
  position:absolute;left:0;right:0;bottom:0;height:68px;
  background:var(--accent);
  clip-path:polygon(0 28%,100% 0,100% 100%,0 100%);
  overflow:hidden;
  display:flex;
  align-items:flex-end;
  padding-bottom:10px;
  z-index:3;
}
.track{
  display:flex;
  width:max-content;
  animation:slide 18s linear infinite;
  align-items:center;
}
.wave-unit{
  display:flex;
  align-items:center;
  gap:28px;
  padding-right:28px;
}
.eq-bars{display:flex;align-items:flex-end;gap:4px;height:20px}
.eq-bars b{display:block;width:4px;border-radius:99px;background:#08080a;animation:eqBounce 1.1s ease-in-out infinite alternate}
.eq-bars b:nth-child(1){height:8px;animation-delay:0s}
.eq-bars b:nth-child(2){height:18px;animation-delay:.2s}
.eq-bars b:nth-child(3){height:12px;animation-delay:.4s}
.eq-bars b:nth-child(4){height:20px;animation-delay:.15s}
.eq-bars b:nth-child(5){height:10px;animation-delay:.35s}
@keyframes eqBounce{0%{transform:scaleY(.35)}100%{transform:scaleY(1)}}
.geo-chevrons{display:flex;align-items:center;gap:6px}
.geo-chevrons i{display:block;width:10px;height:10px;border-top:3px solid #08080a;border-right:3px solid #08080a;transform:rotate(45deg);animation:chevPulse 1.4s infinite}
.geo-chevrons i:nth-child(2){animation-delay:.2s}
.geo-chevrons i:nth-child(3){animation-delay:.4s}
@keyframes chevPulse{0%,100%{opacity:.25}50%{opacity:1}}
.geo-nodes{display:flex;align-items:center;gap:10px}
.geo-nodes span{display:block;width:8px;height:8px;background:#08080a;transform:rotate(45deg)}
.geo-nodes em{display:block;width:44px;height:2.5px;background:#08080a;border-radius:2px}
@keyframes slide{to{transform:translateX(-50%)}}

@media(max-width:860px){
  .hero{grid-template-columns:1fr;padding:34px 20px 58px;min-height:auto;text-align:left}
  .hero-content{padding-bottom:6px}
  .hero-photo{margin-top:4px;padding-bottom:0}
  .hero-photo img{height:410px}
}

/* SECTIONS & BUTTONS */
section.s{max-width:1120px;margin:0 auto;padding:86px 20px 20px}
h2{font-size:clamp(26px,4vw,38px);line-height:1.2;margin:0 0 8px;color:var(--accent);letter-spacing:.01em}
h2::after{content:"";display:block;width:54px;height:3px;background:var(--accent);margin-top:12px;border-radius:2px}
.lead{color:var(--muted);max-width:62ch;margin:0 0 30px;font-size:15px}

.btn{
  display:inline-flex;align-items:center;gap:8px;border:0;border-radius:999px;
  padding:12px 26px;font:600 14px Poppins,sans-serif;cursor:pointer;
  background:var(--accent);color:#08080a;transition:transform .15s,filter .2s,box-shadow .2s;
}
.btn:hover{filter:brightness(1.08);transform:translateY(-2px);box-shadow:0 8px 22px var(--accent-soft)}
.btn.alt{background:transparent;color:var(--accent);border:1.5px solid var(--accent)}
.btn.alt:hover{background:var(--accent);color:#08080a}

/* CARDS & PROFIL */
.grid3{display:grid;grid-template-columns:repeat(auto-fit,minmax(265px,1fr));gap:18px}
.card{
  position:relative;overflow:hidden;
  background:var(--card);border:1px solid var(--line);border-radius:20px;padding:26px;
  transition:border-color .25s,transform .25s;
}
.card::before{
  content:"";position:absolute;inset:0;
  background:radial-gradient(320px circle at var(--mx) var(--my),var(--accent-soft),transparent 70%);
  opacity:0;transition:opacity .3s;pointer-events:none;
}
.card:hover{border-color:var(--accent-border);transform:translateY(-3px)}
.card:hover::before{opacity:1}
.card h3{margin:14px 0 8px;font-size:18px;color:var(--accent)}
.card p{margin:0;color:var(--muted);font-size:14px}
.ico{width:48px;height:48px;border-radius:14px;background:#1d1d24;border:1px solid var(--accent-border);display:grid;place-items:center;font-size:22px}

.profil{display:grid;grid-template-columns:1.25fr .75fr;gap:32px;align-items:center}
.bio-text{color:var(--muted);max-width:64ch;font-size:14.5px;margin:0 0 14px}
.bio-text:last-of-type{margin-bottom:26px}
.id-card{background:linear-gradient(155deg,#191920,#0e0e12);border:1px solid var(--accent-border);border-radius:24px;padding:24px;box-shadow:0 20px 40px rgba(0,0,0,.45)}
.id-card-top{display:flex;align-items:center;gap:14px;margin-bottom:18px}
.avatar-ring{width:62px;height:62px;border-radius:18px;background:var(--accent);color:#08080a;flex-shrink:0;display:grid;place-items:center;font:400 28px Anton,sans-serif}
.id-meta small{display:block;color:var(--muted);font-size:12px}
.id-rows{display:grid;gap:10px;font-size:13px;border-top:1px solid var(--line);padding-top:14px}
.id-rows div{display:flex;justify-content:space-between;gap:10px}
.id-rows span{color:var(--muted)}
@media(max-width:780px){.profil{grid-template-columns:1fr}}

/* KEAHLIAN & PENGALAMAN */
.skills-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(310px,1fr));gap:18px}
.skill-head{display:flex;align-items:center;gap:12px;margin-bottom:18px}
.skill-head .ico{width:42px;height:42px;font-size:19px;border-radius:12px}
.skill-head h3{margin:0;font-size:18px;color:#fff}
.skill-tiles{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:10px}
.skill-tile{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border-radius:14px;background:rgba(255,255,255,.03);border:1px solid var(--line)}
.skill-dot{width:8px;height:8px;border-radius:50%;background:var(--accent);margin-top:7px;flex-shrink:0;box-shadow:0 0 8px var(--accent)}
.skill-tile strong{display:block;font-size:13.5px;color:var(--ink);font-weight:600;line-height:1.35}
.skill-tile span{display:block;font-size:12px;color:var(--muted);margin-top:2px;line-height:1.4}

.edu-card{margin-bottom:18px}
.edu-card h3,.tl h3{margin:0 0 16px;font-size:18px;color:#fff}
.edu-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px}
.edu-grid .item{margin-bottom:0}
.tl{display:grid;grid-template-columns:repeat(auto-fit,minmax(310px,1fr));gap:18px}
.item{padding-left:16px;border-left:2.5px solid var(--accent);margin-bottom:18px}
.item:last-child{margin-bottom:0}
.item small{color:var(--muted);display:block;font-size:12.5px}
.item strong{display:block;font-size:15px;margin:2px 0;color:var(--ink)}
.item p{margin:6px 0 0;color:var(--muted);font-size:13.5px;line-height:1.65}

/* KARYA */
.filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:22px}
.chip{border:1.5px solid var(--accent-border);background:transparent;color:var(--ink);border-radius:999px;padding:7px 18px;font:500 13px Poppins,sans-serif;cursor:pointer;transition:.2s}
.chip[aria-pressed="true"]{background:var(--accent);color:#08080a;border-color:var(--accent);font-weight:600}
.works{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:22px}
.work{
  border-radius:22px;padding:22px;display:flex;flex-direction:column;justify-content:space-between;
  border:1px solid var(--accent-border);background:linear-gradient(145deg,#17171d,#101014);
  cursor:pointer;text-align:left;color:var(--ink);transition:transform .2s,box-shadow .25s,border-color .25s;
}
.work:hover{border-color:var(--accent);box-shadow:0 16px 34px rgba(0,0,0,.55)}
.work-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
.work-cat{font-size:11.5px;font-weight:600;padding:4px 11px;border-radius:999px;background:var(--accent-soft);color:var(--accent)}
.work-arrow{font-size:18px;color:var(--accent)}

.work-thumb{
  position:relative;width:100%;aspect-ratio:16/9;border-radius:14px;overflow:hidden;
  background:linear-gradient(135deg,#1d1d26,#121218);border:1px solid var(--line);margin-bottom:16px;
}
.work-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.work-thumb.no-img{
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;
  border:1.5px dashed var(--accent-border);color:var(--muted);text-align:center;padding:16px;
}
.work-thumb.no-img span{font-size:26px}
.work-thumb.no-img small{font-family:"JetBrains Mono",monospace;font-size:11.5px;color:var(--accent)}

.work-screens{
  display:grid;grid-template-columns:repeat(4,1fr);gap:8px;width:100%;aspect-ratio:16/9;
  padding:10px;border-radius:14px;background:radial-gradient(circle at 50% 0%,rgba(56,189,248,.12),#0d0d12 75%);
  border:1px solid var(--line);margin-bottom:16px;overflow:hidden;
}
.phone-shot{
  position:relative;border-radius:10px;overflow:hidden;border:1px solid rgba(255,255,255,.14);
  background:#14141a;display:flex;align-items:center;justify-content:center;
}
.phone-shot img{width:100%;height:100%;object-fit:cover;object-position:top center;display:block}
.phone-shot.missing{border:1px dashed var(--accent-border);font-family:"JetBrains Mono",monospace;font-size:10px;color:var(--accent);text-align:center;padding:4px}

.work h3{margin:0 0 6px;font-size:18.5px;color:#fff}
.work p{margin:0 0 14px;font-size:13.5px;color:var(--muted)}
.stack-mini{display:flex;flex-wrap:wrap;gap:6px}
.stack-mini span{font-family:"JetBrains Mono",monospace;font-size:11px;padding:3px 8px;border-radius:6px;background:rgba(255,255,255,.06);color:#d8d3c3}
.work[hidden]{display:none}

/* KONTAK PERSON & MODAL */
.contact{
  background:linear-gradient(135deg,#16161c,#0d0d11);
  border:1px solid var(--accent-border);
  border-radius:28px;
  padding:38px;
}
.contact-top{max-width:60ch;margin-bottom:26px}
.contact-top p{color:var(--muted);margin:0;font-size:14.5px}
.cp-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
  gap:14px;
}
.cp-link{
  display:flex;
  align-items:center;
  gap:14px;
  padding:16px 18px;
  border-radius:18px;
  background:#0b0b0e;
  border:1px solid var(--line);
  transition:border-color .2s,transform .2s,background .2s;
}
.cp-link:hover{
  border-color:var(--accent);
  background:#121218;
  transform:translateY(-2px);
}
.cp-icon{
  width:42px;height:42px;border-radius:12px;flex-shrink:0;
  display:grid;place-items:center;
  background:var(--accent-soft);border:1px solid var(--accent-border);
  color:var(--accent);font-size:18px;
}
.cp-info{min-width:0;flex:1}
.cp-info small{display:block;font-size:11.5px;color:var(--muted)}
.cp-info strong{
  display:block;
  font-family:'JetBrains Mono',monospace;
  font-size:12.5px;
  color:#fff;
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}
.cp-go{color:var(--accent);font-size:16px;flex-shrink:0}
@media(max-width:780px){.contact{padding:24px}}

dialog{border:1px solid var(--accent-border);border-radius:24px;background:var(--surface);color:var(--ink);max-width:580px;width:calc(100% - 32px);padding:28px}
dialog::backdrop{background:rgba(0,0,0,.75);backdrop-filter:blur(6px)}
.modal-head{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;margin-bottom:14px}
.close-modal{background:rgba(255,255,255,.08);border:0;color:#fff;width:34px;height:34px;border-radius:50%;cursor:pointer;font-size:18px;display:grid;place-items:center}
.modal-gallery{margin-bottom:16px}
.modal-stage{width:100%;height:320px;border-radius:16px;overflow:hidden;border:1px solid var(--line);background:#09090c;display:flex;align-items:center;justify-content:center;padding:10px}
.modal-stage img{max-width:100%;max-height:100%;width:auto;height:100%;object-fit:contain;border-radius:10px}
.modal-caption{text-align:center;font-size:12px;color:var(--accent);font-family:"JetBrains Mono",monospace;margin-top:8px}
.modal-thumbs{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-top:10px}
.modal-thumbs[hidden]{display:none}
.m-thumb{border:2px solid var(--line);border-radius:10px;overflow:hidden;background:#0d0d11;padding:0;height:66px;cursor:pointer;opacity:.65}
.m-thumb.active{opacity:1;border-color:var(--accent)}
.m-thumb img{width:100%;height:100%;object-fit:cover;object-position:top center;display:block}
.modal-sec{margin:14px 0;font-size:14px;color:var(--muted)}
.modal-sec strong{display:block;color:var(--ink);margin-bottom:3px;font-size:13px;text-transform:uppercase;letter-spacing:.04em}
footer{text-align:center;color:var(--muted);font-size:13px;padding:42px 20px}
</style>
</head>
<body>

<div class="progress-bar" id="progress"></div>

<div class="navwrap">
<nav class="nav" id="nav" aria-label="Navigasi utama">
  <a class="brand" href="#beranda">
    <span class="logo">&lt;/&gt;</span>
    <span>Rendy Julian Haerra</span>
  </a>
  <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false" aria-controls="links">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path id="bi" d="M4 7h16M4 12h16M4 17h16"/></svg>
  </button>
  <ul class="links" id="links">
    <li><a href="#profil">Profil</a></li>
    <li><a href="#layanan">Layanan</a></li>
    <li><a href="#keahlian">Keahlian</a></li>
    <li><a href="#pengalaman">Pendidikan &amp; Pengalaman</a></li>
    <li><a href="#karya">Karya</a></li>
    <li>
      <div class="theme-dots" role="group" aria-label="Pilih tema warna">
        <button class="dot" data-theme="gold" aria-pressed="true" title="Tema Gold" style="background:#f5c518"></button>
        <button class="dot" data-theme="cyan" aria-pressed="false" title="Tema Cyan" style="background:#38bdf8"></button>
        <button class="dot" data-theme="emerald" aria-pressed="false" title="Tema Emerald" style="background:#10b981"></button>
      </div>
    </li>
    <li><a class="cta" href="#kontak">Kontak</a></li>
  </ul>
</nav>
</div>

<header class="hero" id="beranda">
  <canvas id="bg-canvas" aria-hidden="true"></canvas>

  <div class="hero-content">
    <div class="pill-badge"><span class="pulse-dot"></span> Sistem Informasi •</div>
    <h1>PORTOFOLIO</h1>
    <h2>Rendy Julian Haerra</h2>
    <div class="hero-actions">
      <a class="btn" href="#karya">Eksplorasi Karya</a>
      <a class="btn alt" href="#kontak">Mulai Kolaborasi</a>
    </div>
  </div>

  <div class="hero-photo">
    <img id="hero-img" src="<?php echo htmlspecialchars($heroSrc, ENT_QUOTES, 'UTF-8'); ?>" alt="Rendy Julian Haerra, S.Kom">
  </div>

  <div class="band" aria-hidden="true">
    <div class="track">
      <div class="wave-unit">
        <div class="eq-bars"><b></b><b></b><b></b><b></b><b></b></div>
        <div class="geo-nodes"><span></span><em></em><span></span></div>
        <div class="geo-chevrons"><i></i><i></i><i></i></div>
        <svg width="110" height="22" viewBox="0 0 110 22" fill="none">
          <path d="M2 11 Q 15 2, 28 11 T 54 11 T 80 11 T 106 11" stroke="#08080a" stroke-width="3" stroke-linecap="round"/>
        </svg>
        <div class="geo-nodes"><span></span><em></em><span></span></div>
      </div>
      <div class="wave-unit">
        <div class="eq-bars"><b></b><b></b><b></b><b></b><b></b></div>
        <div class="geo-nodes"><span></span><em></em><span></span></div>
        <div class="geo-chevrons"><i></i><i></i><i></i></div>
        <svg width="110" height="22" viewBox="0 0 110 22" fill="none">
          <path d="M2 11 Q 15 2, 28 11 T 54 11 T 80 11 T 106 11" stroke="#08080a" stroke-width="3" stroke-linecap="round"/>
        </svg>
        <div class="geo-nodes"><span></span><em></em><span></span></div>
      </div>
    </div>
  </div>
</header>

<main>
<section class="s profil" id="profil">
  <div>
    <p style="margin:0;color:var(--muted)">Halo, Perkenalkan!</p>
    <h2>Rendy Julian Haerra, S.Kom</h2>
    <p class="bio-text">Saya merupakan lulusan Sistem Informasi kampus Universitas Putra Indonesia "YPTK" Padang, yang berfokus di berbagai bidang seperti analisis proses bisnis, perancangan sistem, manajemen basis data, pemodelan proses bisnis (UML), Database, UI/UX, pengembangan website dan aplikasi.</p>
    <p class="bio-text">Memiliki pengalaman dalam pengembangan aplikasi pembelajaran bahasa Inggris untuk tingkat SMA beserta firebase yang terhubung secara realtime dan authentifikasi pengguna.</p>
    <a class="btn" href="#kontak">Hubungi Saya</a>
  </div>
  <div class="id-card">
    <div class="id-card-top">
      <div class="avatar-ring">RH</div>
      <div class="id-meta">
        <strong>Rendy Julian Haerra, S.Kom</strong>
        <small>Fresh Graduate Sistem Informasi</small>
      </div>
    </div>
    <div class="id-rows">
      <div><span>Bidang Studi</span><strong>S1 Sistem Informasi</strong></div>
      <div><span>Kampus</span><strong>UPI "YPTK" Padang</strong></div>
      <div><span>Fokus Sistem</span><strong>Analisis, UML, DB &amp; UI/UX</strong></div>
      <div><span>Fokus Dev</span><strong>Flutter, PHP, MySQL &amp; JS</strong></div>
      <div><span>Status</span><strong style="color:var(--accent)">Tersedia untuk Proyek</strong></div>
    </div>
  </div>
</section>

<section class="s" id="layanan">
  <h2>Fokus &amp; Layanan</h2>
  <p class="lead">Solusi digital end-to-end dari analisis sistem, pengembangan website, hingga aplikasi mobile.</p>
  <div class="grid3">
    <div class="card">
      <div class="ico">📱</div>
      <h3>Mobile App Development</h3>
      <p>Pengembangan aplikasi Android &amp; cross-platform menggunakan Flutter &amp; Dart, integrasi Firebase Firestore, serta autentikasi biometrik native (<code>local_auth</code>).</p>
    </div>
    <div class="card">
      <div class="ico">🌐</div>
      <h3>Website Development</h3>
      <p>Pengembangan website modern, responsif, dan dinamis menggunakan PHP, MySQL, JavaScript, CSS, dan HTML dengan struktur basis data yang terorganisir.</p>
    </div>
    <div class="card">
      <div class="ico">🗂️</div>
      <h3>Sistem Informasi &amp; UI/UX</h3>
      <p>Analisis proses bisnis, pemodelan UML, perancangan manajemen basis data, serta desain antarmuka modern yang bersih, cepat, dan mudah digunakan.</p>
    </div>
  </div>
</section>

<section class="s" id="keahlian">
  <h2>Keahlian</h2>
  <p class="lead">Perpaduan kemampuan teknis pemrograman dan analisis sistem dengan keterampilan interpersonal yang kuat.</p>
  <div class="skills-grid">
    <div class="card">
      <div class="skill-head">
        <div class="ico">💻</div>
        <h3>Teknis &amp; Pemrograman</h3>
      </div>
      <div class="skill-tiles">
        <div class="skill-tile"><span class="skill-dot"></span><div><strong>Flutter &amp; Dart</strong><span>Pengembangan aplikasi mobile Android &amp; cross-platform</span></div></div>
        <div class="skill-tile"><span class="skill-dot"></span><div><strong>PHP &amp; MySQL</strong><span>Pengembangan web dinamis &amp; manajemen basis data relasional</span></div></div>
        <div class="skill-tile"><span class="skill-dot"></span><div><strong>JavaScript, CSS &amp; HTML</strong><span>Antarmuka web responsif, interaktif, dan terstruktur</span></div></div>
        <div class="skill-tile"><span class="skill-dot"></span><div><strong>Analisis Sistem, UML &amp; UI/UX</strong><span>Pemodelan proses bisnis, desain alur sistem &amp; prototipe</span></div></div>
      </div>
    </div>

    <div class="card">
      <div class="skill-head">
        <div class="ico">🤝</div>
        <h3>Interpersonal &amp; Profesional</h3>
      </div>
      <div class="skill-tiles">
        <div class="skill-tile"><span class="skill-dot"></span><div><strong>Komunikasi</strong><span>Penyampaian informasi yang jelas, persuasif, dan terarah</span></div></div>
        <div class="skill-tile"><span class="skill-dot"></span><div><strong>Kerja Sama Tim</strong><span>Kolaborasi lintas divisi dalam proyek maupun organisasi</span></div></div>
        <div class="skill-tile"><span class="skill-dot"></span><div><strong>Kepemimpinan</strong><span>Pengambilan keputusan &amp; koordinasi tim skala besar</span></div></div>
        <div class="skill-tile"><span class="skill-dot"></span><div><strong>Manajemen Waktu</strong><span>Perencanaan jadwal kerja terstruktur &amp; tepat target</span></div></div>
      </div>
    </div>
  </div>
</section>

<section class="s" id="pengalaman">
  <h2>Pendidikan &amp; Pengalaman</h2>
  <p class="lead">Latar belakang akademik serta pengalaman.</p>

  <div class="card edu-card">
    <h3>Pendidikan</h3>
    <div class="edu-grid">
      <div class="item">
        <small>Fresh Graduate • Lulusan 2026</small>
        <strong>S1 Sistem Informasi (S.Kom)</strong>
        <p>Universitas Putra Indonesia "YPTK" Padang.</p>
      </div>
    </div>
  </div>

  <div class="tl">
    <div class="card">
      <h3>Pengalaman Magang</h3>
      <div class="item">
        <small>Badan Pemeriksa Keuangan (BPK)</small>
        <strong>Staf Administrasi &amp; Front Office</strong>
        <p>Selama magang di BPK Sumatera Barat sebagai Staf Administrasi dan Front Office, saya bertugas memberikan layanan informasi, bertanggung jawab pengurusan pengesahan SPD (penandatanganan dan stempel resmi), verifikasi kelengkapan berkas SPT serta laporan kedinasan, penyelarasan data pustaka/arsip, hingga pengelolaan pendataan dan penataan logistik barang kiriman masuk secara terorganisir.</p>
      </div>
    </div>

    <div class="card">
      <h3>Pengalaman Organisasi</h3>
      <div class="item">
        <small>Event Kampus • &gt; 800 Peserta</small>
        <strong>Ketua Pelaksana — Hari Ikatan Republik Mahasiswa (HIRM)</strong>
        <p>Memimpin koordinasi kepanitiaan, perencanaan teknis acara, dan komunikasi lintas divisi dalam menyukseskan penyelenggaraan event kampus Hari Ikatan Republik Mahasiswa (HIRM) yang diikuti oleh lebih dari 800 peserta.</p>
      </div>
      <div class="item">
        <small>2 Tahun Aktif • Organisasi Kampus</small>
        <strong>Pengurus BEM &amp; Himpunan Mahasiswa</strong>
        <p>Aktif berkontribusi selama 2 tahun dalam pelaksanaan program kerja kemahasiswaan, kerja sama tim, kepemimpinan, serta manajemen waktu organisasi yang terstruktur.</p>
      </div>
    </div>
  </div>
</section>

<section class="s" id="karya">
  <h2>Karya Pilihan</h2>
  <p class="lead">Klik kategori untuk menyaring, atau klik kartu proyek untuk melihat studi kasus dan galeri tampilan lengkap.</p>
  <div class="filters" role="group" aria-label="Filter karya">
    <button class="chip" aria-pressed="true" data-f="all">Semua</button>
    <button class="chip" aria-pressed="false" data-f="sistem">Sistem &amp; UI</button>
    <button class="chip" aria-pressed="false" data-f="web">Website</button>
  </div>
  <div class="works" id="works">
    <button type="button" class="work" data-c="sistem"
      data-title="Aplikasi Pembelajaran Bahasa Inggris Tingkat SMA (EnglishHub)"
      data-cat="Sistem &amp; UI"
      data-problem="Kebutuhan media pembelajaran bahasa Inggris SMA Kelas 11 yang interaktif, terstruktur, dan mendukung akses belajar mandiri."
      data-solution="Merancang antarmuka UI/UX dan membangun aplikasi EnglishHub menggunakan metode Rapid Application Development (RAD) dengan fitur login biometrik, absen, susun kata, kamus mini, video materi, dan latihan soal."
      data-stack="Metode RAD, UML, Flutter, Firebase, UI/UX">
      <div>
        <div class="work-top"><span class="work-cat">Sistem &amp; UI</span><span class="work-arrow">↗</span></div>
        <div class="work-screens" aria-label="Preview 4 layar aplikasi EnglishHub">
          <div class="phone-shot"><img src="<?php echo htmlspecialchars($ap1Src, ENT_QUOTES, 'UTF-8'); ?>" data-label="Halaman Login &amp; Autentikasi Biometrik" alt="Login EnglishHub"></div>
          <div class="phone-shot"><img src="<?php echo htmlspecialchars($ap2Src, ENT_QUOTES, 'UTF-8'); ?>" data-label="Beranda EnglishHub SMA Kelas 11" alt="Beranda EnglishHub"></div>
          <div class="phone-shot"><img src="<?php echo htmlspecialchars($ap3Src, ENT_QUOTES, 'UTF-8'); ?>" data-label="Pemutar Video Pembelajaran Materi" alt="Video Pembelajaran EnglishHub"></div>
          <div class="phone-shot"><img src="<?php echo htmlspecialchars($ap4Src, ENT_QUOTES, 'UTF-8'); ?>" data-label="Ringkasan Materi &amp; Pola Kalimat" alt="Materi EnglishHub"></div>
        </div>
        <h3>Aplikasi Pembelajaran Bahasa Inggris SMA</h3>
        <p>Aplikasi mobile pembelajaran bahasa Inggris interaktif untuk siswa SMA dengan fitur kuis, kamus, dan video materi.</p>
      </div>
      <div class="stack-mini">
        <span>Flutter</span><span>Firebase</span><span>UML</span><span>UI/UX</span>
      </div>
    </button>
  </div>
</section>

<section class="s" id="kontak">
  <div class="contact">
    <div class="contact-top">
      <h2>Contact Person</h2>
      <p>Hubungi saya langsung melalui kanal berikut untuk diskusi proyek, kolaborasi, maupun peluang kerja.</p>
    </div>

    <div class="cp-grid">
      <a class="cp-link" href="https://wa.me/6282174972189" target="_blank" rel="noopener noreferrer">
        <span class="cp-icon">📞</span>
        <span class="cp-info">
          <small>No. HP / WhatsApp</small>
          <strong>082174972189</strong>
        </span>
        <span class="cp-go">↗</span>
      </a>

      <a class="cp-link" href="mailto:rendyker123@gmail.com">
        <span class="cp-icon">✉️</span>
        <span class="cp-info">
          <small>Gmail</small>
          <strong>rendyker123@gmail.com</strong>
        </span>
        <span class="cp-go">↗</span>
      </a>

      <a class="cp-link" href="https://instagram.com/rndylian" target="_blank" rel="noopener noreferrer">
        <span class="cp-icon">📷</span>
        <span class="cp-info">
          <small>Instagram</small>
          <strong>rendy</strong>
        </span>
        <span class="cp-go">↗</span>
      </a>

      <a class="cp-link" href="https://github.com/rendyjulianhaerra" target="_blank" rel="noopener noreferrer">
        <span class="cp-icon">💻</span>
        <span class="cp-info">
          <small>GitHub</small>
          <strong>github.com/rendyjulianhaerra</strong>
        </span>
        <span class="cp-go">↗</span>
      </a>
    </div>
  </div>
</section>
</main>

<footer>© 2026 Rendy Julian Haerra, S.Kom • Dibangun dengan HTML, CSS &amp; JavaScript.</footer>

<dialog id="modal">
  <div class="modal-head">
    <div>
      <span class="work-cat" id="m-cat">Kategori</span>
      <h3 id="m-title" style="margin:8px 0 0;font-size:20px;color:#fff">Judul Proyek</h3>
    </div>
    <button class="close-modal" id="close-modal" aria-label="Tutup detail">✕</button>
  </div>
  <div class="modal-gallery" id="m-gallery" hidden>
    <div class="modal-stage"><img id="m-img" src="" alt="Preview proyek"></div>
    <div class="modal-caption" id="m-caption"></div>
    <div class="modal-thumbs" id="m-thumbs"></div>
  </div>
  <div class="modal-sec"><strong>Tantangan</strong><span id="m-problem"></span></div>
  <div class="modal-sec"><strong>Solusi &amp; Implementasi</strong><span id="m-solution"></span></div>
  <div class="modal-sec"><strong>Tech Stack &amp; Tools</strong><span id="m-stack" style="color:var(--accent);font-family:'JetBrains Mono',monospace;font-size:12.5px"></span></div>
  <div style="margin-top:20px;display:flex;justify-content:flex-end">
    <a class="btn" href="#kontak" id="m-cta">Diskusikan Proyek Serupa</a>
  </div>
</dialog>

<script>
(function(){
  document.querySelectorAll('.phone-shot img').forEach(function(img){
    function showMissing(){
      var box=img.parentElement;
      box.classList.add('missing');
      box.innerHTML='<span>'+img.alt+'</span>';
    }
    img.addEventListener('error',showMissing);
    if(img.complete&&img.naturalWidth===0)showMissing();
  });

  document.querySelectorAll('.work-thumb img').forEach(function(img){
    function showPlaceholder(){
      var box=img.parentElement,file=box.dataset.placeholder||'proyek-website.jpg';
      box.classList.add('no-img');
      box.innerHTML='<span>🖼️</span><small>Tambahkan foto: '+file+'</small>';
    }
    img.addEventListener('error',showPlaceholder);
    if(img.complete&&img.naturalWidth===0)showPlaceholder();
  });

  var nav=document.getElementById('nav'),links=document.getElementById('links'),burger=document.getElementById('burger'),progress=document.getElementById('progress');
  var anchors=[].slice.call(links.querySelectorAll('a'));
  function setMenu(o){links.classList.toggle('open',o);burger.setAttribute('aria-expanded',o);document.getElementById('bi').setAttribute('d',o?'M6 6l12 12M18 6L6 18':'M4 7h16M4 12h16M4 17h16')}
  burger.addEventListener('click',function(){setMenu(!links.classList.contains('open'))});
  anchors.forEach(function(a){a.addEventListener('click',function(){setMenu(false)})});
  document.addEventListener('keydown',function(e){if(e.key==='Escape')setMenu(false)});
  document.addEventListener('click',function(e){if(!nav.contains(e.target))setMenu(false)});

  var secs=anchors.map(function(a){return document.querySelector(a.getAttribute('href'))});
  function onScroll(){
    var st=window.scrollY;
    nav.classList.toggle('scrolled',st>12);
    var docH=document.documentElement.scrollHeight-window.innerHeight;
    progress.style.width=(docH>0?(st/docH)*100:0)+'%';
    var y=st+140,cur=-1;
    secs.forEach(function(s,i){if(s&&s.offsetTop<=y)cur=i});
    if(window.innerHeight+st>=document.body.scrollHeight-4)cur=secs.length-1;
    anchors.forEach(function(a,i){a.classList.toggle('active',i===cur)});
  }
  window.addEventListener('scroll',onScroll,{passive:true});
  onScroll();

  var dots=document.querySelectorAll('.dot');
  dots.forEach(function(d){
    d.addEventListener('click',function(){
      dots.forEach(function(x){x.setAttribute('aria-pressed',x===d)});
      var t=d.dataset.theme;
      if(t==='gold')document.documentElement.removeAttribute('data-accent');
      else document.documentElement.setAttribute('data-accent',t);
    });
  });

  document.querySelectorAll('.card,.work').forEach(function(el){
    el.addEventListener('mousemove',function(e){
      var r=el.getBoundingClientRect();
      el.style.setProperty('--mx',(e.clientX-r.left)+'px');
      el.style.setProperty('--my',(e.clientY-r.top)+'px');
    });
  });

  var chips=document.querySelectorAll('.chip'),works=document.querySelectorAll('.work');
  chips.forEach(function(c){
    c.addEventListener('click',function(){
      chips.forEach(function(x){x.setAttribute('aria-pressed',x===c)});
      works.forEach(function(w){w.hidden=!(c.dataset.f==='all'||w.dataset.c===c.dataset.f)});
    });
  });

  var modal=document.getElementById('modal'),mGallery=document.getElementById('m-gallery'),mImg=document.getElementById('m-img'),mCaption=document.getElementById('m-caption'),mThumbs=document.getElementById('m-thumbs');
  function setModalSlide(items,index){
    var item=items[index]; if(!item)return;
    mImg.src=item.src; mImg.alt=item.label;
    mCaption.textContent=(index+1)+' / '+items.length+' — '+item.label;
    mGallery.hidden=false;
    [].slice.call(mThumbs.children).forEach(function(btn,idx){btn.classList.toggle('active',idx===index)});
  }
  works.forEach(function(w){
    w.addEventListener('click',function(){
      document.getElementById('m-cat').textContent=w.dataset.cat;
      document.getElementById('m-title').textContent=w.dataset.title;
      document.getElementById('m-problem').textContent=w.dataset.problem;
      document.getElementById('m-solution').textContent=w.dataset.solution;
      document.getElementById('m-stack').textContent=w.dataset.stack;
      var imgs=[].slice.call(w.querySelectorAll('img')).filter(function(im){return im.complete&&im.naturalWidth>0});
      var items=imgs.map(function(im){return {src:im.currentSrc||im.src,label:im.dataset.label||im.alt||w.dataset.title}});
      mThumbs.innerHTML='';
      if(items.length>0){
        if(items.length>1){
          mThumbs.hidden=false;
          items.forEach(function(it,idx){
            var b=document.createElement('button'); b.type='button'; b.className='m-thumb'+(idx===0?' active':'');
            var im=document.createElement('img'); im.src=it.src; im.alt=it.label; b.appendChild(im);
            b.addEventListener('click',function(ev){ev.stopPropagation();setModalSlide(items,idx)});
            mThumbs.appendChild(b);
          });
        }else{mThumbs.hidden=true}
        setModalSlide(items,0);
      }else{mGallery.hidden=true}
      modal.showModal();
    });
  });
  document.getElementById('close-modal').addEventListener('click',function(){modal.close()});
  document.getElementById('m-cta').addEventListener('click',function(){modal.close()});
  modal.addEventListener('click',function(e){if(e.target===modal)modal.close()});
})();
</script>
</body>
</html>