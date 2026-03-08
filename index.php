<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AdeadMedia.in — Social Media Video Marketing Studio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700&family=Syne:wght@400;500;600;700;800&family=Syne+Mono&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
:root{
  --ink:#06050A;
  --deep:#0A0910;
  --panel:#0E0C16;
  --card:#12101A;
  --card2:#15131E;
  --border:rgba(255,185,0,0.12);
  --border-h:rgba(255,185,0,0.35);
  --amber:#FFB900;
  --amber2:#FFCF4D;
  --amber-glow:rgba(255,185,0,0.18);
  --amber-dim:rgba(255,185,0,0.08);
  --text:#F2EFE8;
  --muted:#7A7490;
  --muted2:#9E99B5;
  --white:#FAF9F7;
  --red:#FF4757;
}
html{scroll-behavior:smooth;font-size:16px}
body{background:var(--ink);color:var(--text);font-family:'Syne',sans-serif;overflow-x:hidden;cursor:none}

/* ─── NOISE + VIGNETTE ─── */
body::after{content:'';position:fixed;inset:0;
  background:radial-gradient(ellipse at center,transparent 50%,rgba(6,5,10,0.6) 100%);
  pointer-events:none;z-index:999}
#noise{position:fixed;inset:0;pointer-events:none;z-index:998;opacity:.025;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E")}

/* ─── CURSOR ─── */
.cur{width:8px;height:8px;background:var(--amber);border-radius:50%;position:fixed;top:0;left:0;pointer-events:none;z-index:9999;transition:transform .1s,background .2s;mix-blend-mode:screen}
.cur-o{width:36px;height:36px;border:1px solid rgba(255,185,0,.4);border-radius:50%;position:fixed;top:0;left:0;pointer-events:none;z-index:9998;transition:width .3s,height .3s,border-color .3s}
.cur-text{position:fixed;top:0;left:0;pointer-events:none;z-index:9997;font-size:.55rem;letter-spacing:.15em;text-transform:uppercase;color:var(--amber);opacity:0;transition:opacity .3s;white-space:nowrap;font-family:'Syne Mono',monospace}

/* ─── GRID BG ─── */
.grid-bg{position:fixed;inset:0;pointer-events:none;z-index:0;
  background-image:
    linear-gradient(rgba(255,185,0,.025) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,185,0,.025) 1px,transparent 1px);
  background-size:80px 80px}

/* ─── NAV ─── */
nav{position:fixed;top:0;left:0;right:0;z-index:800;padding:1.6rem 5rem;
  display:flex;align-items:center;justify-content:space-between;
  transition:all .5s cubic-bezier(.16,1,.3,1)}
nav::before{content:'';position:absolute;inset:0;
  background:linear-gradient(to bottom,rgba(6,5,10,.95) 60%,transparent);
  opacity:0;transition:opacity .4s;pointer-events:none}
nav.stuck::before{opacity:1}
nav.stuck{padding:1rem 5rem;border-bottom:1px solid var(--border)}
.nav-logo{font-family:'Cormorant Garamond',serif;font-size:1.6rem;font-weight:300;
  letter-spacing:.25em;color:var(--white);text-decoration:none;position:relative;z-index:1}
.nav-logo b{font-weight:700;color:var(--amber)}
.nav-center{display:flex;gap:3rem;position:relative;z-index:1}
.nav-center a{font-size:.7rem;letter-spacing:.18em;text-transform:uppercase;
  color:var(--muted);text-decoration:none;font-weight:600;transition:color .3s;position:relative}
.nav-center a::after{content:'';position:absolute;bottom:-4px;left:0;right:0;height:1px;
  background:var(--amber);transform:scaleX(0);transition:transform .3s;transform-origin:left}
.nav-center a:hover{color:var(--amber)}
.nav-center a:hover::after{transform:scaleX(1)}
.nav-right{display:flex;align-items:center;gap:1.5rem;position:relative;z-index:1}
.nav-contact{font-size:.68rem;letter-spacing:.18em;text-transform:uppercase;
  color:var(--muted);text-decoration:none;font-weight:600;transition:color .3s}
.nav-contact:hover{color:var(--text)}
.nav-btn{background:var(--amber);color:var(--ink);padding:.6rem 1.5rem;
  font-size:.68rem;letter-spacing:.18em;text-transform:uppercase;font-weight:800;
  text-decoration:none;transition:all .3s;border:none;cursor:pointer;font-family:'Syne',sans-serif}
.nav-btn:hover{background:var(--amber2);transform:translateY(-1px);box-shadow:0 8px 30px rgba(255,185,0,.3)}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:.5rem;position:relative;z-index:1}
.hamburger span{width:24px;height:1.5px;background:var(--text);transition:all .3s;display:block}

/* ─── HERO ─── */
.hero{min-height:100vh;display:grid;grid-template-columns:1fr 1fr;
  position:relative;overflow:hidden;align-items:center}
.hero-left{padding:0 5rem 0 5rem;display:flex;flex-direction:column;justify-content:center;
  position:relative;z-index:2}
.hero-right{position:relative;z-index:2;display:flex;align-items:center;justify-content:center;
  padding:8rem 4rem 4rem 0}

/* Ambient glows */
.glow-1{position:absolute;width:600px;height:600px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,185,0,.08) 0%,transparent 70%);
  top:-100px;right:-100px;pointer-events:none;z-index:1;
  animation:glowPulse 6s ease-in-out infinite}
.glow-2{position:absolute;width:400px;height:400px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,100,50,.04) 0%,transparent 70%);
  bottom:0;left:20%;pointer-events:none;z-index:1}
@keyframes glowPulse{0%,100%{transform:scale(1);opacity:1}50%{transform:scale(1.15);opacity:.7}}

.hero-tag{display:inline-flex;align-items:center;gap:.75rem;margin-bottom:2.5rem;
  font-size:.6rem;letter-spacing:.25em;text-transform:uppercase;color:var(--amber);
  font-weight:600;animation:slideIn .8s ease both}
.hero-tag-dot{width:5px;height:5px;border-radius:50%;background:var(--amber);animation:blink 2s infinite}
.hero-tag-line{width:40px;height:1px;background:var(--amber);opacity:.5}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

.hero-h1{font-family:'Cormorant Garamond',serif;font-weight:300;line-height:1;
  margin-bottom:2.5rem;animation:slideIn .8s .15s ease both}
.hero-h1 .line1{font-size:clamp(3rem,5.5vw,5.5rem);display:block;color:var(--muted2)}
.hero-h1 .line2{font-size:clamp(4rem,7vw,7.5rem);display:block;font-weight:700;color:var(--white);
  font-style:italic;line-height:.9}
.hero-h1 .line3{font-size:clamp(3rem,5.5vw,5.5rem);display:block;
  -webkit-text-stroke:1px rgba(255,185,0,.4);color:transparent;letter-spacing:.05em}

.hero-desc{font-size:.9rem;color:var(--muted);line-height:1.9;max-width:420px;
  font-weight:400;margin-bottom:3rem;animation:slideIn .8s .3s ease both}

.hero-ctas{display:flex;align-items:center;gap:2rem;animation:slideIn .8s .45s ease both}
.cta-main{background:var(--amber);color:var(--ink);padding:1.1rem 2.8rem;
  font-size:.72rem;letter-spacing:.2em;text-transform:uppercase;font-weight:800;
  text-decoration:none;display:inline-flex;align-items:center;gap:1rem;transition:all .3s;
  font-family:'Syne',sans-serif;position:relative;overflow:hidden}
.cta-main::before{content:'';position:absolute;inset:0;background:rgba(255,255,255,.15);
  transform:translateX(-100%);transition:transform .4s}
.cta-main:hover::before{transform:translateX(0)}
.cta-main:hover{transform:translateY(-3px);box-shadow:0 20px 50px rgba(255,185,0,.35)}
.cta-arrow{width:34px;height:34px;background:rgba(0,0,0,.15);border-radius:50%;
  display:flex;align-items:center;justify-content:center;font-size:1rem;transition:transform .3s}
.cta-main:hover .cta-arrow{transform:translateX(4px)}
.cta-sec{font-size:.7rem;letter-spacing:.15em;text-transform:uppercase;color:var(--muted);
  text-decoration:none;font-weight:600;display:flex;align-items:center;gap:.75rem;transition:color .3s}
.cta-sec:hover{color:var(--amber)}
.cta-sec-icon{width:44px;height:44px;border:1px solid var(--border-h);border-radius:50%;
  display:flex;align-items:center;justify-content:center;font-size:.9rem;transition:all .3s}
.cta-sec:hover .cta-sec-icon{background:var(--amber-dim);border-color:var(--amber)}

.hero-numbers{display:flex;gap:3rem;margin-top:4rem;padding-top:3rem;
  border-top:1px solid var(--border);animation:slideIn .8s .6s ease both}
.hn-item{}
.hn-val{font-family:'Cormorant Garamond',serif;font-size:2.8rem;font-weight:700;
  color:var(--amber);line-height:1}
.hn-label{font-size:.6rem;letter-spacing:.2em;text-transform:uppercase;color:var(--muted);margin-top:.3rem}

/* ─── PHONE MOCKUP CLUSTER ─── */
.phones-cluster{position:relative;width:360px;height:560px}
.phone{position:absolute;background:var(--card);border-radius:36px;
  border:2px solid rgba(255,255,255,.08);overflow:hidden;
  box-shadow:0 40px 80px rgba(0,0,0,.6),0 0 0 1px rgba(255,255,255,.04),inset 0 0 0 1px rgba(255,255,255,.05);
  transition:transform .5s ease}
.phone-main{width:180px;height:380px;left:90px;top:50px;z-index:3;
  animation:phoneFloat 5s ease-in-out infinite}
.phone-l{width:150px;height:320px;left:-30px;top:80px;z-index:2;
  animation:phoneFloat2 6s ease-in-out infinite;filter:brightness(.7)}
.phone-r{width:150px;height:320px;right:-30px;top:100px;z-index:2;
  animation:phoneFloat3 7s ease-in-out infinite;filter:brightness(.7)}
@keyframes phoneFloat{0%,100%{transform:translateY(0) rotate(-1deg)}50%{transform:translateY(-16px) rotate(1deg)}}
@keyframes phoneFloat2{0%,100%{transform:translateY(0) rotate(-4deg)}50%{transform:translateY(-10px) rotate(-6deg)}}
@keyframes phoneFloat3{0%,100%{transform:translateY(-5px) rotate(4deg)}50%{transform:translateY(8px) rotate(6deg)}}

.phone-screen{width:100%;height:100%;display:flex;flex-direction:column;position:relative;overflow:hidden}
.ps-video{flex:1;position:relative;overflow:hidden}
.ps-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.85) 0%,transparent 45%)}
.ps-content{position:absolute;bottom:0;left:0;right:0;padding:1rem .8rem}
.ps-cat{font-size:.45rem;letter-spacing:.2em;text-transform:uppercase;color:var(--amber);margin-bottom:.2rem}
.ps-title{font-size:.7rem;font-weight:700;line-height:1.2;margin-bottom:.4rem}
.ps-bar{position:absolute;bottom:0;left:0;right:0;height:2px;background:rgba(255,255,255,.1)}
.ps-progress{height:100%;background:var(--amber);width:35%;animation:progress 3s linear infinite}
@keyframes progress{0%{width:0}100%{width:100%}}
.ps-ui{padding:.5rem .6rem;display:flex;align-items:center;justify-content:space-between;
  background:rgba(0,0,0,.4);border-top:1px solid rgba(255,255,255,.05)}
