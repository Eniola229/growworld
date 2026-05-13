<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GrowWorld — Social Media Growth</title>
<meta name="description" content="GrowWorld — Real followers, real engagement, real growth across every major platform.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Clash+Display:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}

:root{
  --bg:#080A0F;
  --bg2:#0D1017;
  --surface:#111520;
  --surface2:#161B28;
  --border:rgba(255,255,255,0.07);
  --border2:rgba(255,255,255,0.12);
  --lime:#C8F135;
  --lime-dim:#9BBF1F;
  --text:#F0F2F8;
  --muted:#6B7A99;
  --softer:#3A4562;
  --white:#FFFFFF;
}

html{scroll-behavior:smooth}
body{
  font-family:'Instrument Sans',sans-serif;
  background:var(--bg);
  color:var(--text);
  overflow-x:hidden;
  cursor:none;
}

/* CURSOR */
.cur{width:8px;height:8px;background:var(--lime);border-radius:50%;position:fixed;pointer-events:none;z-index:99999;transition:transform .1s,background .2s;mix-blend-mode:difference}
.cur-ring{width:32px;height:32px;border:1px solid rgba(200,241,53,0.4);border-radius:50%;position:fixed;pointer-events:none;z-index:99998;transition:all .18s ease}
.cur-ring.hover{transform:scale(2);border-color:rgba(200,241,53,0.7)}