.ps-ui-dot{width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,.3)}
.ps-ui-dots{display:flex;gap:3px}
.ps-play{width:22px;height:22px;border-radius:50%;background:var(--amber);
  display:flex;align-items:center;justify-content:center;font-size:.5rem}
.ps-like{font-size:.65rem;color:var(--red)}

/* Phone screen colors */
.sc-salon{background:linear-gradient(160deg,#1a0b1a 0%,#2d0f2d 40%,#1a0b1a 100%)}
.sc-food{background:linear-gradient(160deg,#1a0a00 0%,#2d1500 40%,#1a0800 100%)}
.sc-real{background:linear-gradient(160deg,#001520 0%,#001f30 40%,#00101a 100%)}
.sc-jewel{background:linear-gradient(160deg,#0d0d00 0%,#1a1a00 40%,#0d0d00 100%)}
.sc-fit{background:linear-gradient(160deg,#020d00 0%,#0a2000 40%,#020d00 100%)}

.phone-badge{position:absolute;top:-15px;right:-10px;z-index:5;
  background:var(--amber);color:var(--ink);
  padding:.4rem .7rem;font-size:.55rem;letter-spacing:.1em;text-transform:uppercase;
  font-weight:800;white-space:nowrap;box-shadow:0 4px 20px rgba(255,185,0,.4)}
.phone-notify{position:absolute;bottom:-25px;left:50%;transform:translateX(-50%);
  background:var(--card2);border:1px solid var(--border);white-space:nowrap;
  padding:.5rem 1rem;font-size:.6rem;color:var(--muted);z-index:5}
.phone-notify span{color:var(--amber);font-weight:700}

/* ─── TICKER ─── */
.ticker{overflow:hidden;background:var(--amber);padding:.8rem 0;position:relative;z-index:10}
.ticker-inner{display:flex;gap:0;width:max-content;animation:ticker 30s linear infinite}
.tick-item{display:flex;align-items:center;gap:2.5rem;padding:0 2.5rem;
  font-family:'Syne Mono',monospace;font-size:.75rem;letter-spacing:.1em;
  text-transform:uppercase;color:var(--ink);white-space:nowrap;font-weight:400}
.tick-dot{width:4px;height:4px;border-radius:50%;background:rgba(0,0,0,.25)}
@keyframes ticker{to{transform:translateX(-50%)}}

/* ─── SECTION BASE ─── */
.s{position:relative;z-index:5}
.s-label{display:flex;align-items:center;gap:1rem;margin-bottom:1rem}
.s-label-text{font-size:.6rem;letter-spacing:.28em;text-transform:uppercase;color:var(--amber);font-weight:700}
.s-label-line{height:1px;width:32px;background:var(--amber);opacity:.6}
.s-h2{font-family:'Cormorant Garamond',serif;font-size:clamp(2.2rem,4vw,3.8rem);
  font-weight:700;line-height:1.05;font-style:italic}
.s-h2 em{color:var(--amber);font-style:normal}
.s-h2 .outline{-webkit-text-stroke:1px rgba(255,185,0,.3);color:transparent;font-style:normal}

/* ─── ABOUT ─── */
.about{padding:9rem 5rem;display:grid;grid-template-columns:55% 45%;gap:4rem;align-items:center}
.about-left{position:relative}
.about-main-visual{background:var(--panel);border:1px solid var(--border);
  position:relative;overflow:hidden;aspect-ratio:4/3}
.avid-bg{position:absolute;inset:0;
  background:linear-gradient(135deg,#0E0C16 0%,#1a1530 50%,#0E0C16 100%)}
.avid-grid{position:absolute;inset:0;
  background-image:linear-gradient(rgba(255,185,0,.04) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,185,0,.04) 1px,transparent 1px);
  background-size:40px 40px}
.avid-center{position:absolute;inset:0;display:flex;flex-direction:column;
  align-items:center;justify-content:center;gap:1.5rem}
.avid-reel-icon{width:80px;height:80px;border-radius:50%;border:1px solid rgba(255,185,0,.3);
  display:flex;align-items:center;justify-content:center;font-size:1.8rem;
  position:relative;cursor:pointer;transition:all .4s}
.avid-reel-icon::before{content:'';position:absolute;inset:-10px;border-radius:50%;
  border:1px solid rgba(255,185,0,.12);animation:ripple 2.5s ease infinite}
.avid-reel-icon::after{content:'';position:absolute;inset:-20px;border-radius:50%;
  border:1px solid rgba(255,185,0,.06);animation:ripple 2.5s .5s ease infinite}
@keyframes ripple{0%{transform:scale(1);opacity:1}100%{transform:scale(1.5);opacity:0}}
.avid-reel-icon:hover{background:var(--amber-dim);border-color:var(--amber);transform:scale(1.05)}
.avid-label{font-size:.65rem;letter-spacing:.2em;text-transform:uppercase;color:var(--amber)}
.avid-bottom{position:absolute;bottom:0;left:0;right:0;background:rgba(10,9,16,.85);
  padding:1.2rem 1.5rem;display:flex;align-items:center;gap:1rem;
  border-top:1px solid var(--border);backdrop-filter:blur(4px)}
.avid-tag{background:var(--amber);color:var(--ink);font-size:.55rem;letter-spacing:.15em;
  text-transform:uppercase;padding:.25rem .6rem;font-weight:800}
.avid-info{flex:1}
.avid-title{font-size:.82rem;font-weight:700;color:var(--text)}
.avid-dur{font-size:.65rem;color:var(--muted);font-family:'Syne Mono',monospace}
.avid-prog{height:2px;background:rgba(255,255,255,.1);margin-top:.5rem;position:relative}
.avid-prog::after{content:'';position:absolute;inset:0;width:42%;background:var(--amber);
  animation:vidProg 4s linear infinite}
@keyframes vidProg{0%{width:0}100%{width:100%}}

/* Floating cards on about visual */
.about-float-1{position:absolute;top:-30px;right:-30px;
  background:var(--card2);border:1px solid var(--border);
  padding:1rem 1.3rem;text-align:center;z-index:5;
  animation:floatUp 4s ease-in-out infinite}
.about-float-2{position:absolute;bottom:-30px;left:-30px;
  background:var(--amber);padding:1rem 1.3rem;text-align:center;z-index:5;
  animation:floatUp 5s .5s ease-in-out infinite}
@keyframes floatUp{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.af-num{font-family:'Cormorant Garamond',serif;font-size:2.4rem;font-weight:700;line-height:1}
.af-label{font-size:.55rem;letter-spacing:.18em;text-transform:uppercase;font-weight:700;margin-top:.2rem}
.about-float-1 .af-num{color:var(--amber)}
.about-float-1 .af-label{color:var(--muted)}
.about-float-2 .af-num{color:var(--ink)}
.about-float-2 .af-label{color:rgba(0,0,0,.6)}

.about-right{}
.about-right p{color:var(--muted);line-height:1.9;font-size:.92rem;font-weight:400;margin-bottom:1.2rem}
.about-checklist{list-style:none;display:flex;flex-direction:column;gap:.9rem;margin:2rem 0}
.about-checklist li{display:flex;align-items:flex-start;gap:1rem;font-size:.85rem;
  color:var(--text);line-height:1.5}
.ck-icon{width:22px;height:22px;background:var(--amber-dim);border:1px solid rgba(255,185,0,.3);
  flex:0 0 22px;display:flex;align-items:center;justify-content:center;font-size:.6rem;
  color:var(--amber);margin-top:1px}
.about-tags{display:flex;flex-wrap:wrap;gap:.6rem;margin-top:1.5rem}
.about-tag{font-size:.62rem;letter-spacing:.12em;text-transform:uppercase;
  border:1px solid var(--border);color:var(--muted);padding:.4rem .9rem;
  transition:all .3s;font-weight:600}
.about-tag:hover{border-color:var(--amber);color:var(--amber);background:var(--amber-dim)}

/* ─── CATEGORIES ─── */
.categories{padding:9rem 5rem;background:var(--deep)}
.cat-header{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:5rem}
.cat-header-right p{font-size:.88rem;color:var(--muted);max-width:280px;line-height:1.8;text-align:right}
.cat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:var(--border)}
.cat-card{background:var(--panel);padding:2.5rem 2rem;position:relative;overflow:hidden;
  cursor:pointer;transition:all .4s cubic-bezier(.16,1,.3,1)}
.cat-card::before{content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,var(--amber-dim) 0%,transparent 60%);
  opacity:0;transition:opacity .4s}
.cat-card:hover{background:var(--card2);transform:translateY(-4px)}
.cat-card:hover::before{opacity:1}
.cat-card-bg-num{position:absolute;bottom:-10px;right:-5px;
  font-family:'Cormorant Garamond',serif;font-size:7rem;font-weight:700;
  color:rgba(255,185,0,.04);line-height:1;transition:color .4s;pointer-events:none}
.cat-card:hover .cat-card-bg-num{color:rgba(255,185,0,.08)}
.cat-icon-wrap{width:52px;height:52px;background:var(--amber-dim);border:1px solid var(--border);
  display:flex;align-items:center;justify-content:center;font-size:1.5rem;
  margin-bottom:1.5rem;transition:all .4s}
.cat-card:hover .cat-icon-wrap{background:var(--amber-glow);border-color:rgba(255,185,0,.4);transform:rotate(-8deg) scale(1.05)}
.cat-name{font-family:'Cormorant Garamond',serif;font-size:1.25rem;font-weight:700;
  margin-bottom:.6rem;transition:color .3s;line-height:1.2}
.cat-card:hover .cat-name{color:var(--amber)}
.cat-desc{font-size:.76rem;color:var(--muted);line-height:1.7;font-weight:400}
.cat-link{position:absolute;bottom:1.5rem;right:1.5rem;width:32px;height:32px;
  border:1px solid var(--border);display:flex;align-items:center;justify-content:center;
  color:var(--muted);font-size:.8rem;opacity:0;transition:all .3s}
.cat-card:hover .cat-link{opacity:1;border-color:var(--amber);color:var(--amber);transform:rotate(-45deg)}
.cat-card-bottom{position:absolute;bottom:0;left:0;right:0;height:2px;
  background:var(--amber);transform:scaleX(0);transform-origin:left;transition:transform .5s}
.cat-card:hover .cat-card-bottom{transform:scaleX(1)}

/* ─── WORK ─── */
.work{padding:9rem 5rem}
.work-header{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:3rem}
.work-filters{display:flex;gap:.6rem;flex-wrap:wrap;margin-bottom:3rem}
.wf-btn{font-size:.62rem;letter-spacing:.15em;text-transform:uppercase;font-weight:700;
  padding:.55rem 1.3rem;background:transparent;border:1px solid var(--border);
  color:var(--muted);cursor:pointer;transition:all .3s;font-family:'Syne',sans-serif}
.wf-btn.on,.wf-btn:hover{background:var(--amber);color:var(--ink);border-color:var(--amber)}

.work-masonry{columns:3;gap:1.5rem}
.work-item{break-inside:avoid;margin-bottom:1.5rem;position:relative;
  overflow:hidden;cursor:pointer;background:var(--card);
  transition:transform .4s cubic-bezier(.16,1,.3,1)}
.work-item:hover{transform:scale(1.02)}
.wi-thumb{position:relative;overflow:hidden}
.wi-bg{width:100%;display:block;position:relative}
.wi-bg-fill{width:100%;position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center}
.wi-bg-fill.r916{aspect-ratio:9/16}
.wi-bg-fill.r169{aspect-ratio:16/9}
.wi-bg-fill.r11{aspect-ratio:1/1}
.wi-inner{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.75rem}
.wi-emoji{font-size:2.8rem;transition:transform .4s}
.work-item:hover .wi-emoji{transform:scale(1.15) rotate(-5deg)}
.wi-brand{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;
  letter-spacing:.15em;color:rgba(255,185,0,.5);text-transform:uppercase}
.wi-type-pill{font-size:.5rem;letter-spacing:.15em;text-transform:uppercase;
  background:rgba(255,185,0,.1);border:1px solid rgba(255,185,0,.2);
  color:var(--amber);padding:.25rem .6rem}
.wi-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(6,5,10,.95) 0%,rgba(6,5,10,.3) 40%,transparent 65%);
  opacity:0;transition:opacity .4s;display:flex;flex-direction:column;justify-content:flex-end;padding:1.5rem}
.work-item:hover .wi-overlay{opacity:1}
.wi-o-cat{font-size:.55rem;letter-spacing:.2em;text-transform:uppercase;color:var(--amber);margin-bottom:.3rem}
.wi-o-title{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;margin-bottom:.2rem}
.wi-o-sub{font-size:.68rem;color:var(--muted)}
.wi-meta{padding:.9rem 1rem;display:flex;justify-content:space-between;align-items:center;
  border-top:1px solid rgba(255,185,0,.07)}
.wi-m-cat{font-size:.6rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);font-weight:600}
.wi-m-pill{font-size:.55rem;letter-spacing:.12em;text-transform:uppercase;
  background:var(--amber-dim);color:var(--amber);padding:.25rem .6rem;font-weight:700}

/* Color themes for work items */
.wc-salon{background:linear-gradient(135deg,#1a0819,#2d0f2a,#1a0819)}
.wc-food{background:linear-gradient(135deg,#1a0900,#301500,#1a0900)}
.wc-real{background:linear-gradient(135deg,#00111c,#001f2e,#00111c)}
.wc-jewel{background:linear-gradient(135deg,#110f00,#1e1b00,#110f00)}
.wc-fit{background:linear-gradient(135deg,#011200,#022200,#011200)}
.wc-tech{background:linear-gradient(135deg,#000a18,#001228,#000a18)}
.wc-decor{background:linear-gradient(135deg,#120900,#201200,#120900)}

/* ─── PROCESS ─── */
.process{padding:9rem 5rem;background:var(--deep);position:relative;overflow:hidden}
.process-glow{position:absolute;width:800px;height:800px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,185,0,.04) 0%,transparent 70%);
  top:50%;left:50%;transform:translate(-50%,-50%);pointer-events:none}
.process-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:0;margin-top:5rem;
  position:relative}
.process-steps::before{content:'';position:absolute;top:55px;left:12%;right:12%;height:1px;
  background:linear-gradient(to right,transparent,var(--border),var(--border),var(--border),transparent);
  z-index:0}
.proc-step{padding:0 2rem;text-align:center;position:relative;z-index:1}
.proc-num-wrap{width:110px;height:110px;margin:0 auto 2.5rem;position:relative}
.proc-circle{width:110px;height:110px;border-radius:50%;border:1px solid var(--border);
  background:var(--panel);display:flex;flex-direction:column;align-items:center;
  justify-content:center;position:relative;transition:all .5s;
  cursor:default}
.proc-step:hover .proc-circle{border-color:var(--amber);background:var(--amber-dim);
  box-shadow:0 0 40px rgba(255,185,0,.15)}
.proc-icon{font-size:1.8rem;display:block;margin-bottom:.2rem}
.proc-n{font-family:'Syne Mono',monospace;font-size:.55rem;color:var(--amber);letter-spacing:.1em}
.proc-title{font-family:'Cormorant Garamond',serif;font-size:1.3rem;font-weight:700;
  margin-bottom:.8rem;transition:color .3s}
.proc-step:hover .proc-title{color:var(--amber)}
.proc-desc{font-size:.8rem;color:var(--muted);line-height:1.75}

/* ─── PHONE SHOWCASE ─── */
.showcase{padding:9rem 5rem;overflow:hidden}
.showcase-inner{display:grid;grid-template-columns:1fr 1fr;gap:6rem;align-items:center}
.showcase-phones{display:flex;gap:1.5rem;align-items:flex-end;justify-content:center;position:relative}
.sp{width:160px;height:330px;background:var(--card);border-radius:28px;
  border:1.5px solid rgba(255,255,255,.08);overflow:hidden;
  box-shadow:0 30px 60px rgba(0,0,0,.5),inset 0 0 0 1px rgba(255,255,255,.03)}
.sp-tall{width:180px;height:380px;border-radius:32px}
.sp-screen{width:100%;height:100%;position:relative;overflow:hidden;display:flex;flex-direction:column}
.sp-vid{flex:1;position:relative;display:flex;align-items:center;justify-content:center}
.sp-vid-grd{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.85) 0%,transparent 50%)}
.sp-emoji{font-size:2.5rem;position:relative;z-index:1}
.sp-bottom{position:absolute;bottom:0;left:0;right:0;padding:.8rem;z-index:2}
.sp-cat{font-size:.45rem;letter-spacing:.15em;text-transform:uppercase;color:var(--amber);margin-bottom:.2rem}
.sp-t{font-size:.65rem;font-weight:700;line-height:1.2}
.sp-bar{height:2px;background:rgba(255,255,255,.1);margin-top:.5rem}
.sp-bar-fill{height:100%;background:var(--amber)}
.sp-ui{padding:.4rem .6rem;display:flex;align-items:center;justify-content:space-between;background:rgba(0,0,0,.5);border-top:1px solid rgba(255,255,255,.05)}
.sp-heart{color:var(--red);font-size:.7rem}
.sp-views{font-size:.5rem;color:var(--muted);font-family:'Syne Mono',monospace}

/* Animate phone heights */
.sp:nth-child(1){transform:translateY(30px);animation:spFloat1 5s ease-in-out infinite}
.sp:nth-child(2){animation:spFloat2 6s ease-in-out infinite}
.sp:nth-child(3){transform:translateY(20px);animation:spFloat3 7s ease-in-out infinite}
@keyframes spFloat1{0%,100%{transform:translateY(30px)}50%{transform:translateY(15px)}}
@keyframes spFloat2{0%,100%{transform:translateY(0)}50%{transform:translateY(-15px)}}
@keyframes spFloat3{0%,100%{transform:translateY(20px)}50%{transform:translateY(5px)}}

.showcase-text .showcase-features{display:flex;flex-direction:column;gap:1.5rem;margin-top:3rem}
.sf-item{display:flex;gap:1.5rem;padding:1.5rem;background:var(--card);
  border:1px solid var(--border);transition:all .4s}
.sf-item:hover{border-color:var(--border-h);transform:translateX(6px)}
.sf-icon{width:44px;height:44px;background:var(--amber-dim);border:1px solid var(--border);
  flex:0 0 44px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;
  transition:all .3s}
.sf-item:hover .sf-icon{background:var(--amber-glow);border-color:rgba(255,185,0,.4)}
.sf-body{}
.sf-title{font-size:.88rem;font-weight:700;margin-bottom:.3rem}
.sf-desc{font-size:.78rem;color:var(--muted);line-height:1.7}

/* ─── PRICING ─── */
.pricing{padding:9rem 5rem;background:var(--deep)}
.pricing-toggle{display:flex;align-items:center;justify-content:center;gap:1.5rem;margin:3rem 0 4rem}
.toggle-label{font-size:.75rem;letter-spacing:.15em;text-transform:uppercase;color:var(--muted);font-weight:600}
.toggle-label.on{color:var(--text)}
.toggle-switch{width:52px;height:26px;background:var(--card2);border:1px solid var(--border);
  border-radius:13px;position:relative;cursor:pointer;transition:all .3s}
.toggle-switch.active{background:var(--amber-dim);border-color:rgba(255,185,0,.4)}
.toggle-knob{width:18px;height:18px;background:var(--muted);border-radius:50%;
  position:absolute;top:3px;left:3px;transition:all .3s}
.toggle-switch.active .toggle-knob{transform:translateX(26px);background:var(--amber)}
.toggle-save{background:rgba(255,185,0,.15);color:var(--amber);font-size:.6rem;
  letter-spacing:.12em;text-transform:uppercase;padding:.25rem .7rem;font-weight:700}

.pricing-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem}
.price-card{background:var(--panel);border:1px solid var(--border);padding:2.8rem 2.5rem;
  position:relative;overflow:hidden;transition:all .4s}
.price-card::before{content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,var(--amber-dim) 0%,transparent 50%);
  opacity:0;transition:opacity .4s}
.price-card:hover{border-color:var(--border-h);transform:translateY(-6px)}
.price-card:hover::before{opacity:1}
.price-card.featured{border-color:var(--amber);background:var(--card2)}
.price-card.featured::before{opacity:1}
.price-popular{position:absolute;top:1.5rem;right:1.5rem;
  background:var(--amber);color:var(--ink);font-size:.55rem;
  letter-spacing:.15em;text-transform:uppercase;padding:.3rem .7rem;font-weight:800}
.price-name{font-size:.65rem;letter-spacing:.22em;text-transform:uppercase;color:var(--amber);
  font-weight:700;margin-bottom:1rem}
.price-val{font-family:'Cormorant Garamond',serif;margin-bottom:.5rem}
.price-currency{font-size:1.5rem;font-weight:700;color:var(--text);vertical-align:top;line-height:2}
.price-amount{font-size:4rem;font-weight:700;color:var(--white);line-height:1}
.price-period{font-size:.75rem;color:var(--muted)}
.price-desc{font-size:.8rem;color:var(--muted);line-height:1.7;margin-bottom:2rem;
  padding-bottom:2rem;border-bottom:1px solid var(--border)}
.price-features{list-style:none;display:flex;flex-direction:column;gap:.85rem;margin-bottom:2.5rem}
.price-features li{display:flex;align-items:center;gap:.8rem;font-size:.8rem;color:var(--text)}
.price-features li::before{content:'✓';color:var(--amber);font-weight:800;font-size:.8rem;flex:0 0 auto}
.price-features li.dim{color:var(--muted)}
.price-features li.dim::before{content:'—';color:var(--muted);font-weight:400}
.price-cta{display:block;padding:1rem;text-align:center;font-size:.72rem;
  letter-spacing:.18em;text-transform:uppercase;font-weight:800;text-decoration:none;
  transition:all .3s;font-family:'Syne',sans-serif;border:1px solid var(--border);
  color:var(--text)}
.price-cta:hover,.price-card.featured .price-cta{background:var(--amber);color:var(--ink);border-color:var(--amber)}

/* ─── TESTIMONIALS ─── */
.testi{padding:9rem 5rem}
.testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;margin-top:5rem}
.tc{background:var(--panel);border:1px solid var(--border);padding:2.5rem;
  position:relative;transition:all .4s}
.tc:hover{border-color:var(--border-h);transform:translateY(-5px)}
.tc-quote{font-family:'Cormorant Garamond',serif;font-size:4rem;color:rgba(255,185,0,.12);
  line-height:1;position:absolute;top:1rem;right:1.5rem;font-weight:700;font-style:italic}
.tc-stars{display:flex;gap:.3rem;margin-bottom:1.5rem}
.tc-stars span{color:var(--amber);font-size:.75rem}
.tc-text{font-family:'Cormorant Garamond',serif;font-size:1.08rem;font-style:italic;
  color:var(--text);line-height:1.85;margin-bottom:2rem;font-weight:400}
.tc-author{display:flex;align-items:center;gap:1rem}
.tc-avatar{width:44px;height:44px;border-radius:50%;display:flex;align-items:center;
  justify-content:center;font-size:1.2rem;border:1px solid var(--border);flex:0 0 44px}
.tc-name{font-size:.85rem;font-weight:700}
.tc-biz{font-size:.65rem;color:var(--amber);letter-spacing:.08em;margin-top:.15rem}
.tc-result{margin-top:1.5rem;padding:1rem;background:var(--amber-dim);
  border:1px solid rgba(255,185,0,.15);display:flex;align-items:center;gap:.75rem}
.tc-r-icon{font-size:1.1rem}
.tc-r-text{font-size:.72rem;color:var(--text);line-height:1.4}
.tc-r-text b{color:var(--amber)}

/* ─── CTA BANNER ─── */
.cta-banner{padding:10rem 5rem;position:relative;overflow:hidden;
  background:linear-gradient(135deg,#08070F 0%,#0D0B18 50%,#08070F 100%);text-align:center}
.cta-banner-glow{position:absolute;width:900px;height:900px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,185,0,.07) 0%,transparent 70%);
  top:50%;left:50%;transform:translate(-50%,-50%);pointer-events:none}
.cta-banner-ring{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);
  width:600px;height:600px;border-radius:50%;border:1px solid rgba(255,185,0,.06);pointer-events:none}
.cta-banner-ring::after{content:'';position:absolute;inset:-40px;border-radius:50%;
  border:1px solid rgba(255,185,0,.04)}
.cta-banner h2{font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5.5vw,5.5rem);
  font-weight:700;line-height:1;margin-bottom:1.5rem;position:relative;z-index:1}
.cta-banner h2 i{font-style:italic;color:var(--amber)}
.cta-banner p{color:var(--muted);font-size:.95rem;margin-bottom:3.5rem;position:relative;z-index:1;max-width:480px;margin-left:auto;margin-right:auto}
.cta-banner-actions{display:flex;justify-content:center;gap:1.5rem;position:relative;z-index:1;flex-wrap:wrap}
.cta-ghost{padding:1.1rem 2.5rem;font-size:.72rem;letter-spacing:.18em;text-transform:uppercase;
  font-weight:800;text-decoration:none;border:1px solid var(--border-h);color:var(--amber);
  transition:all .3s;font-family:'Syne',sans-serif}
.cta-ghost:hover{background:var(--amber-dim)}

/* ─── CONTACT ─── */
.contact{padding:9rem 5rem;display:grid;grid-template-columns:1fr 1.2fr;gap:6rem}
.contact-left{}
.contact-left p{color:var(--muted);line-height:1.9;font-size:.9rem;margin-bottom:3rem}
.contact-cards{display:flex;flex-direction:column;gap:1px;background:var(--border)}
.cc{background:var(--panel);padding:1.3rem 1.8rem;display:flex;align-items:center;
  gap:1.2rem;transition:all .3s}
.cc:hover{background:var(--card2)}
.cc-ico{font-size:1.3rem;flex:0 0 auto}
.cc-label{font-size:.58rem;letter-spacing:.18em;text-transform:uppercase;color:var(--muted);margin-bottom:.2rem}
.cc-val{font-size:.88rem;font-weight:600}
.social-row{display:flex;gap:.75rem;margin-top:2.5rem}
.soc-btn{width:42px;height:42px;border:1px solid var(--border);display:flex;align-items:center;
  justify-content:center;font-size:.9rem;text-decoration:none;color:var(--muted);
  transition:all .3s}
.soc-btn:hover{border-color:var(--amber);color:var(--amber);background:var(--amber-dim)}

.contact-right .form{display:flex;flex-direction:column;gap:1.1rem}
.f-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.fg{display:flex;flex-direction:column}
.fl{font-size:.58rem;letter-spacing:.2em;text-transform:uppercase;color:var(--muted);
  margin-bottom:.45rem;font-weight:600}
.fi,.fs,.ft{background:var(--panel);border:1px solid var(--border);color:var(--text);
  padding:.9rem 1.2rem;font-family:'Syne',sans-serif;font-size:.85rem;
  outline:none;transition:border-color .3s;-webkit-appearance:none}
.fi:focus,.fs:focus,.ft:focus{border-color:rgba(255,185,0,.5)}
.fi::placeholder,.ft::placeholder{color:var(--muted)}
.fs option{background:var(--panel)}
.ft{resize:vertical;min-height:110px}
.fsub{background:var(--amber);color:var(--ink);border:none;padding:1.1rem;
  font-size:.72rem;letter-spacing:.2em;text-transform:uppercase;font-weight:800;
  cursor:pointer;font-family:'Syne',sans-serif;display:flex;align-items:center;
  justify-content:center;gap:1rem;transition:all .3s;width:100%}
.fsub:hover{background:var(--amber2);transform:translateY(-2px);box-shadow:0 12px 35px rgba(255,185,0,.3)}

/* ─── FOOTER ─── */
footer{background:var(--deep);border-top:1px solid var(--border);padding:5rem 5rem 2.5rem}
.footer-top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:5rem;padding-bottom:3.5rem;border-bottom:1px solid var(--border)}
.footer-brand-logo{font-family:'Cormorant Garamond',serif;font-size:1.8rem;font-weight:300;
  letter-spacing:.25em;color:var(--white);margin-bottom:1.2rem}
.footer-brand-logo b{font-weight:700;color:var(--amber)}
.footer-brand p{font-size:.8rem;color:var(--muted);line-height:1.8;max-width:260px;margin-bottom:1.5rem}
.footer-brand-note{font-size:.62rem;letter-spacing:.12em;text-transform:uppercase;
  color:rgba(255,185,0,.4);padding:.4rem .8rem;border:1px solid rgba(255,185,0,.12);
  display:inline-block;font-weight:600}
.footer-col h5{font-size:.62rem;letter-spacing:.25em;text-transform:uppercase;
  color:var(--amber);font-weight:700;margin-bottom:1.5rem}
.footer-col ul{list-style:none;display:flex;flex-direction:column;gap:.8rem}
.footer-col ul a{font-size:.8rem;color:var(--muted);text-decoration:none;
  transition:color .3s;display:flex;align-items:center;gap:.5rem}
.footer-col ul a::before{content:'';width:12px;height:1px;background:rgba(255,185,0,.3);
  flex:0 0 auto;transition:width .3s,background .3s}
.footer-col ul a:hover{color:var(--text)}
.footer-col ul a:hover::before{width:18px;background:var(--amber)}
.footer-bottom{display:flex;justify-content:space-between;align-items:center;
  padding-top:2rem;flex-wrap:wrap;gap:1rem}
.footer-bottom p{font-size:.7rem;color:var(--muted)}
.footer-bottom span{font-size:.7rem;color:var(--muted)}

/* ─── SCROLL REVEALS ─── */
.r{opacity:0;transform:translateY(50px);transition:all .9s cubic-bezier(.16,1,.3,1)}
.r.on{opacity:1;transform:translateY(0)}
.rd1{transition-delay:.1s}.rd2{transition-delay:.2s}.rd3{transition-delay:.3s}.rd4{transition-delay:.4s}
.r-left{opacity:0;transform:translateX(-50px);transition:all .9s cubic-bezier(.16,1,.3,1)}
.r-left.on{opacity:1;transform:translateX(0)}
.r-right{opacity:0;transform:translateX(50px);transition:all .9s cubic-bezier(.16,1,.3,1)}
.r-right.on{opacity:1;transform:translateX(0)}

/* ─── MOBILE NAV ─── */
.mob-nav{position:fixed;inset:0;background:var(--ink);z-index:850;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  gap:2rem;opacity:0;pointer-events:none;transition:opacity .4s}
.mob-nav.open{opacity:1;pointer-events:all}
.mob-nav a{font-family:'Cormorant Garamond',serif;font-size:2.5rem;font-style:italic;
  color:var(--text);text-decoration:none;transition:color .3s}
.mob-nav a:hover{color:var(--amber)}

/* ─── DIVIDERS ─── */
.divider{height:1px;background:linear-gradient(to right,transparent,rgba(255,185,0,.2),transparent);margin:0}

/* ─── RESPONSIVE ─── */
@media(max-width:1200px){
  nav{padding:1.4rem 3rem}
  nav.stuck{padding:.9rem 3rem}
  .hero{padding:0}
  .hero-left{padding:8rem 3rem 4rem}
  .hero-right{padding:6rem 3rem 4rem 0}
  .about,.categories,.work,.process,.showcase,.pricing,.testi,.cta-banner,.contact{padding:7rem 3rem}
  footer{padding:4rem 3rem 2rem}
  .cat-grid{grid-template-columns:repeat(3,1fr)}
  .footer-top{grid-template-columns:1fr 1fr;gap:3rem}
}
@media(max-width:900px){
  .nav-center,.nav-right .nav-contact{display:none}
  .hamburger{display:flex}
  nav{padding:1.2rem 2rem}
  nav.stuck{padding:.8rem 2rem}
  .hero{grid-template-columns:1fr;min-height:auto}
  .hero-left{padding:8rem 2rem 3rem}
  .hero-right{display:none}
  .about{grid-template-columns:1fr;gap:3rem;padding:5rem 2rem}
  .cat-header{flex-direction:column;gap:1.5rem;align-items:flex-start}
  .cat-header-right p{text-align:left}
  .cat-grid{grid-template-columns:repeat(2,1fr)}
  .categories{padding:5rem 2rem}
  .work,.process,.showcase,.pricing,.testi,.cta-banner{padding:5rem 2rem}
  .showcase-inner{grid-template-columns:1fr}
  .work-masonry{columns:2}
  .process-steps{grid-template-columns:repeat(2,1fr);gap:3rem}
  .process-steps::before{display:none}
  .pricing-grid{grid-template-columns:1fr;max-width:400px;margin:0 auto}
  .testi-grid{grid-template-columns:1fr}
  .contact{grid-template-columns:1fr;padding:5rem 2rem;gap:3rem}
  .footer-top{grid-template-columns:1fr 1fr;gap:2rem;padding:3rem 0}
  footer{padding:3rem 2rem 2rem}
}
@media(max-width:600px){
  .cat-grid{grid-template-columns:1fr 1fr}
  .work-masonry{columns:1}
  .f-row{grid-template-columns:1fr}
  .phones-cluster{width:280px;height:450px}
  .phone-main{width:140px;height:300px;left:70px}
  .phone-l{width:120px;height:260px;left:-20px}
  .phone-r{width:120px;height:260px;right:-20px}
  .footer-top{grid-template-columns:1fr}
  .hero-numbers{flex-wrap:wrap;gap:2rem}
}
@keyframes slideIn{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
</style>
</head>
<body>
<!-- ═══ HEADER ═══ -->
<?php include 'header.php'; ?>

<!-- ═══ HERO ═══ -->
<section class="hero s">
  <div class="glow-1"></div>
  <div class="glow-2"></div>

  <div class="hero-left">
    <div class="hero-tag">
      <span class="hero-tag-dot"></span>
      <span class="hero-tag-line"></span>
      India's #1 Short-Form Video Studio
    </div>
    <h1 class="hero-h1">
      <span class="line1">We Make</span>
      <span class="line2">Viral Reels</span>
      <span class="line3">That Sell.</span>
    </h1>
    <p class="hero-desc">From restaurants to jewellery, real estate to fitness — we craft Instagram Reels and YouTube Shorts that stop the scroll, grow your following, and bring real business results.</p>
    <div class="hero-ctas">
      <a href="#work" class="cta-main">
        See Our Work
        <span class="cta-arrow">→</span>
      </a>
      <a href="#contact" class="cta-sec">
        <span class="cta-sec-icon">▶</span>
        Free Consultation
      </a>
    </div>
    <div class="hero-numbers">
      <div class="hn-item">
        <div class="hn-val" data-target="600">0+</div>
        <div class="hn-label">Reels Created</div>
      </div>
      <div class="hn-item">
        <div class="hn-val" data-target="180">0+</div>
        <div class="hn-label">Happy Clients</div>
      </div>
      <div class="hn-item">
        <div class="hn-val" data-target="22">0+</div>
        <div class="hn-label">Industries</div>
      </div>
      <div class="hn-item">
        <div class="hn-val" data-target="5">0</div>
        <div class="hn-label">Day Delivery</div>
      </div>
    </div>
  </div>

  <div class="hero-right">
    <div class="phones-cluster">
      <!-- Left phone -->
      <div class="phone phone-l">
        <div class="phone-screen">
          <div class="ps-video sc-food">
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:2.5rem">🍜</div>
            <div class="ps-overlay"></div>
            <div class="ps-content">
              <div class="ps-cat">Restaurant</div>
              <div class="ps-title">Chef's Special Biryani</div>
            </div>
            <div class="ps-bar"><div class="ps-progress" style="animation-delay:-1s"></div></div>
          </div>
          <div class="ps-ui"><div class="ps-ui-dots"><div class="ps-ui-dot"></div><div class="ps-ui-dot"></div></div><div class="ps-play">▶</div><div class="ps-like">♥</div></div>
        </div>
      </div>
      <!-- Main phone -->
      <div class="phone phone-main">
        <div class="phone-badge">TRENDING 🔥</div>
        <div class="phone-screen">
          <div class="ps-video sc-salon">
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:3rem">💇</div>
            <div class="ps-overlay"></div>
            <div class="ps-content">
              <div class="ps-cat">Salon & Beauty</div>
              <div class="ps-title">Hair Transformation 2024</div>
            </div>
            <div class="ps-bar"><div class="ps-progress"></div></div>
          </div>
          <div class="ps-ui"><div class="ps-ui-dots"><div class="ps-ui-dot"></div><div class="ps-ui-dot"></div><div class="ps-ui-dot"></div></div><div class="ps-play">▶</div><div class="ps-like">♥</div></div>
        </div>
        <div class="phone-notify">Views this week: <span>+24,500</span></div>
      </div>
      <!-- Right phone -->
      <div class="phone phone-r">
        <div class="phone-screen">
          <div class="ps-video sc-jewel">
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:2.5rem">💎</div>
            <div class="ps-overlay"></div>
            <div class="ps-content">
              <div class="ps-cat">Jewellery</div>
              <div class="ps-title">Bridal Collection</div>
            </div>
            <div class="ps-bar"><div class="ps-progress" style="animation-delay:-2s"></div></div>
          </div>
          <div class="ps-ui"><div class="ps-ui-dots"><div class="ps-ui-dot"></div><div class="ps-ui-dot"></div></div><div class="ps-play">▶</div><div class="ps-like">♥</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ TICKER ═══ -->
<div class="ticker">
  <div class="ticker-inner" id="tickerInner">
    <span class="tick-item">Instagram Reels<span class="tick-dot"></span></span>
    <span class="tick-item">YouTube Shorts<span class="tick-dot"></span></span>
    <span class="tick-item">TikTok Videos<span class="tick-dot"></span></span>
    <span class="tick-item">Restaurant Films<span class="tick-dot"></span></span>
    <span class="tick-item">Salon Reels<span class="tick-dot"></span></span>
    <span class="tick-item">Jewellery Showcases<span class="tick-dot"></span></span>
    <span class="tick-item">Real Estate Tours<span class="tick-dot"></span></span>
    <span class="tick-item">Fitness Content<span class="tick-dot"></span></span>
    <span class="tick-item">Product Launches<span class="tick-dot"></span></span>
    <span class="tick-item">Brand Stories<span class="tick-dot"></span></span>
    <span class="tick-item">Gadget Reviews<span class="tick-dot"></span></span>
    <span class="tick-item">Home Décor Reels<span class="tick-dot"></span></span>
    <span class="tick-item">Instagram Reels<span class="tick-dot"></span></span>
    <span class="tick-item">YouTube Shorts<span class="tick-dot"></span></span>
    <span class="tick-item">TikTok Videos<span class="tick-dot"></span></span>
    <span class="tick-item">Restaurant Films<span class="tick-dot"></span></span>
    <span class="tick-item">Salon Reels<span class="tick-dot"></span></span>
    <span class="tick-item">Jewellery Showcases<span class="tick-dot"></span></span>
    <span class="tick-item">Real Estate Tours<span class="tick-dot"></span></span>
    <span class="tick-item">Fitness Content<span class="tick-dot"></span></span>
    <span class="tick-item">Product Launches<span class="tick-dot"></span></span>
    <span class="tick-item">Brand Stories<span class="tick-dot"></span></span>
    <span class="tick-item">Gadget Reviews<span class="tick-dot"></span></span>
    <span class="tick-item">Home Décor Reels<span class="tick-dot"></span></span>
  </div>
</div>

<!-- ═══ ABOUT ═══ -->
<section class="about s" id="about">
  <div class="about-left r r-left">
    <div class="about-float-1">
      <div class="af-num">★ 5.0</div>
      <div class="af-label">Client Rating</div>
    </div>
    <div class="about-main-visual">
      <div class="avid-bg"></div>
      <div class="avid-grid"></div>
      <div class="avid-center">
        <div class="avid-reel-icon">▶</div>
        <div class="avid-label">Play Showreel 2024</div>
        <div style="display:flex;gap:.6rem;margin-top:.5rem">
          <div style="width:8px;height:8px;border-radius:50%;background:var(--amber);opacity:.6;animation:blink 1.5s infinite"></div>
          <div style="width:8px;height:8px;border-radius:50%;background:var(--amber);opacity:.4;animation:blink 1.5s .5s infinite"></div>
          <div style="width:8px;height:8px;border-radius:50%;background:var(--amber);opacity:.2;animation:blink 1.5s 1s infinite"></div>
        </div>
      </div>
      <div class="avid-bottom">
        <div class="avid-tag">Showreel</div>
        <div class="avid-info">
          <div class="avid-title">FrameUp Studio — Best of 2024</div>
          <div class="avid-dur">03:24 / 03:24</div>
          <div class="avid-prog"></div>
        </div>
      </div>
    </div>
    <div class="about-float-2">
      <div class="af-num">600+</div>
      <div class="af-label">Reels Made</div>
    </div>
  </div>

  <div class="about-right r r-right rd1">
    <div class="s-label">
      <div class="s-label-line"></div>
      <div class="s-label-text">About FrameUp</div>
    </div>
    <h2 class="s-h2" style="margin-bottom:1.8rem">
      We Turn Businesses<br>
      Into <em>Social Media</em><br>
      <span class="outline">Sensations</span>
    </h2>
    <p>FrameUp is India's leading short-form video studio, crafting Instagram Reels, YouTube Shorts, and TikTok content that grows brands and drives real sales — for every type of business.</p>
    <p>We don't just make videos. We build viral machines. Each reel is engineered with trending hooks, cinematic production, and platform-specific optimization to maximize reach and engagement.</p>
    <ul class="about-checklist">
      <li><div class="ck-icon">✦</div>End-to-end production: concept, shoot, edit & post</li>
      <li><div class="ck-icon">✦</div>Trend-forward hooks optimised for each platform</li>
      <li><div class="ck-icon">✦</div>Dedicated creative director for every brand</li>
      <li><div class="ck-icon">✦</div>Fast 5–7 day turnaround on every project</li>
      <li><div class="ck-icon">✦</div>Monthly content packages for consistent growth</li>
    </ul>
    <div class="about-tags">
      <span class="about-tag">Instagram Reels</span>
      <span class="about-tag">YouTube Shorts</span>
      <span class="about-tag">TikTok</span>
      <span class="about-tag">Brand Strategy</span>
      <span class="about-tag">Content Calendar</span>
      <span class="about-tag">Motion Graphics</span>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ═══ CATEGORIES ═══ -->
<section class="categories s" id="categories">
  <div class="cat-header r">
    <div>
      <div class="s-label">
        <div class="s-label-line"></div>
        <div class="s-label-text">Industries We Serve</div>
      </div>
      <h2 class="s-h2">Every Business.<br><em>Every Platform.</em></h2>
    </div>
    <div class="cat-header-right">
      <p>We've mastered the art of short-form content across 22+ business categories. Whatever your industry, we speak its visual language.</p>
    </div>
  </div>
  <div class="cat-grid">
    <div class="cat-card r" onclick="">
      <div class="cat-icon-wrap">💇</div>
      <div class="cat-card-bg-num">01</div>
      <div class="cat-name">Salon & Beauty</div>
      <div class="cat-desc">Transformations, tutorials, before & afters — content that goes viral in the beauty space.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r rd1">
      <div class="cat-icon-wrap">🍽️</div>
      <div class="cat-card-bg-num">02</div>
      <div class="cat-name">Restaurant & Café</div>
      <div class="cat-desc">Food films, ambiance reels, and chef stories that make mouths water and phones ring.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r rd2">
      <div class="cat-icon-wrap">🏠</div>
      <div class="cat-card-bg-num">03</div>
      <div class="cat-name">Real Estate</div>
      <div class="cat-desc">Cinematic property tours and neighbourhood reels that sell units before they're even listed.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r rd3">
      <div class="cat-icon-wrap">💎</div>
      <div class="cat-card-bg-num">04</div>
      <div class="cat-name">Jewellery</div>
      <div class="cat-desc">Luxury close-ups, collections & gifting content that sparkles across every screen.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r">
      <div class="cat-icon-wrap">📱</div>
      <div class="cat-card-bg-num">05</div>
      <div class="cat-name">Electronics & Gadgets</div>
      <div class="cat-desc">Unboxings, feature demos, and reviews optimised for tech-savvy audiences on Shorts.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r rd1">
      <div class="cat-icon-wrap">🛋️</div>
      <div class="cat-card-bg-num">06</div>
      <div class="cat-name">Home Décor & Furniture</div>
      <div class="cat-desc">Room styling reels, product spotlights, and transformation stories that inspire purchases.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r rd2">
      <div class="cat-icon-wrap">🏋️</div>
      <div class="cat-card-bg-num">07</div>
      <div class="cat-name">Fitness & Sports</div>
      <div class="cat-desc">Workout reels, gym tours, and transformation stories that motivate and convert followers.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r rd3">
      <div class="cat-icon-wrap">💊</div>
      <div class="cat-card-bg-num">08</div>
      <div class="cat-name">Health & Wellness</div>
      <div class="cat-desc">Trust-building educational content and service reels for clinics & wellness brands.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r">
      <div class="cat-icon-wrap">👗</div>
      <div class="cat-card-bg-num">09</div>
      <div class="cat-name">Fashion & Apparel</div>
      <div class="cat-desc">Lookbooks, try-on hauls, and styling reels that drive traffic to your collection pages.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r rd1">
      <div class="cat-icon-wrap">🎓</div>
      <div class="cat-card-bg-num">10</div>
      <div class="cat-name">Education & Coaching</div>
      <div class="cat-desc">Course teasers, testimonials, and authority-building reels that fill your enrollment.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r rd2">
      <div class="cat-icon-wrap">🏨</div>
      <div class="cat-card-bg-num">11</div>
      <div class="cat-name">Hotels & Travel</div>
      <div class="cat-desc">Destination films, amenity highlights, and property tours that inspire dream bookings.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
    <div class="cat-card r rd3">
      <div class="cat-icon-wrap">🛍️</div>
      <div class="cat-card-bg-num">12</div>
      <div class="cat-name">Retail & E-Commerce</div>
      <div class="cat-desc">Product demos, unboxings & promotional reels designed to maximise conversions.</div>
      <div class="cat-link">↗</div>
      <div class="cat-card-bottom"></div>
    </div>
  </div>
</section>

<!-- ═══ WORK ═══ -->
<section class="work s" id="work">
  <div class="work-header r">
    <div>
      <div class="s-label">
        <div class="s-label-line"></div>
        <div class="s-label-text">Our Portfolio</div>
      </div>
      <h2 class="s-h2">Featured <em>Works</em></h2>
    </div>
    <a href="#contact" class="cta-main" style="font-size:.65rem;padding:.8rem 1.8rem">Start Project →</a>
  </div>
  <div class="work-filters r">
    <button class="wf-btn on" onclick="wFilter('all',this)">All Work</button>
    <button class="wf-btn" onclick="wFilter('food',this)">Restaurant</button>
    <button class="wf-btn" onclick="wFilter('salon',this)">Salon</button>
    <button class="wf-btn" onclick="wFilter('real',this)">Real Estate</button>
    <button class="wf-btn" onclick="wFilter('jewel',this)">Jewellery</button>
    <button class="wf-btn" onclick="wFilter('fit',this)">Fitness</button>
    <button class="wf-btn" onclick="wFilter('tech',this)">Tech</button>
    <button class="wf-btn" onclick="wFilter('decor',this)">Décor</button>
  </div>
  <div class="work-masonry r" id="wGrid">

    <div class="work-item" data-tag="food">
      <div class="wi-thumb">
        <div class="wi-bg-fill r916 wc-food">
          <div class="wi-inner"><span class="wi-emoji">🍛</span><span class="wi-brand">Spice Garden</span><span class="wi-type-pill">Instagram Reel</span></div>
        </div>
        <div class="wi-overlay">
          <div class="wi-o-cat">Restaurant</div>
          <div class="wi-o-title">Spice Garden — Biryani Launch</div>
          <div class="wi-o-sub">Instagram Reel · 15M views</div>
        </div>
      </div>
      <div class="wi-meta"><span class="wi-m-cat">Restaurant</span><span class="wi-m-pill">Reel</span></div>
    </div>

    <div class="work-item" data-tag="jewel">
      <div class="wi-thumb">
        <div class="wi-bg-fill r169 wc-jewel">
          <div class="wi-inner"><span class="wi-emoji">💍</span><span class="wi-brand">Aurelia Gems</span><span class="wi-type-pill">YouTube Short</span></div>
        </div>
        <div class="wi-overlay">
          <div class="wi-o-cat">Jewellery</div>
          <div class="wi-o-title">Aurelia Gems — Bridal Showcase</div>
          <div class="wi-o-sub">YouTube Short · 8.2M views</div>
        </div>
      </div>
      <div class="wi-meta"><span class="wi-m-cat">Jewellery</span><span class="wi-m-pill">Short</span></div>
    </div>

    <div class="work-item" data-tag="salon">
      <div class="wi-thumb">
        <div class="wi-bg-fill r916 wc-salon">
          <div class="wi-inner"><span class="wi-emoji">✂️</span><span class="wi-brand">Luxe Cuts</span><span class="wi-type-pill">Instagram Reel</span></div>
        </div>
        <div class="wi-overlay">
          <div class="wi-o-cat">Salon</div>
          <div class="wi-o-title">Luxe Cuts — Hair Transformation</div>
          <div class="wi-o-sub">Instagram Reel · 22M views</div>
        </div>
      </div>
      <div class="wi-meta"><span class="wi-m-cat">Salon</span><span class="wi-m-pill">Reel</span></div>
    </div>

    <div class="work-item" data-tag="real">
      <div class="wi-thumb">
        <div class="wi-bg-fill r169 wc-real">
          <div class="wi-inner"><span class="wi-emoji">🏙️</span><span class="wi-brand">Apex Estates</span><span class="wi-type-pill">Instagram Reel</span></div>
        </div>
        <div class="wi-overlay">
          <div class="wi-o-cat">Real Estate</div>
          <div class="wi-o-title">Apex Estates — Sea View Penthouse</div>
          <div class="wi-o-sub">Instagram Reel · 4.5M views</div>
        </div>
      </div>
      <div class="wi-meta"><span class="wi-m-cat">Real Estate</span><span class="wi-m-pill">Reel</span></div>
    </div>

    <div class="work-item" data-tag="fit">
      <div class="wi-thumb">
        <div class="wi-bg-fill r11 wc-fit">
          <div class="wi-inner"><span class="wi-emoji">🏆</span><span class="wi-brand">IronCore Gym</span><span class="wi-type-pill">YouTube Short</span></div>
        </div>
        <div class="wi-overlay">
          <div class="wi-o-cat">Fitness</div>
          <div class="wi-o-title">IronCore — 90-Day Transformation</div>
          <div class="wi-o-sub">YouTube Short · 11M views</div>
        </div>
      </div>
      <div class="wi-meta"><span class="wi-m-cat">Fitness</span><span class="wi-m-pill">Short</span></div>
    </div>

    <div class="work-item" data-tag="tech">
      <div class="wi-thumb">
        <div class="wi-bg-fill r916 wc-tech">
          <div class="wi-inner"><span class="wi-emoji">🎧</span><span class="wi-brand">TechWave</span><span class="wi-type-pill">Instagram Reel</span></div>
        </div>
        <div class="wi-overlay">
          <div class="wi-o-cat">Electronics</div>
          <div class="wi-o-title">TechWave — Pro Headphones Launch</div>
          <div class="wi-o-sub">Instagram Reel · 6.8M views</div>
        </div>
      </div>
      <div class="wi-meta"><span class="wi-m-cat">Electronics</span><span class="wi-m-pill">Reel</span></div>
    </div>

    <div class="work-item" data-tag="food">
      <div class="wi-thumb">
        <div class="wi-bg-fill r169 wc-food">
          <div class="wi-inner"><span class="wi-emoji">☕</span><span class="wi-brand">The Brew Lab</span><span class="wi-type-pill">Instagram Reel</span></div>
        </div>
        <div class="wi-overlay">
          <div class="wi-o-cat">Café</div>
          <div class="wi-o-title">Brew Lab — Seasonal Menu Drop</div>
          <div class="wi-o-sub">Instagram Reel · 3.1M views</div>
        </div>
      </div>
      <div class="wi-meta"><span class="wi-m-cat">Café</span><span class="wi-m-pill">Reel</span></div>
    </div>

    <div class="work-item" data-tag="decor">
      <div class="wi-thumb">
        <div class="wi-bg-fill r916 wc-decor">
          <div class="wi-inner"><span class="wi-emoji">🪴</span><span class="wi-brand">Artis Décor</span><span class="wi-type-pill">YouTube Short</span></div>
        </div>
        <div class="wi-overlay">
          <div class="wi-o-cat">Home Décor</div>
          <div class="wi-o-title">Artis Décor — Living Room Reveal</div>
          <div class="wi-o-sub">YouTube Short · 5.4M views</div>
        </div>
      </div>
      <div class="wi-meta"><span class="wi-m-cat">Home Décor</span><span class="wi-m-pill">Short</span></div>
    </div>

    <div class="work-item" data-tag="real">
      <div class="wi-thumb">
        <div class="wi-bg-fill r11 wc-real">
          <div class="wi-inner"><span class="wi-emoji">🌅</span><span class="wi-brand">Green Villas</span><span class="wi-type-pill">Instagram Reel</span></div>
        </div>
        <div class="wi-overlay">
          <div class="wi-o-cat">Real Estate</div>
          <div class="wi-o-title">Green Villas — Villa Tour</div>
          <div class="wi-o-sub">Instagram Reel · 2.7M views</div>
        </div>
      </div>
      <div class="wi-meta"><span class="wi-m-cat">Real Estate</span><span class="wi-m-pill">Reel</span></div>
    </div>

  </div>
</section>

<!-- ═══ PROCESS ═══ -->
<section class="process s" id="process">
  <div class="process-glow"></div>
  <div class="r" style="text-align:center">
    <div class="s-label" style="justify-content:center">
      <div class="s-label-line"></div>
      <div class="s-label-text">How It Works</div>
      <div class="s-label-line"></div>
    </div>
    <h2 class="s-h2">From Brief to <em>Viral</em></h2>
    <p style="color:var(--muted);font-size:.9rem;max-width:480px;margin:.8rem auto 0;line-height:1.8">Our battle-tested 4-step process turns your business into scroll-stopping content in days, not weeks.</p>
  </div>
  <div class="process-steps">
    <div class="proc-step r">
      <div class="proc-num-wrap">
        <div class="proc-circle">
          <span class="proc-icon">🎯</span>
          <span class="proc-n">STEP 01</span>
        </div>
      </div>
      <div class="proc-title">Discovery & Strategy</div>
      <div class="proc-desc">We deep-dive into your brand, audience, and goals. Every project starts with a custom creative brief and content strategy built for your industry.</div>
    </div>
    <div class="proc-step r rd1">
      <div class="proc-num-wrap">
        <div class="proc-circle">
          <span class="proc-icon">✍️</span>
          <span class="proc-n">STEP 02</span>
        </div>
      </div>
      <div class="proc-title">Scripting & Storyboard</div>
      <div class="proc-desc">Our writers craft scroll-stopping hooks, compelling narratives, and crystal-clear CTAs. You approve everything before a single frame is filmed.</div>
    </div>
    <div class="proc-step r rd2">
      <div class="proc-num-wrap">
        <div class="proc-circle">
          <span class="proc-icon">🎬</span>
          <span class="proc-n">STEP 03</span>
        </div>
      </div>
      <div class="proc-title">Production & Editing</div>
      <div class="proc-desc">Cinematic color grading, trending audio, motion graphics, and captions — every reel is polished to the highest standard before delivery.</div>
    </div>
    <div class="proc-step r rd3">
      <div class="proc-num-wrap">
        <div class="proc-circle">
          <span class="proc-icon">🚀</span>
          <span class="proc-n">STEP 04</span>
        </div>
      </div>
      <div class="proc-title">Delivery & Growth</div>
      <div class="proc-desc">Platform-optimized exports delivered in 5–7 days. We track performance, analyze results, and keep your content evolving month after month.</div>
    </div>
  </div>
</section>

<!-- ═══ SHOWCASE ═══ -->
<section class="showcase s">
  <div class="showcase-inner">
    <div class="showcase-phones r r-left">
      <div class="sp">
        <div class="sp-screen">
          <div class="sp-vid sc-fit" style="flex:1;position:relative">
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:2.5rem">🏋️</div>
            <div class="sp-vid-grd"></div>
            <div class="sp-bottom">
              <div class="sp-cat">Fitness</div>
              <div class="sp-t">Gym Reveal</div>
              <div class="sp-bar"><div class="sp-bar-fill" style="width:65%"></div></div>
            </div>
          </div>
          <div class="sp-ui"><span class="sp-heart">♥ 24k</span><span class="sp-views">1.2M views</span></div>
        </div>
      </div>
      <div class="sp sp-tall">
        <div class="sp-screen">
          <div class="sp-vid sc-salon" style="flex:1;position:relative">
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:3rem">💅</div>
            <div class="sp-vid-grd"></div>
            <div class="sp-bottom">
              <div class="sp-cat">Beauty</div>
              <div class="sp-t">Nail Art Reel</div>
              <div class="sp-bar"><div class="sp-bar-fill" style="width:42%;animation:vidProg 3s 1s linear infinite"></div></div>
            </div>
          </div>
          <div class="sp-ui"><span class="sp-heart">♥ 62k</span><span class="sp-views">5.8M views</span></div>
        </div>
      </div>
      <div class="sp">
        <div class="sp-screen">
          <div class="sp-vid sc-food" style="flex:1;position:relative">
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:2.5rem">🍕</div>
            <div class="sp-vid-grd"></div>
            <div class="sp-bottom">
              <div class="sp-cat">Restaurant</div>
              <div class="sp-t">Wood-Fired Pizza</div>
              <div class="sp-bar"><div class="sp-bar-fill" style="width:80%"></div></div>
            </div>
          </div>
          <div class="sp-ui"><span class="sp-heart">♥ 38k</span><span class="sp-views">3.4M views</span></div>
        </div>
      </div>
    </div>
    <div class="showcase-text r r-right rd1">
      <div class="s-label">
        <div class="s-label-line"></div>
        <div class="s-label-text">Why FrameUp</div>
      </div>
      <h2 class="s-h2" style="margin-bottom:2rem">
        Content Built to<br><em>Dominate</em> Your<br><span class="outline">Feed</span>
      </h2>
      <div class="showcase-features">
        <div class="sf-item">
          <div class="sf-icon">⚡</div>
          <div class="sf-body">
            <div class="sf-title">Algorithm-First Approach</div>
            <div class="sf-desc">Every reel is engineered with hooks, trending audio, and watch-time optimization that the algorithm loves.</div>
          </div>
        </div>
        <div class="sf-item">
          <div class="sf-icon">🎨</div>
          <div class="sf-body">
            <div class="sf-title">Cinematic Quality Production</div>
            <div class="sf-desc">4K resolution, color grading, professional audio mixing, and motion graphics — no compromise on quality.</div>
          </div>
        </div>
        <div class="sf-item">
          <div class="sf-icon">📊</div>
          <div class="sf-body">
            <div class="sf-title">Results You Can Measure</div>
            <div class="sf-desc">We track views, reach, saves, and conversions. Our clients see an average 400% follower growth in 3 months.</div>
          </div>
        </div>
        <div class="sf-item">
          <div class="sf-icon">🔄</div>
          <div class="sf-body">
            <div class="sf-title">Unlimited Revisions</div>
            <div class="sf-desc">We don't stop until you're 100% happy. Every package includes revision rounds until the reel is perfect.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ═══ PRICING ═══ -->
<section class="pricing s" id="pricing">
  <div class="r" style="text-align:center">
    <div class="s-label" style="justify-content:center">
      <div class="s-label-line"></div>
      <div class="s-label-text">Pricing Plans</div>
      <div class="s-label-line"></div>
    </div>
    <h2 class="s-h2">Simple, <em>Transparent</em> Pricing</h2>
    <p style="color:var(--muted);max-width:440px;margin:.8rem auto 0;font-size:.9rem;line-height:1.8">No hidden fees. No contracts. Cancel anytime. Just great content.</p>
  </div>
  <div class="pricing-toggle r">
    <span class="toggle-label on" id="tl1">Monthly</span>
    <div class="toggle-switch" id="toggleSwitch" onclick="togglePricing()">
      <div class="toggle-knob"></div>
    </div>
    <span class="toggle-label" id="tl2">Yearly</span>
    <span class="toggle-save" id="saveBadge" style="display:none">Save 25%</span>
  </div>
  <div class="pricing-grid r">
    <div class="price-card">
      <div class="price-name">Starter</div>
      <div class="price-val">
        <span class="price-currency">₹</span>
        <span class="price-amount" id="p1">14,999</span>
        <span class="price-period">/month</span>
      </div>
      <div class="price-desc">Perfect for small businesses just starting their social media journey.</div>
      <ul class="price-features">
        <li>4 Reels / Shorts per month</li>
        <li>1 Platform (Instagram or YouTube)</li>
        <li>Script + Full Edit</li>
        <li>Trending audio & captions</li>
        <li>2 Revision rounds</li>
        <li>7-day delivery</li>
        <li class="dim">Dedicated creative director</li>
        <li class="dim">Performance analytics</li>
        <li class="dim">Priority support</li>
      </ul>
      <a href="#contact" class="price-cta">Get Started →</a>
    </div>
    <div class="price-card featured">
      <div class="price-popular">Most Popular</div>
      <div class="price-name">Growth</div>
      <div class="price-val">
        <span class="price-currency">₹</span>
        <span class="price-amount" id="p2">29,999</span>
        <span class="price-period">/month</span>
      </div>
      <div class="price-desc">For growing brands who need consistent, high-quality content every week.</div>
      <ul class="price-features">
        <li>12 Reels / Shorts per month</li>
        <li>2 Platforms (any combination)</li>
        <li>Script + Full Edit + Motion Graphics</li>
        <li>Trending audio & captions</li>
        <li>Unlimited revisions</li>
        <li>5-day delivery</li>
        <li>Dedicated creative director</li>
        <li>Monthly performance analytics</li>
        <li class="dim">Priority support</li>
      </ul>
      <a href="#contact" class="price-cta">Get Started →</a>
    </div>
    <div class="price-card">
      <div class="price-name">Elite</div>
      <div class="price-val">
        <span class="price-currency">₹</span>
        <span class="price-amount" id="p3">59,999</span>
        <span class="price-period">/month</span>
      </div>
      <div class="price-desc">For established brands demanding premium content at scale and full strategy.</div>
      <ul class="price-features">
        <li>25 Reels / Shorts per month</li>
        <li>All Platforms</li>
        <li>Full production + Strategy</li>
        <li>Custom motion graphics & branding</li>
        <li>Unlimited revisions</li>
        <li>3-day delivery</li>
        <li>Senior creative director</li>
        <li>Weekly performance reports</li>
        <li>24/7 priority support</li>
      </ul>
      <a href="#contact" class="price-cta">Get Started →</a>
    </div>
  </div>
  <p class="r" style="text-align:center;color:var(--muted);font-size:.78rem;margin-top:2rem">All plans include a free 30-minute strategy call. Need something custom? <a href="#contact" style="color:var(--amber);text-decoration:none">Let's talk →</a></p>
</section>

<!-- ═══ TESTIMONIALS ═══ -->
<section class="testi s" id="testimonials">
  <div class="r" style="text-align:center;margin-bottom:.5rem">
    <div class="s-label" style="justify-content:center">
      <div class="s-label-line"></div>
      <div class="s-label-text">Client Stories</div>
      <div class="s-label-line"></div>
    </div>
    <h2 class="s-h2">Words From <em>Real Clients</em></h2>
  </div>
  <div class="testi-grid">
    <div class="tc r">
      <div class="tc-quote">"</div>
      <div class="tc-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
      <p class="tc-text">FrameUp didn't just make videos — they built us an audience. We went from 900 to 27,000 followers in five months. Every reel they produce feels like a full production.</p>
      <div class="tc-author">
        <div class="tc-avatar" style="background:linear-gradient(135deg,#1a0900,#301500)">👨‍🍳</div>
        <div>
          <div class="tc-name">Rajesh Mehta</div>
          <div class="tc-biz">Spice Garden Restaurant, Pune</div>
        </div>
      </div>
      <div class="tc-result">
        <span class="tc-r-icon">📈</span>
        <span class="tc-r-text"><b>+2700% follower growth</b> in 5 months · Fully booked weekends</span>
      </div>
    </div>
    <div class="tc r rd1">
      <div class="tc-quote">"</div>
      <div class="tc-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
      <p class="tc-text">Our jewellery reels now get 50K+ views consistently. Customers walk in mentioning videos they saw on Instagram. The quality and creativity is absolutely world-class.</p>
      <div class="tc-author">
        <div class="tc-avatar" style="background:linear-gradient(135deg,#110f00,#1e1b00)">👩</div>
        <div>
          <div class="tc-name">Priya Sharma</div>
          <div class="tc-biz">Aurelia Fine Jewellery, Mumbai</div>
        </div>
      </div>
      <div class="tc-result">
        <span class="tc-r-icon">💰</span>
        <span class="tc-r-text"><b>+180% in-store walk-ins</b> from social media in 3 months</span>
      </div>
    </div>
    <div class="tc r rd2">
      <div class="tc-quote">"</div>
      <div class="tc-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
      <p class="tc-text">As a real estate agent, these property reels have been transformative. Units now get DMs before they're officially listed. The ROI is extraordinary — FrameUp is my secret weapon.</p>
      <div class="tc-author">
        <div class="tc-avatar" style="background:linear-gradient(135deg,#00111c,#001f2e)">🏡</div>
        <div>
          <div class="tc-name">Arjun Kapoor</div>
          <div class="tc-biz">Apex Property Group, Bangalore</div>
        </div>
      </div>
      <div class="tc-result">
        <span class="tc-r-icon">🏠</span>
        <span class="tc-r-text"><b>3 units sold via DMs</b> before official listing — ₹4Cr+ in deals</span>
      </div>
    </div>
  </div>
</section>

<!-- ═══ CTA BANNER ═══ -->
<section class="cta-banner s">
  <div class="cta-banner-glow"></div>
  <div class="cta-banner-ring"></div>
  <div class="s-label r" style="justify-content:center">
    <div class="s-label-line"></div>
    <div class="s-label-text">Ready to Grow?</div>
    <div class="s-label-line"></div>
  </div>
  <h2 class="r">
    Your Business <i>Deserves</i><br>Content That <i>Converts.</i>
  </h2>
  <p class="r">Let's create reels that stop the scroll, grow your audience, and fill your order books — starting this week.</p>
  <div class="cta-banner-actions r">
    <a href="#contact" class="cta-main">Start Your Project <span class="cta-arrow">→</span></a>
    <a href="#work" class="cta-ghost">View Our Work</a>
  </div>
</section>

<!-- ═══ CONTACT ═══ -->
<section class="contact s" id="contact">
  <div class="contact-left r r-left">
    <div class="s-label">
      <div class="s-label-line"></div>
      <div class="s-label-text">Get In Touch</div>
    </div>
    <h2 class="s-h2" style="margin-bottom:1.5rem">Let's Build<br><em>Something</em><br>Extraordinary</h2>
    <p>Tell us about your business and what you want to achieve. We'll put together a tailored content strategy and quote within 24 hours.</p>
    <div class="contact-cards">
      <div class="cc">
        <span class="cc-ico">📍</span>
        <div><div class="cc-label">Location</div><div class="cc-val">Mumbai, Maharashtra, India</div></div>
      </div>
      <div class="cc">
        <span class="cc-ico">✉️</span>
        <div><div class="cc-label">Email</div><div class="cc-val">hello@frameup.studio</div></div>
      </div>
      <div class="cc">
        <span class="cc-ico">📱</span>
        <div><div class="cc-label">WhatsApp / Call</div><div class="cc-val">+91 98765 43210</div></div>
      </div>
      <div class="cc">
        <span class="cc-ico">⏱️</span>
        <div><div class="cc-label">Response Time</div><div class="cc-val">Within 24 Hours</div></div>
      </div>
    </div>
    <div class="social-row">
      <a href="#" class="soc-btn" title="Instagram">📷</a>
      <a href="#" class="soc-btn" title="YouTube">▶</a>
      <a href="#" class="soc-btn" title="TikTok">♪</a>
      <a href="#" class="soc-btn" title="LinkedIn">💼</a>
      <a href="#" class="soc-btn" title="WhatsApp">💬</a>
    </div>
  </div>
  <div class="contact-right r r-right rd1">
    <div class="form">
      <div class="f-row">
        <div class="fg"><label class="fl">Your Name</label><input class="fi" placeholder="e.g. Arjun Singh"></div>
        <div class="fg"><label class="fl">Business Name</label><input class="fi" placeholder="e.g. My Café"></div>
      </div>
      <div class="f-row">
        <div class="fg"><label class="fl">Email</label><input class="fi" type="email" placeholder="hello@yourbusiness.com"></div>
        <div class="fg"><label class="fl">WhatsApp / Phone</label><input class="fi" placeholder="+91 98765 43210"></div>
      </div>
      <div class="fg">
        <label class="fl">Your Industry</label>
        <select class="fs">
          <option value="">Select your business type…</option>
          <option>Salon & Beauty</option>
          <option>Restaurant & Café</option>
          <option>Real Estate</option>
          <option>Jewellery</option>
          <option>Electronics & Gadgets</option>
          <option>Home Décor & Furniture</option>
          <option>Fitness & Sports</option>
          <option>Health & Wellness</option>
          <option>Fashion & Apparel</option>
          <option>Education & Coaching</option>
          <option>Hotels & Travel</option>
          <option>Retail & E-Commerce</option>
          <option>Other</option>
        </select>
      </div>
      <div class="fg">
        <label class="fl">Package Interest</label>
        <select class="fs">
          <option value="">Select a plan…</option>
          <option>Starter — ₹14,999/mo</option>
          <option>Growth — ₹29,999/mo (Most Popular)</option>
          <option>Elite — ₹59,999/mo</option>
          <option>One-Time Project</option>
          <option>Custom Package</option>
        </select>
      </div>
      <div class="fg">
        <label class="fl">Tell Us About Your Goals</label>
        <textarea class="ft" placeholder="What does success look like for your business? Any specific ideas, platforms, or content types you have in mind?"></textarea>
      </div>
      <button class="fsub" onclick="submitForm(event)">
        <span id="submitText">Send Message</span>
        <span id="submitArrow">→</span>
      </button>
    </div>
  </div>
</section>

<!-- ═══ FOOTER ═══ -->
<?php include 'footer.php'; ?>


<script>
  
/* ── CURSOR ── */
let mx=0,my=0,ox=0,oy=0;
const cur=document.getElementById('cur'),curO=document.getElementById('curO'),curTxt=document.getElementById('curText');
document.addEventListener('mousemove',e=>{
  mx=e.clientX;my=e.clientY;
  cur.style.cssText=`left:${mx-4}px;top:${my-4}px`;
});
setInterval(()=>{
  ox+=(mx-ox)*.1;oy+=(my-oy)*.1;
  curO.style.cssText=`left:${ox-18}px;top:${oy-18}px`;
  curTxt.style.cssText=`left:${ox+15}px;top:${oy+15}px`;
},10);
document.querySelectorAll('.work-item,.cat-card,.price-card').forEach(el=>{
  el.addEventListener('mouseenter',()=>{
    curO.style.width='60px';curO.style.height='60px';curO.style.borderColor='var(--amber)';
    curTxt.style.opacity='1';
  });
  el.addEventListener('mouseleave',()=>{
    curO.style.width='36px';curO.style.height='36px';curO.style.borderColor='rgba(255,185,0,.4)';
    curTxt.style.opacity='0';
  });
});
document.querySelectorAll('a,button,.cta-main,.cta-sec,.nav-btn').forEach(el=>{
  el.addEventListener('mouseenter',()=>{cur.style.transform='scale(2.5)';cur.style.background='var(--amber2)'});
  el.addEventListener('mouseleave',()=>{cur.style.transform='scale(1)';cur.style.background='var(--amber)'});
});

/* ── NAV ── */
const nav=document.getElementById('nav');
window.addEventListener('scroll',()=>nav.classList.toggle('stuck',scrollY>80));

/* ── MOBILE NAV ── */
const ham=document.getElementById('ham'),mobNav=document.getElementById('mobNav');
ham.addEventListener('click',()=>{
  mobNav.classList.toggle('open');
  const sp=ham.querySelectorAll('span');
  if(mobNav.classList.contains('open')){
    sp[0].style.cssText='transform:rotate(45deg) translate(5px,5px)';
    sp[1].style.cssText='opacity:0';
    sp[2].style.cssText='transform:rotate(-45deg) translate(5px,-5px)';
  }else{sp.forEach(s=>s.style.cssText='')}
});
function closeMob(){
  mobNav.classList.remove('open');
  ham.querySelectorAll('span').forEach(s=>s.style.cssText='');
}

/* ── REVEAL ON SCROLL ── */
const obs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('on');obs.unobserve(e.target)}});
},{threshold:.08,rootMargin:'0px 0px -40px 0px'});
document.querySelectorAll('.r,.r-left,.r-right').forEach(el=>obs.observe(el));

/* ── COUNTER ── */
const cntObs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{
    if(!e.isIntersecting)return;
    const el=e.target,target=+el.dataset.target,isPlain=target<10;
    let c=0;const step=target/60;
    const t=setInterval(()=>{
      c+=step;if(c>=target){
        el.textContent=isPlain?target+' Day':target+'+';clearInterval(t);
      }else el.textContent=isPlain?Math.floor(c)+' Day':Math.floor(c)+'+';
    },25);
    cntObs.unobserve(el);
  });
},{threshold:.5});
document.querySelectorAll('[data-target]').forEach(el=>cntObs.observe(el));

/* ── PORTFOLIO FILTER ── */
function wFilter(tag,btn){
  document.querySelectorAll('.wf-btn').forEach(b=>b.classList.remove('on'));
  btn.classList.add('on');
  document.querySelectorAll('.work-item').forEach(item=>{
    const show=tag==='all'||item.dataset.tag===tag;
    item.style.transition='all .4s';
    item.style.opacity=show?'1':'0.15';
    item.style.transform=show?'':'scale(.96)';
    item.style.pointerEvents=show?'':'none';
  });
}

/* ── PRICING TOGGLE ── */
const prices={monthly:[14999,29999,59999],yearly:[11249,22499,44999]};
let yearly=false;
function togglePricing(){
  yearly=!yearly;
  document.getElementById('toggleSwitch').classList.toggle('active',yearly);
  document.getElementById('tl1').classList.toggle('on',!yearly);
  document.getElementById('tl2').classList.toggle('on',yearly);
  document.getElementById('saveBadge').style.display=yearly?'inline':'none';
  const p=yearly?prices.yearly:prices.monthly;
  ['p1','p2','p3'].forEach((id,i)=>{
    const el=document.getElementById(id);
    el.style.transition='all .3s';
    el.style.transform='translateY(-8px)';el.style.opacity='0';
    setTimeout(()=>{
      el.textContent=p[i].toLocaleString('en-IN');
      el.style.transform='';el.style.opacity='1';
    },200);
  });
}

/* ── FORM SUBMIT ── */
function submitForm(e){
  e.preventDefault();
  const btn=e.target,txt=document.getElementById('submitText'),arrow=document.getElementById('submitArrow');
  btn.style.background='#2a7a2a';txt.textContent='✓ Sent! We\'ll reply within 24hrs';arrow.style.display='none';
  setTimeout(()=>{btn.style.background='';txt.textContent='Send Message';arrow.style.display='';},4000);
}

/* ── SMOOTH SCROLL ── */
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',e=>{
    const t=document.querySelector(a.getAttribute('href'));
    if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth',block:'start'})}
  });
});

/* ── PARALLAX HERO PHONES ── */
window.addEventListener('mousemove',e=>{
  const x=(e.clientX/window.innerWidth-.5)*.5;
  const y=(e.clientY/window.innerHeight-.5)*.5;
  document.querySelectorAll('.phones-cluster').forEach(el=>{
    el.style.transform=`perspective(1000px) rotateY(${x*8}deg) rotateX(${-y*4}deg)`;
  });
});
</script>
</body>
</html>