/* NAV */
nav{
  position:fixed;top:0;left:0;width:100%;z-index:1000;
  padding:1.4rem 3rem;
  display:flex;justify-content:space-between;align-items:center;
  transition:all .4s;
}
nav.scrolled{
  background:rgba(8,10,15,0.88);
  backdrop-filter:blur(20px);
  border-bottom:1px solid var(--border);
}
.logo{
  font-family:'Fraunces',serif;
  font-size:1.6rem;
  font-weight:700;
  color:var(--white);
  text-decoration:none;
  letter-spacing:-0.5px;
}
.logo em{color:var(--lime);font-style:normal}
.nav-links{display:flex;gap:2.5rem;list-style:none}
.nav-links a{
  color:var(--muted);text-decoration:none;
  font-size:.82rem;font-weight:500;letter-spacing:.5px;
  transition:color .3s;
}
.nav-links a:hover{color:var(--text)}
.nav-right{display:flex;gap:.8rem;align-items:center}
.btn{
  font-family:'Instrument Sans',sans-serif;
  font-weight:600;font-size:.8rem;
  padding:.6rem 1.5rem;border-radius:2px;
  text-decoration:none;cursor:none;border:none;
  display:inline-flex;align-items:center;gap:.4rem;
  transition:all .25s;letter-spacing:.3px;
}
.btn-outline{color:var(--muted);background:transparent;border:1px solid var(--softer)}
.btn-outline:hover{color:var(--text);border-color:var(--border2)}
.btn-fill{background:var(--lime);color:#080A0F;font-weight:700}
.btn-fill:hover{background:#D8FF50;transform:translateY(-1px)}

/* HERO */
.hero{
  min-height:100vh;
  padding:8rem 3rem 5rem;
  display:grid;
  grid-template-columns:1fr 1fr;
  align-items:center;
  gap:4rem;
  position:relative;
  overflow:hidden;
  max-width:1500px;
  margin:0 auto;
}
.hero-bg-grid{
  position:fixed;inset:0;
  background-image:
    linear-gradient(var(--border) 1px,transparent 1px),
    linear-gradient(90deg,var(--border) 1px,transparent 1px);
  background-size:60px 60px;
  pointer-events:none;
  z-index:0;
  opacity:.4;
}
.hero-blob{
  position:absolute;
  width:700px;height:700px;
  background:radial-gradient(circle,rgba(200,241,53,0.055) 0%,transparent 65%);
  top:-200px;right:-100px;
  pointer-events:none;
}
.hero-left{position:relative;z-index:1}
.hero-tag{
  font-family:'JetBrains Mono',monospace;
  font-size:.7rem;color:var(--lime);
  letter-spacing:2.5px;text-transform:uppercase;
  display:inline-flex;align-items:center;gap:.7rem;
  margin-bottom:2rem;
  opacity:0;animation:fadeUp .8s ease forwards .2s;
}
.hero-tag span{
  display:inline-block;width:28px;height:1px;background:var(--lime);
}
.hero h1{
  font-family:'Fraunces',serif;
  font-size:clamp(4.5rem,7.5vw,8.5rem);
  line-height:.93;
  font-weight:700;
  letter-spacing:-2px;
  color:var(--white);
  opacity:0;animation:fadeUp 1s ease forwards .4s;
}
.hero h1 .hollow{
  -webkit-text-stroke:1.5px rgba(240,242,248,0.22);
  color:transparent;
}
.hero h1 .accent{color:var(--lime)}
.hero-sub{
  color:var(--muted);
  font-size:1rem;line-height:1.75;
  max-width:420px;margin-top:2rem;
  opacity:0;animation:fadeUp .9s ease forwards .6s;
}
.hero-ctas{
  display:flex;gap:1rem;align-items:center;
  margin-top:2.5rem;
  opacity:0;animation:fadeUp .9s ease forwards .75s;
}
.btn-hero{padding:.9rem 2.2rem;font-size:.88rem}
.hero-proof{
  display:flex;align-items:center;gap:1.5rem;
  margin-top:3rem;
  opacity:0;animation:fadeUp .9s ease forwards .9s;
}
.avatar-stack{display:flex}
.avatar{
  width:34px;height:34px;border-radius:50%;
  border:2px solid var(--bg);
  margin-right:-10px;
  font-size:.7rem;font-weight:700;
  display:flex;align-items:center;justify-content:center;
  background:var(--surface2);color:var(--muted);
}
.avatar-stack .av1{background:#C8F135;color:#080A0F}
.avatar-stack .av2{background:#4A9EFF;color:#fff}
.avatar-stack .av3{background:#FF6B6B;color:#fff}
.avatar-stack .av4{background:#A78BFA;color:#fff}
.proof-text{font-size:.8rem;color:var(--muted);line-height:1.4}
.proof-text strong{color:var(--text);display:block;font-size:.95rem}

/* HERO RIGHT */
.hero-right{
  position:relative;z-index:1;
  opacity:0;animation:fadeUp 1s ease forwards .5s;
}
.dashboard-mock{
  background:var(--surface);
  border:1px solid var(--border);
  border-radius:12px;
  overflow:hidden;
  position:relative;
}
.db-topbar{
  padding:.7rem 1rem;
  background:var(--bg2);
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;
}
.db-dots{display:flex;gap:.4rem}
.db-dot{width:9px;height:9px;border-radius:50%}
.db-title{
  font-family:'JetBrains Mono',monospace;
  font-size:.6rem;color:var(--muted);letter-spacing:1px;
}
.db-status{
  display:flex;align-items:center;gap:.4rem;
  font-family:'JetBrains Mono',monospace;
  font-size:.58rem;color:#22C55E;letter-spacing:1px;
}
.pulse-dot{
  width:6px;height:6px;background:#22C55E;border-radius:50%;
  animation:pulsate 1.5s ease-in-out infinite;
}
.db-body{padding:1.2rem}
.db-stats-row{
  display:grid;grid-template-columns:repeat(3,1fr);
  gap:.6rem;margin-bottom:1rem;
}
.db-stat{
  background:var(--bg2);border:1px solid var(--border);
  border-radius:6px;padding:.8rem;
}
.db-stat-num{
  font-family:'Fraunces',serif;
  font-size:1.5rem;font-weight:700;
  line-height:1;color:var(--white);
  margin-bottom:.2rem;
}
.db-stat-num.g{color:var(--lime)}
.db-stat-label{
  font-family:'JetBrains Mono',monospace;
  font-size:.55rem;color:var(--muted);
  letter-spacing:1px;text-transform:uppercase;
}
.db-chart{
  background:var(--bg2);border:1px solid var(--border);
  border-radius:6px;padding:1rem;margin-bottom:.8rem;
}
.db-chart-header{
  display:flex;justify-content:space-between;align-items:center;
  margin-bottom:.8rem;
}
.db-chart-title{
  font-size:.72rem;font-weight:600;color:var(--text);
}
.db-chart-badge{
  font-family:'JetBrains Mono',monospace;
  font-size:.58rem;color:var(--lime);
  background:rgba(200,241,53,0.1);
  border:1px solid rgba(200,241,53,0.2);
  padding:.15rem .5rem;border-radius:2px;
}
.chart-bars{display:flex;align-items:flex-end;gap:3px;height:60px}
.bar{
  flex:1;border-radius:2px 2px 0 0;
  background:var(--softer);
  transition:background .3s;
}
.bar.active{background:var(--lime)}
.bar:hover{background:rgba(200,241,53,0.6)}
.db-orders{
  display:flex;flex-direction:column;gap:.4rem;
  max-height:130px;overflow:hidden;position:relative;
}
.db-orders::after{
  content:'';position:absolute;bottom:0;left:0;right:0;
  height:30px;background:linear-gradient(transparent,var(--surface));
}
.order-item{
  background:var(--bg2);border:1px solid var(--border);
  border-radius:5px;padding:.55rem .8rem;
  display:flex;align-items:center;gap:.8rem;
  animation:slideOrder .4s ease;
}
@keyframes slideOrder{from{opacity:0;transform:translateX(-8px)}to{opacity:1;transform:translateX(0)}}
.order-icon{
  width:26px;height:26px;border-radius:5px;
  display:flex;align-items:center;justify-content:center;
  font-size:.75rem;flex-shrink:0;
}
.order-info{flex:1;min-width:0}
.order-name{font-size:.7rem;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.order-detail{font-family:'JetBrains Mono',monospace;font-size:.58rem;color:var(--muted);margin-top:.1rem}
.order-status{
  font-family:'JetBrains Mono',monospace;
  font-size:.58rem;padding:.18rem .55rem;
  border-radius:2px;flex-shrink:0;
}
.st-done{background:rgba(34,197,94,0.12);color:#22C55E;border:1px solid rgba(34,197,94,0.2)}
.st-live{background:rgba(200,241,53,0.1);color:var(--lime);border:1px solid rgba(200,241,53,0.2)}
.st-queue{background:rgba(107,122,153,0.1);color:var(--muted);border:1px solid rgba(107,122,153,0.2)}

/* TICKER */
.ticker-section{
  border-top:1px solid var(--border);
  border-bottom:1px solid var(--border);
  overflow:hidden;padding:.85rem 0;
  background:var(--bg2);
  position:relative;z-index:1;
}
.ticker-inner{display:flex;width:max-content;animation:tick 28s linear infinite}
.t-item{
  display:inline-flex;align-items:center;gap:.8rem;
  padding:0 2rem;
  font-family:'JetBrains Mono',monospace;
  font-size:.68rem;letter-spacing:1px;
  color:var(--softer);text-transform:uppercase;
  white-space:nowrap;
}
.t-item b{color:var(--lime)}
.t-sep{color:var(--softer);font-size:.4rem}
@keyframes tick{from{transform:translateX(0)}to{transform:translateX(-50%)}}

/* STATS ROW */
.stats-row{
  display:grid;grid-template-columns:repeat(3,1fr);
  max-width:1200px;margin:0 auto;
  border-bottom:1px solid var(--border);
  position:relative;z-index:1;
}
.stat-col{
  padding:4rem 3rem;
  border-right:1px solid var(--border);
  position:relative;
  overflow:hidden;
}
.stat-col:last-child{border-right:none}
.stat-col::before{
  content:'';position:absolute;
  bottom:0;left:0;width:100%;height:3px;
  background:var(--lime);
  transform:scaleX(0);transform-origin:left;
  transition:transform .5s ease;
}
.stat-col:hover::before{transform:scaleX(1)}
.stat-big{
  font-family:'Fraunces',serif;
  font-size:4.5rem;font-weight:700;
  line-height:1;color:var(--white);
}
.stat-big em{color:var(--lime);font-style:normal}
.stat-desc{
  color:var(--muted);
  font-size:.78rem;letter-spacing:1.5px;
  text-transform:uppercase;margin-top:.6rem;
  font-weight:500;
}

/* FEATURES */
.features-section{
  padding:8rem 3rem;
  max-width:1200px;margin:0 auto;
  position:relative;z-index:1;
}
.section-label{
  font-family:'JetBrains Mono',monospace;
  font-size:.68rem;color:var(--lime);
  letter-spacing:2.5px;text-transform:uppercase;
  display:flex;align-items:center;gap:.8rem;
  margin-bottom:3.5rem;
}
.section-label::after{content:'';flex:1;height:1px;background:var(--border);max-width:60px}
.features-title{
  font-family:'Fraunces',serif;
  font-size:clamp(2.5rem,5vw,4.5rem);
  font-weight:700;line-height:1.05;
  color:var(--white);letter-spacing:-1.5px;
  margin-bottom:5rem;
  max-width:600px;
}
.feat-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:1px;
  background:var(--border);
  border:1px solid var(--border);
  border-radius:4px;
  overflow:hidden;
}
.feat-card{
  background:var(--bg);
  padding:2.5rem 2rem;
  position:relative;
  overflow:hidden;
  transition:background .3s;
}
.feat-card:hover{background:var(--surface)}
.feat-n{
  font-family:'JetBrains Mono',monospace;
  font-size:.6rem;color:var(--softer);
  letter-spacing:2px;margin-bottom:1.5rem;
}
.feat-icon-wrap{
  width:44px;height:44px;
  border:1px solid var(--border2);
  border-radius:6px;
  display:flex;align-items:center;justify-content:center;
  margin-bottom:1.2rem;
  font-size:1.1rem;
  transition:border-color .3s,background .3s;
}
.feat-card:hover .feat-icon-wrap{border-color:rgba(200,241,53,0.3);background:rgba(200,241,53,0.06)}
.feat-card h3{
  font-size:1rem;font-weight:700;
  color:var(--text);margin-bottom:.7rem;
}
.feat-card p{
  font-size:.85rem;color:var(--muted);
  line-height:1.65;font-weight:400;
}
.feat-accent-line{
  position:absolute;bottom:0;left:0;
  width:0;height:2px;background:var(--lime);
  transition:width .4s ease;
}
.feat-card:hover .feat-accent-line{width:100%}

/* PLATFORMS */
.platforms-section{
  padding:8rem 3rem;
  background:var(--bg2);
  border-top:1px solid var(--border);
  position:relative;z-index:1;
}
.platforms-inner{max-width:1200px;margin:0 auto}
.platforms-header{
  display:grid;grid-template-columns:1fr 1fr;
  gap:4rem;align-items:end;
  margin-bottom:4rem;
}
.platforms-header h2{
  font-family:'Fraunces',serif;
  font-size:clamp(2.5rem,5vw,4rem);
  font-weight:700;line-height:1.05;
  color:var(--white);letter-spacing:-1px;
}
.platforms-header p{
  color:var(--muted);font-size:.92rem;
  line-height:1.7;padding-top:1rem;
  border-top:1px solid var(--border);
}

.plat-marquee{overflow:hidden;position:relative}
.plat-marquee::before,.plat-marquee::after{
  content:'';position:absolute;top:0;bottom:0;width:120px;z-index:2;pointer-events:none;
}
.plat-marquee::before{left:0;background:linear-gradient(to right,var(--bg2),transparent)}
.plat-marquee::after{right:0;background:linear-gradient(to left,var(--bg2),transparent)}
.plat-track{display:flex;gap:12px;width:max-content;animation:platScroll 20s linear infinite}
.plat-track:hover{animation-play-state:paused}
.plat-pill{
  background:var(--surface);
  border:1px solid var(--border);
  border-radius:50px;
  padding:.65rem 1.3rem;
  display:flex;align-items:center;gap:.6rem;
  white-space:nowrap;
  transition:border-color .3s;
}
.plat-pill:hover{border-color:rgba(200,241,53,0.3)}
.plat-pill i{font-size:1rem;color:var(--muted)}
.plat-pill span{
  font-size:.75rem;font-weight:600;
  color:var(--muted);letter-spacing:.3px;
}
@keyframes platScroll{from{transform:translateX(0)}to{transform:translateX(-50%)}}

/* RESELLER / API */
.dev-section{
  padding:8rem 3rem;
  position:relative;overflow:hidden;
  border-top:1px solid var(--border);
  z-index:1;
}
.dev-bg{
  position:absolute;inset:0;
  background:radial-gradient(ellipse 80% 60% at 60% 50%,rgba(200,241,53,0.04),transparent);
  pointer-events:none;
}
.dev-inner{max-width:1200px;margin:0 auto}
.dev-grid{
  display:grid;grid-template-columns:1fr 1fr;
  gap:1px;background:var(--border);
  border:1px solid var(--border);
  border-radius:4px;overflow:hidden;
  margin-top:4rem;
}
.dev-card{
  background:var(--bg);
  padding:3rem;
  transition:background .3s;
}
.dev-card:hover{background:var(--surface)}
.dev-card-eyebrow{
  font-family:'JetBrains Mono',monospace;
  font-size:.6rem;color:var(--muted);
  letter-spacing:2px;text-transform:uppercase;
  margin-bottom:1.5rem;
}
.dev-card h3{
  font-family:'Fraunces',serif;
  font-size:1.6rem;font-weight:700;
  color:var(--white);margin-bottom:1rem;
  letter-spacing:-.5px;
}
.dev-card p{color:var(--muted);font-size:.9rem;line-height:1.7;margin-bottom:2rem}
.check-list{list-style:none;display:flex;flex-direction:column;gap:.7rem;margin-bottom:2.5rem}
.check-list li{
  display:flex;align-items:center;gap:.75rem;
  color:var(--muted);font-size:.85rem;
}
.check-list li::before{
  content:'↗';color:var(--lime);font-weight:700;font-size:.9rem;flex-shrink:0;
}
.code-block{
  background:var(--bg2);border:1px solid var(--border2);
  border-radius:6px;padding:1.2rem;
  font-family:'JetBrains Mono',monospace;
  font-size:.7rem;line-height:1.9;
  margin-bottom:2rem;overflow-x:auto;
}
.c-comment{color:var(--softer)}
.c-method{color:#FF6B9D}
.c-url{color:#4A9EFF}
.c-key{color:var(--muted)}
.c-val{color:var(--lime)}
.dev-btns{display:flex;gap:.6rem;flex-wrap:wrap}
.btn-dim{
  background:rgba(200,241,53,0.06);
  color:var(--lime-dim);
  border:1px solid rgba(200,241,53,0.15);
  font-size:.78rem;padding:.55rem 1.2rem;
}
.btn-dim:hover{background:rgba(200,241,53,0.12);border-color:rgba(200,241,53,0.3)}

/* CTA */
.cta-section{
  padding:10rem 3rem;
  text-align:center;
  position:relative;overflow:hidden;
  border-top:1px solid var(--border);
  background:var(--bg2);
  z-index:1;
}
.cta-bg{
  position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);
  width:900px;height:400px;
  background:radial-gradient(ellipse,rgba(200,241,53,0.08),transparent 65%);
  pointer-events:none;
}
.cta-section h2{
  font-family:'Fraunces',serif;
  font-size:clamp(4rem,9vw,9rem);
  font-weight:700;line-height:.9;
  letter-spacing:-3px;color:var(--white);
  margin-bottom:2rem;position:relative;z-index:1;
}
.cta-section h2 .hollow{
  -webkit-text-stroke:1px rgba(240,242,248,0.18);
  color:transparent;
}
.cta-section p{
  color:var(--muted);font-size:1rem;
  max-width:420px;margin:0 auto 3rem;
  line-height:1.7;position:relative;z-index:1;
}
.cta-section .btn{position:relative;z-index:1}
.cta-note{
  margin-top:1.5rem;
  font-family:'JetBrains Mono',monospace;
  font-size:.65rem;color:var(--softer);
  letter-spacing:1.5px;position:relative;z-index:1;
}

/* FOOTER */
footer{
  background:var(--bg);
  border-top:1px solid var(--border);
  padding:5rem 3rem 2rem;
  position:relative;z-index:1;
}
.footer-grid{
  max-width:1200px;margin:0 auto;
  display:grid;grid-template-columns:2.5fr 1fr 1fr 1fr;
  gap:4rem;
  padding-bottom:3rem;
  border-bottom:1px solid var(--border);
  margin-bottom:2rem;
}
.footer-brand-name{
  font-family:'Fraunces',serif;
  font-size:1.8rem;font-weight:700;
  color:var(--white);margin-bottom:1rem;
  display:block;text-decoration:none;
}
.footer-brand-name em{color:var(--lime);font-style:normal}
.footer-brand p{color:var(--muted);font-size:.85rem;line-height:1.65;max-width:270px;margin-bottom:1.5rem}
.socials{display:flex;gap:.5rem}
.soc-link{
  width:36px;height:36px;
  border:1px solid var(--border);border-radius:3px;
  display:flex;align-items:center;justify-content:center;
  color:var(--muted);text-decoration:none;font-size:.85rem;
  transition:all .25s;
}
.soc-link:hover{border-color:var(--lime);color:var(--lime)}
.footer-col h5{
  font-size:.68rem;letter-spacing:2px;text-transform:uppercase;
  color:var(--text);margin-bottom:1.2rem;font-weight:700;
}
.footer-col ul{list-style:none;display:flex;flex-direction:column;gap:.65rem}
.footer-col a{color:var(--muted);text-decoration:none;font-size:.85rem;transition:color .25s}
.footer-col a:hover{color:var(--text)}
.footer-bottom{
  max-width:1200px;margin:0 auto;
  display:flex;justify-content:space-between;
  align-items:center;flex-wrap:wrap;gap:1rem;
}
.footer-bottom p{
  font-family:'JetBrains Mono',monospace;
  font-size:.65rem;color:var(--softer);
  letter-spacing:.5px;
}

/* ANIMATIONS */
@keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
@keyframes pulsate{0%,100%{opacity:1;box-shadow:0 0 0 0 rgba(34,197,94,.4)}50%{opacity:.7;box-shadow:0 0 0 4px rgba(34,197,94,0)}}

.reveal{opacity:0;transform:translateY(20px);transition:opacity .7s ease,transform .7s ease}
.reveal.vis{opacity:1;transform:none}

/* RESPONSIVE */
@media(max-width:1024px){
  .hero{grid-template-columns:1fr;padding:7rem 2rem 4rem}
  .hero-right{display:none}
  .stats-row{grid-template-columns:1fr}
  .stat-col{border-right:none;border-bottom:1px solid var(--border);padding:2.5rem 2rem}
  .feat-grid{grid-template-columns:1fr}
  .platforms-header{grid-template-columns:1fr}
  .dev-grid{grid-template-columns:1fr}
  .footer-grid{grid-template-columns:1fr 1fr;gap:2rem}
  nav{padding:1.2rem 1.5rem}
  .nav-links{display:none}
  .features-section,.platforms-section,.dev-section,.cta-section{padding:5rem 1.5rem}
}
@media(max-width:600px){
  footer{padding:3rem 1.5rem 2rem}
  .footer-grid{grid-template-columns:1fr}
  .cta-section h2{letter-spacing:-2px}
}

/* ICON SUBSTITUTES */
.ico{display:inline-flex;align-items:center;justify-content:center;font-style:normal}
</style>
</head>
<body>

<div class="cur" id="cur"></div>
<div class="cur-ring" id="curRing"></div>
<div class="hero-bg-grid"></div>

<!-- NAV -->
<nav id="nav">
  <a href="#" class="logo">Grow<em>World</em></a>
  <ul class="nav-links">
    <li><a href="#features">Features</a></li>
    <li><a href="#platforms">Platforms</a></li>
    <li><a href="#dev">API</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
  <div class="nav-right">
    <a href="/login" class="btn btn-outline">Log in</a>
    <a href="/register" class="btn btn-fill">Get Started →</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-blob"></div>

  <div class="hero-left">
    <div class="hero-tag"><span></span>Social Media Growth Platform</div>
    <h1>
      Grow<br>
      <span class="hollow">Your</span><br>
      <span class="accent">World.</span>
    </h1>
    <p class="hero-sub">Real followers, real engagement, real results — across Instagram, TikTok, YouTube, and 13 more platforms. Built for creators who mean business.</p>
    <div class="hero-ctas">
      <a href="/register" class="btn btn-fill btn-hero">Start Growing →</a>
      <a href="#features" class="btn btn-outline btn-hero">See How It Works</a>
    </div>
    <div class="hero-proof">
      <div class="avatar-stack">
        <div class="avatar av1">TK</div>
        <div class="avatar av2">SR</div>
        <div class="avatar av3">AO</div>
        <div class="avatar av4">LF</div>
        <div class="avatar">+</div>
      </div>
      <div class="proof-text">
        <strong>50,000+ creators</strong>
        growing their audience right now
      </div>
    </div>
  </div>

  <div class="hero-right">
    <div class="dashboard-mock">
      <div class="db-topbar">
        <div class="db-dots">
          <div class="db-dot" style="background:#FF5F57"></div>
          <div class="db-dot" style="background:#FFBD2E"></div>
          <div class="db-dot" style="background:#28C840"></div>
        </div>
        <span class="db-title">GROWWORLD DASHBOARD</span>
        <div class="db-status"><div class="pulse-dot"></div>LIVE</div>
      </div>
      <div class="db-body">
        <div class="db-stats-row">
          <div class="db-stat">
            <div class="db-stat-num g" id="dbFollowers">87.4K</div>
            <div class="db-stat-label">Followers Added</div>
          </div>
          <div class="db-stat">
            <div class="db-stat-num">2,341</div>
            <div class="db-stat-label">Orders Today</div>
          </div>
          <div class="db-stat">
            <div class="db-stat-num" style="font-size:1.1rem">99.9%</div>
            <div class="db-stat-label">Success Rate</div>
          </div>
        </div>

        <div class="db-chart">
          <div class="db-chart-header">
            <span class="db-chart-title">Growth This Week</span>
            <span class="db-chart-badge">↑ 34.2%</span>
          </div>
          <div class="chart-bars" id="chartBars"></div>
        </div>

        <div class="db-orders" id="ordersContainer">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TICKER -->
<div class="ticker-section">
  <div class="ticker-inner">
    <span class="t-item"><b>IG</b> Followers <span class="t-sep">●</span></span>
    <span class="t-item"><b>TT</b> Likes <span class="t-sep">●</span></span>
    <span class="t-item"><b>YT</b> Subscribers <span class="t-sep">●</span></span>
    <span class="t-item"><b>FB</b> Page Likes <span class="t-sep">●</span></span>
    <span class="t-item"><b>TW</b> Followers <span class="t-sep">●</span></span>
    <span class="t-item"><b>SP</b> Streams <span class="t-sep">●</span></span>
    <span class="t-item"><b>TG</b> Members <span class="t-sep">●</span></span>
    <span class="t-item"><b>LI</b> Connections <span class="t-sep">●</span></span>
    <span class="t-item"><b>SC</b> Plays <span class="t-sep">●</span></span>
    <span class="t-item"><b>DC</b> Members <span class="t-sep">●</span></span>
    <span class="t-item"><b>IG</b> Followers <span class="t-sep">●</span></span>
    <span class="t-item"><b>TT</b> Likes <span class="t-sep">●</span></span>
    <span class="t-item"><b>YT</b> Subscribers <span class="t-sep">●</span></span>
    <span class="t-item"><b>FB</b> Page Likes <span class="t-sep">●</span></span>
    <span class="t-item"><b>TW</b> Followers <span class="t-sep">●</span></span>
    <span class="t-item"><b>SP</b> Streams <span class="t-sep">●</span></span>
    <span class="t-item"><b>TG</b> Members <span class="t-sep">●</span></span>
    <span class="t-item"><b>LI</b> Connections <span class="t-sep">●</span></span>
    <span class="t-item"><b>SC</b> Plays <span class="t-sep">●</span></span>
    <span class="t-item"><b>DC</b> Members <span class="t-sep">●</span></span>
  </div>
</div>

<!-- STATS -->
<div class="stats-row">
  <div class="stat-col reveal">
    <div class="stat-big">50K<em>+</em></div>
    <div class="stat-desc">Happy Customers</div>
  </div>
  <div class="stat-col reveal">
    <div class="stat-big">10M<em>+</em></div>
    <div class="stat-desc">Orders Delivered</div>
  </div>
  <div class="stat-col reveal">
    <div class="stat-big">99.9<em>%</em></div>
    <div class="stat-desc">Success Rate</div>
  </div>
</div>

<!-- FEATURES -->
<section id="features" class="features-section">
  <div class="section-label">Why GrowWorld</div>
  <h2 class="features-title reveal">Everything you need to grow — nothing you don't.</h2>
  <div class="feat-grid">
    <div class="feat-card reveal">
      <div class="feat-n">01</div>
      <div class="feat-icon-wrap">⚡</div>
      <h3>Instant Delivery</h3>
      <p>Orders start within minutes. Our automated pipeline processes and fulfills without delay.</p>
      <div class="feat-accent-line"></div>
    </div>
    <div class="feat-card reveal">
      <div class="feat-n">02</div>
      <div class="feat-icon-wrap">🛡</div>
      <h3>Safe & Compliant</h3>
      <p>No credential access, no suspicious shortcuts. Every method stays within platform guidelines.</p>
      <div class="feat-accent-line"></div>
    </div>
    <div class="feat-card reveal">
      <div class="feat-n">03</div>
      <div class="feat-icon-wrap">👥</div>
      <h3>Real Engagement</h3>
      <p>No bots, no ghost accounts. Authentic engagement that actually moves the algorithm.</p>
      <div class="feat-accent-line"></div>
    </div>
    <div class="feat-card reveal">
      <div class="feat-n">04</div>
      <div class="feat-icon-wrap">🎧</div>
      <h3>Always-On Support</h3>
      <p>Got a question at 2am? We respond fast — day, night, weekends. No long queues.</p>
      <div class="feat-accent-line"></div>
    </div>
    <div class="feat-card reveal">
      <div class="feat-n">05</div>
      <div class="feat-icon-wrap">💰</div>
      <h3>Honest Pricing</h3>
      <p>Competitive rates with bulk discounts built in. Your growth shouldn't cost a fortune.</p>
      <div class="feat-accent-line"></div>
    </div>
    <div class="feat-card reveal">
      <div class="feat-n">06</div>
      <div class="feat-icon-wrap">↩</div>
      <h3>Refund Guarantee</h3>
      <p>Something off? We fix it. A straightforward refund policy — no hoops to jump through.</p>
      <div class="feat-accent-line"></div>
    </div>
  </div>
</section>

<!-- PLATFORMS -->
<section id="platforms" class="platforms-section">
  <div class="platforms-inner">
    <div class="section-label reveal">Coverage</div>
    <div class="platforms-header">
      <h2 class="reveal">16 Platforms.<br>One Dashboard.</h2>
      <p class="reveal">Manage your growth across every major social platform from a single, unified workspace. No tab-switching, no juggling.</p>
    </div>
    <div class="plat-marquee reveal">
      <div class="plat-track" id="platTrack">
        <div class="plat-pill"><span>📷</span><span>Instagram</span></div>
        <div class="plat-pill"><span>🎵</span><span>TikTok</span></div>
        <div class="plat-pill"><span>▶️</span><span>YouTube</span></div>
        <div class="plat-pill"><span>👍</span><span>Facebook</span></div>
        <div class="plat-pill"><span>🐦</span><span>Twitter / X</span></div>
        <div class="plat-pill"><span>🎧</span><span>Spotify</span></div>
        <div class="plat-pill"><span>✈️</span><span>Telegram</span></div>
        <div class="plat-pill"><span>☁️</span><span>SoundCloud</span></div>
        <div class="plat-pill"><span>💼</span><span>LinkedIn</span></div>
        <div class="plat-pill"><span>📌</span><span>Pinterest</span></div>
        <div class="plat-pill"><span>👻</span><span>Snapchat</span></div>
        <div class="plat-pill"><span>🎮</span><span>Twitch</span></div>
        <div class="plat-pill"><span>💬</span><span>Discord</span></div>
        <div class="plat-pill"><span>🤝</span><span>Reddit</span></div>
        <div class="plat-pill"><span>📱</span><span>WhatsApp</span></div>
        <div class="plat-pill"><span>🎙</span><span>Clubhouse</span></div>
        <div class="plat-pill"><span>📷</span><span>Instagram</span></div>
        <div class="plat-pill"><span>🎵</span><span>TikTok</span></div>
        <div class="plat-pill"><span>▶️</span><span>YouTube</span></div>
        <div class="plat-pill"><span>👍</span><span>Facebook</span></div>
        <div class="plat-pill"><span>🐦</span><span>Twitter / X</span></div>
        <div class="plat-pill"><span>🎧</span><span>Spotify</span></div>
        <div class="plat-pill"><span>✈️</span><span>Telegram</span></div>
        <div class="plat-pill"><span>☁️</span><span>SoundCloud</span></div>
        <div class="plat-pill"><span>💼</span><span>LinkedIn</span></div>
        <div class="plat-pill"><span>📌</span><span>Pinterest</span></div>
        <div class="plat-pill"><span>👻</span><span>Snapchat</span></div>
        <div class="plat-pill"><span>🎮</span><span>Twitch</span></div>
        <div class="plat-pill"><span>💬</span><span>Discord</span></div>
        <div class="plat-pill"><span>🤝</span><span>Reddit</span></div>
        <div class="plat-pill"><span>📱</span><span>WhatsApp</span></div>
        <div class="plat-pill"><span>🎙</span><span>Clubhouse</span></div>
      </div>
    </div>
  </div>
</section>

<!-- DEV / API -->
<section id="dev" class="dev-section">
  <div class="dev-bg"></div>
  <div class="dev-inner">
    <div class="section-label reveal">For Resellers & Developers</div>
    <h2 class="features-title reveal">Build on<br><span style="color:var(--lime)">GrowWorld.</span></h2>
    <div class="dev-grid">
      <!-- Reseller -->
      <div class="dev-card reveal">
        <div class="dev-card-eyebrow">01 — Reseller Panel</div>
        <h3>Your Own SMM Panel</h3>
        <p>Sell our services under your own brand. Set your prices, manage your customers, keep 100% of your margin. No setup fees.</p>
        <ul class="check-list">
          <li>Custom pricing on all services</li>
          <li>Manage customers & transactions</li>
          <li>Instant order fulfillment</li>
          <li>500+ services across all platforms</li>
        </ul>
        <a href="/register" class="btn btn-fill">Start Reselling →</a>
      </div>
      <!-- API -->
      <div class="dev-card reveal">
        <div class="dev-card-eyebrow">02 — Developer API</div>
        <h3>Integrate via REST API</h3>
        <p>Connect GrowWorld directly to your app, bot, or panel. Simple POST requests, instant responses. Up in minutes.</p>
        <div class="code-block">
<span class="c-comment">// Get all services</span>
<span class="c-method">POST</span> <span class="c-url">/api/v2</span>

<span class="c-key">action</span> = <span class="c-val">"services"</span>
<span class="c-key">key</span>    = <span class="c-val">"gw_xxxxxxxxxxxx"</span></div>
        <div class="dev-btns">
          <a href="/api/docs" class="btn btn-dim">📖 API Docs</a>
          <a href="/register" class="btn btn-fill">Get API Key →</a>
          <a href="/api/test" class="btn btn-dim">🧪 Test API</a>
        </div>
      </div>
    </div>

    <!-- API stats bar -->
    <div class="reveal" style="background:var(--surface);border:1px solid var(--border);border-top:none;border-radius:0 0 4px 4px;padding:1.2rem 2rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
      <div style="display:flex;gap:3rem;flex-wrap:wrap">
        <div>
          <div style="font-family:'Fraunces',serif;font-size:1.6rem;font-weight:700;color:var(--white)">500<span style="color:var(--lime)">+</span></div>
          <div style="font-family:'JetBrains Mono',monospace;font-size:.58rem;letter-spacing:1.5px;color:var(--muted);text-transform:uppercase;margin-top:2px">Services</div>
        </div>
        <div>
          <div style="font-family:'Fraunces',serif;font-size:1.6rem;font-weight:700;color:var(--white)">99.9<span style="color:var(--lime)">%</span></div>
          <div style="font-family:'JetBrains Mono',monospace;font-size:.58rem;letter-spacing:1.5px;color:var(--muted);text-transform:uppercase;margin-top:2px">Uptime</div>
        </div>
        <div>
          <div style="font-family:'Fraunces',serif;font-size:1.6rem;font-weight:700;color:var(--white)">&lt;200<span style="color:var(--lime)">ms</span></div>
          <div style="font-family:'JetBrains Mono',monospace;font-size:.58rem;letter-spacing:1.5px;color:var(--muted);text-transform:uppercase;margin-top:2px">Avg Response</div>
        </div>
      </div>
      <div style="display:flex;align-items:center;gap:.6rem">
        <div style="width:7px;height:7px;background:#22C55E;border-radius:50%;box-shadow:0 0 8px rgba(34,197,94,.5);animation:pulsate 1.5s ease-in-out infinite"></div>
        <span style="font-family:'JetBrains Mono',monospace;font-size:.62rem;letter-spacing:1.5px;color:var(--muted);text-transform:uppercase">API Operational</span>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="cta-bg"></div>
  <h2 class="reveal">
    Go<br>
    <span class="hollow">Viral</span><br>
    Now.
  </h2>
  <p class="reveal">Join 50,000+ creators and brands growing their presence with GrowWorld.</p>
  <a href="/register" class="btn btn-fill btn-hero reveal">Create Free Account →</a>
  <div class="cta-note reveal">No credit card required · Instant access</div>
</section>

<!-- FOOTER -->
<footer id="contact">
  <div class="footer-grid">
    <div class="footer-brand">
      <a href="#" class="footer-brand-name">Grow<em>World</em></a>
      <p>Your trusted partner for social media growth worldwide. Safe, fast, and built for real results.</p>
      <div class="socials">
        <a href="https://whatsapp.com/channel/0029Vb7I1e3JuyAL31rIia0r" target="_blank" class="soc-link">W</a>
        <a href="https://www.tiktok.com/@Virextra3928" target="_blank" class="soc-link">T</a>
        <a href="#" class="soc-link">𝕏</a>
        <a href="#" class="soc-link">IG</a>
      </div>
    </div>
    <div class="footer-col">
      <h5>Navigate</h5>
      <ul>
        <li><a href="/login">Log In</a></li>
        <li><a href="/register">Sign Up</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#platforms">Platforms</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h5>Legal</h5>
      <ul>
        <li><a href="/faq">FAQ</a></li>
        <li><a href="/terms-of-use">Terms of Use</a></li>
        <li><a href="/refund-policy">Refund Policy</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h5>Contact</h5>
      <ul>
        <li><a href="mailto:info@growworld.xyz">info@growworld.xyz</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2025 GrowWorld. All rights reserved.</p>
    <p>Operated by Phastverse Enterprise.</p>
  </div>
</footer>

<script>
// CURSOR
const cur=document.getElementById('cur'),ring=document.getElementById('curRing');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{
  mx=e.clientX;my=e.clientY;
  cur.style.left=mx-4+'px';cur.style.top=my-4+'px';
});
(function animate(){
  rx+=(mx-rx)*.12;ry+=(my-ry)*.12;
  ring.style.left=rx-16+'px';ring.style.top=ry-16+'px';
  requestAnimationFrame(animate);
})();
document.querySelectorAll('a,button').forEach(el=>{
  el.addEventListener('mouseenter',()=>ring.classList.add('hover'));
  el.addEventListener('mouseleave',()=>ring.classList.remove('hover'));
});

// NAV SCROLL
window.addEventListener('scroll',()=>document.getElementById('nav').classList.toggle('scrolled',scrollY>60));

// REVEAL
const io=new IntersectionObserver(entries=>entries.forEach((e,i)=>{
  if(e.isIntersecting){setTimeout(()=>e.target.classList.add('vis'),i*80);io.unobserve(e.target)}
}),{threshold:.1});
document.querySelectorAll('.reveal').forEach(el=>io.observe(el));

// CHART BARS
const heights=[30,45,38,52,40,62,55,70,58,85,68,90,75,95,80];
const chartBars=document.getElementById('chartBars');
heights.forEach((h,i)=>{
  const b=document.createElement('div');
  b.className='bar'+(i>=12?' active':'');
  b.style.height=h+'%';
  chartBars.appendChild(b);
});

// LIVE ORDERS
const orders=[
  {icon:'📷',bg:'#E1306C',name:'Tolani A. — Instagram',detail:'+1,000 followers',status:'st-done',label:'DONE'},
  {icon:'🎵',bg:'#111',name:'Marcus C. — TikTok',detail:'+5K likes',status:'st-live',label:'LIVE'},
  {icon:'▶️',bg:'#FF0000',name:'Kwame B. — YouTube',detail:'+500 subscribers',status:'st-done',label:'DONE'},
  {icon:'🐦',bg:'#1DA1F2',name:'Ryan M. — Twitter/X',detail:'+800 followers',status:'st-queue',label:'QUEUE'},
  {icon:'📷',bg:'#E1306C',name:'Priya K. — Instagram',detail:'+2K post likes',status:'st-done',label:'DONE'},
  {icon:'✈️',bg:'#0088cc',name:'Fatima R. — Telegram',detail:'+300 members',status:'st-live',label:'LIVE'},
  {icon:'🎧',bg:'#1DB954',name:'Luca F. — Spotify',detail:'+10K streams',status:'st-done',label:'DONE'},
  {icon:'👍',bg:'#1877F2',name:'David O. — Facebook',detail:'+700 page likes',status:'st-queue',label:'QUEUE'},
];
let orderIdx=0;
const ordersContainer=document.getElementById('ordersContainer');
function addOrder(){
  const o=orders[orderIdx%orders.length];orderIdx++;
  const el=document.createElement('div');
  el.className='order-item';
  el.innerHTML=`<div class="order-icon" style="background:${o.bg}22;border:1px solid ${o.bg}33">${o.icon}</div>
<div class="order-info"><div class="order-name">${o.name}</div><div class="order-detail">${o.detail}</div></div>
<div class="order-status ${o.status}">${o.label}</div>`;
  ordersContainer.insertBefore(el,ordersContainer.firstChild);
  while(ordersContainer.children.length>4)ordersContainer.removeChild(ordersContainer.lastChild);
}
addOrder();addOrder();addOrder();addOrder();
setInterval(addOrder,2800);

// SMOOTH SCROLL
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',e=>{
    const t=document.querySelector(a.getAttribute('href'));
    if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth',block:'start'})}
  });
});
</script>
</body>
</html>