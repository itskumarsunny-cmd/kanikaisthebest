<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jewellery Content Marketing — AdeadMedia.in</title>
<meta name="description" content="Macro close-ups, bridal collection reveals, gifting reels — AdeadMedia.in creates luxury jewellery videos that fill your store and drive DM enquiries.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700&family=Syne:wght@400;500;600;700;800&family=Syne+Mono&display=swap" rel="stylesheet">
<style>
/* ════════════════════════════════════════════════
   RESET & ROOT VARIABLES
════════════════════════════════════════════════ */
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
:root{
  /* backgrounds */
  --ink:   #06050A;
  --deep:  #09080F;
  --panel: #0D0B15;
  --card:  #11101A;
  --card2: #161420;
  --sur:   #0F0E18;

  /* borders */
  --brd:   rgba(212,168,0,.13);
  --brd2:  rgba(212,168,0,.22);
  --brd3:  rgba(255,255,255,.07);

  /* gold accent — jewellery */
  --gld:   #D4A800;
  --gld2:  #F0C840;
  --gld3:  #A88200;
  --gd:    rgba(212,168,0,.1);
  --gdh:   rgba(212,168,0,.2);
  --glow:  rgba(212,168,0,.28);
  --gshdw: rgba(212,168,0,.38);

  /* site orange — nav CTA only */
  --ora:   #FF5C00;
  --ora-gl:rgba(255,92,0,.28);

  /* text */
  --txt:   #F2EFE8;
  --off:   #D8D4CC;
  --muted: #7A7490;
  --dim:   #3A3860;
  --red:   #FF4757;

  /* gradients */
  --grad:  linear-gradient(135deg,#A88200,#D4A800,#F0C840);
  --gradh: linear-gradient(90deg,#D4A800,#F0C840);
}
html{scroll-behavior:smooth}
body{background:var(--ink);color:var(--txt);font-family:'Syne',sans-serif;overflow-x:hidden;cursor:none}

/* Grain noise */
body::before{content:'';position:fixed;inset:0;pointer-events:none;z-index:997;opacity:.022;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)'/%3E%3C/svg%3E")}
/* Vignette */
body::after{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at center,transparent 40%,rgba(6,5,10,.72)100%);pointer-events:none;z-index:996}

/* Fine grid */
.grid-bg{position:fixed;inset:0;pointer-events:none;z-index:0;
  background-image:linear-gradient(rgba(212,168,0,.016) 1px,transparent 1px),
    linear-gradient(90deg,rgba(212,168,0,.016) 1px,transparent 1px);
  background-size:80px 80px}

/* ════════════════════════════════════════════════
   CURSOR
════════════════════════════════════════════════ */
#cD{width:7px;height:7px;background:var(--gld);border-radius:50%;
  position:fixed;pointer-events:none;z-index:9999;
  transform:translate(-50%,-50%);transition:transform .12s,background .2s;mix-blend-mode:screen}
#cR{width:34px;height:34px;border:1.5px solid rgba(212,168,0,.5);border-radius:50%;
  position:fixed;pointer-events:none;z-index:9998;
  transform:translate(-50%,-50%);transition:width .3s,height .3s,border-color .3s}

/* ════════════════════════════════════════════════
   NAV
════════════════════════════════════════════════ */
nav{position:fixed;top:0;left:0;right:0;z-index:800;
  display:flex;align-items:center;justify-content:space-between;
  padding:1.6rem 5%;transition:padding .4s,background .4s,box-shadow .4s;
  background:linear-gradient(to bottom,rgba(6,5,10,.96) 0%,transparent 100%)}
nav.sc{background:rgba(6,5,10,.98);box-shadow:0 1px 0 var(--brd);padding:1rem 5%}

/* Logo — Anton for the A, Cormorant for rest */
.nLogo{text-decoration:none;display:flex;align-items:baseline;gap:0;flex-shrink:0}
.nLogo .lA{font-family:'Syne',sans-serif;font-weight:800;font-size:1.5rem;
  letter-spacing:-.01em;color:var(--txt)}
.nLogo .lD{font-family:'Syne',sans-serif;font-weight:800;font-size:1.5rem;
  letter-spacing:-.01em;color:var(--ora)}
.nLogo .lM{font-family:'Cormorant Garamond',serif;font-weight:400;font-size:1.55rem;
  letter-spacing:.06em;color:var(--off);font-style:italic}
.nPulse{display:inline-block;width:5px;height:5px;background:var(--ora);
  border-radius:50%;margin-left:3px;margin-bottom:3px;
  animation:pulse 2s infinite;flex-shrink:0}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.2;transform:scale(.4)}}

.nLinks{display:flex;align-items:center;gap:2.2rem}
.nLinks a{font-size:.62rem;letter-spacing:.18em;text-transform:uppercase;
  color:var(--muted);text-decoration:none;font-weight:700;transition:color .3s;white-space:nowrap}
.nLinks a:hover{color:var(--txt)}
.nLinks a.pAct{color:var(--gld)}

/* Dropdown */
.nDrop{position:relative}
.nDrop>a{display:flex;align-items:center;gap:.35rem;cursor:pointer}
.dArr{font-size:.4rem;transition:transform .3s;opacity:.5;flex-shrink:0}
.nDrop:hover .dArr{transform:rotate(180deg);opacity:1}
.dropMenu{position:absolute;top:calc(100% + 1.4rem);left:50%;
  transform:translateX(-50%) translateY(-8px);
  background:var(--panel);border:1px solid var(--brd);min-width:220px;
  opacity:0;pointer-events:none;transition:opacity .22s,transform .22s;
  z-index:900;box-shadow:0 28px 70px rgba(0,0,0,.85)}
.nDrop:hover .dropMenu{opacity:1;pointer-events:all;transform:translateX(-50%) translateY(0)}
.dropMenu::before{content:'';position:absolute;top:-5px;left:50%;
  transform:translateX(-50%) rotate(45deg);width:8px;height:8px;
  background:var(--panel);border-left:1px solid var(--brd);border-top:1px solid var(--brd)}
.dropMenu a{display:flex;align-items:center;gap:.75rem;padding:.75rem 1.2rem;
  font-size:.58rem;letter-spacing:.15em;text-transform:uppercase;color:var(--muted);
  text-decoration:none;font-weight:700;transition:all .22s;
  border-bottom:1px solid rgba(212,168,0,.05)}
.dropMenu a:last-child{border-bottom:none}
.dropMenu a:hover{color:var(--gld2);background:var(--gd);padding-left:1.6rem}
.dropMenu a.actInd{color:var(--gld)}
.dEm{font-size:.9rem;flex-shrink:0}

.nR{display:flex;align-items:center;gap:1rem;flex-shrink:0}
.nTel{font-size:.6rem;letter-spacing:.12em;color:var(--muted);text-decoration:none;
  font-weight:600;transition:color .3s;white-space:nowrap;font-family:'Syne Mono',monospace}
.nTel:hover{color:var(--gld)}
.nCta{background:var(--ora);color:#000;padding:.56rem 1.4rem;font-size:.6rem;
  letter-spacing:.18em;text-transform:uppercase;font-weight:800;text-decoration:none;
  transition:all .3s;font-family:'Syne',sans-serif;white-space:nowrap;
  position:relative;overflow:hidden;flex-shrink:0}
.nCta::before{content:'';position:absolute;inset:0;background:rgba(255,255,255,.2);
  transform:translateX(-100%);transition:.35s}
.nCta:hover::before{transform:translateX(0)}
.nCta:hover{box-shadow:0 8px 28px var(--ora-gl);transform:translateY(-1px)}

.burger{display:none;flex-direction:column;gap:5px;cursor:pointer;
  background:none;border:none;padding:.4rem;flex-shrink:0}
.burger b{width:22px;height:1.5px;background:var(--txt);transition:all .3s;display:block}

/* Mobile menu */
.mMenu{display:none;position:fixed;inset:0;background:rgba(6,5,10,.98);z-index:850;
  flex-direction:column;align-items:center;justify-content:center;
  gap:1.3rem;backdrop-filter:blur(16px);overflow-y:auto;padding:2rem 1rem}
.mMenu.open{display:flex}
.mMenu a{font-family:'Cormorant Garamond',serif;font-size:2.4rem;font-style:italic;
  font-weight:400;color:var(--txt);text-decoration:none;transition:color .3s;line-height:1}
.mMenu a:hover{color:var(--gld)}
.mMenu .mCta{font-family:'Syne',sans-serif;font-style:normal;font-size:1rem!important;
  letter-spacing:.1em;text-transform:uppercase;font-weight:800;
  background:var(--ora);color:#000;padding:.9rem 3rem;margin-top:.5rem}
.mmX{position:absolute;top:1.5rem;right:1.5rem;background:none;border:none;
  font-family:'Cormorant Garamond',serif;font-size:2rem;color:var(--muted);cursor:pointer;
  font-style:italic;transition:color .3s}
.mmX:hover{color:var(--gld)}
.mobIndGrp{width:100%;display:flex;flex-direction:column;align-items:center;gap:.65rem;
  padding-top:1.2rem;border-top:1px solid var(--brd);margin-top:.5rem}
.mobIndLbl{font-size:.5rem;letter-spacing:.25em;text-transform:uppercase;
  color:var(--muted);font-weight:700}

/* ════════════════════════════════════════════════
   HERO
════════════════════════════════════════════════ */
.hero{min-height:100vh;display:grid;grid-template-columns:1fr 1fr;
  align-items:center;padding:8rem 5% 5rem;gap:5rem;
  position:relative;overflow:hidden;z-index:5}

/* Diagonal warm-dark bg on right */
.heroBg{position:absolute;right:0;top:0;bottom:0;width:50%;
  background:var(--sur);clip-path:polygon(14% 0,100% 0,100% 100%,0 100%);z-index:0}
.heroLine{position:absolute;right:48%;top:0;bottom:0;width:2px;
  background:var(--grad);z-index:1;filter:blur(.3px);
  box-shadow:0 0 22px var(--glow);transform:skewX(-2.5deg)}

.heroGlow{position:absolute;width:900px;height:900px;border-radius:50%;
  background:radial-gradient(circle,rgba(212,168,0,.065) 0%,transparent 68%);
  top:-250px;right:-180px;pointer-events:none;animation:gPulse 7s ease-in-out infinite}
@keyframes gPulse{0%,100%{transform:scale(1);opacity:1}50%{transform:scale(1.18);opacity:.6}}

/* sparkle particles */
.sparkle{position:absolute;pointer-events:none;z-index:1}
.sp{position:absolute;width:3px;height:3px;background:var(--gld2);border-radius:50%;
  animation:sparkle 4s ease-in-out infinite;opacity:0}
.sp:nth-child(1){top:20%;left:55%;animation-delay:0s}
.sp:nth-child(2){top:35%;left:70%;animation-delay:1s}
.sp:nth-child(3){top:60%;left:60%;animation-delay:2s}
.sp:nth-child(4){top:75%;left:75%;animation-delay:3s}
.sp:nth-child(5){top:15%;left:80%;animation-delay:1.5s}
.sp:nth-child(6){top:50%;left:85%;animation-delay:.7s}
@keyframes sparkle{0%,100%{opacity:0;transform:scale(0)}40%,60%{opacity:.8;transform:scale(1)}50%{opacity:1;transform:scale(1.4)}}

.heroL{position:relative;z-index:2}
.heroR{position:relative;z-index:2;display:flex;align-items:center;justify-content:center}

/* Eye label */
.eye{display:flex;align-items:center;gap:.85rem;margin-bottom:1.6rem;animation:fu .7s ease both}
.eyeBar{width:26px;height:1px;background:var(--grad);flex-shrink:0}
.eyeTxt{font-size:.54rem;letter-spacing:.3em;text-transform:uppercase;color:var(--gld);font-weight:700;font-family:'Syne',sans-serif}
.eyePill{font-size:.48rem;letter-spacing:.14em;text-transform:uppercase;font-weight:800;
  color:var(--ink);background:var(--gld);padding:.22rem .65rem;flex-shrink:0}

/* Main headline — serif luxury */
.heroH{font-family:'Cormorant Garamond',serif;
  font-size:clamp(2.8rem,4.8vw,5.2rem);font-weight:700;line-height:1.04;
  letter-spacing:-.01em;margin-bottom:1.5rem;color:var(--txt);
  animation:fu .7s .1s ease both}
.heroH em{font-style:italic;color:var(--gld);display:inline}
.heroH .hl{display:block;color:transparent;
  -webkit-text-stroke:1.5px rgba(240,200,64,.22);
  font-style:italic;font-size:.85em;letter-spacing:.04em}

.heroDesc{font-size:.88rem;color:var(--muted);line-height:2;max-width:490px;
  margin-bottom:2.2rem;animation:fu .7s .2s ease both;font-family:'Syne',sans-serif}
.heroDesc strong{color:var(--off);font-weight:700}

.heroCtas{display:flex;gap:1rem;margin-bottom:2.8rem;flex-wrap:wrap;animation:fu .7s .3s ease both}

/* Primary button — gold */
.btnP{display:inline-flex;align-items:center;gap:.8rem;padding:.95rem 2.1rem;
  background:var(--gld);color:var(--ink);font-size:.64rem;letter-spacing:.18em;
  text-transform:uppercase;font-weight:800;font-family:'Syne',sans-serif;
  text-decoration:none;transition:all .3s;position:relative;overflow:hidden;white-space:nowrap}
.btnP::before{content:'';position:absolute;inset:0;background:rgba(255,255,255,.2);
  transform:translateX(-100%);transition:.35s}
.btnP:hover::before{transform:translateX(0)}
.btnP:hover{transform:translateY(-2px);box-shadow:0 16px 40px var(--gshdw)}
.btnArr{width:30px;height:30px;background:rgba(0,0,0,.18);border-radius:50%;
  display:flex;align-items:center;justify-content:center;transition:transform .3s;flex-shrink:0}
.btnP:hover .btnArr{transform:translateX(4px)}

/* Ghost button */
.btnG{display:inline-flex;align-items:center;gap:.7rem;padding:.95rem 1.9rem;
  font-size:.64rem;letter-spacing:.18em;text-transform:uppercase;font-weight:700;
  font-family:'Syne',sans-serif;text-decoration:none;
  border:1px solid rgba(255,255,255,.14);color:var(--muted);transition:all .3s;white-space:nowrap}
.btnG:hover{border-color:var(--gld);color:var(--gld)}

/* Hero stats */
.heroStats{display:flex;gap:2.5rem;padding-top:2.2rem;
  border-top:1px solid rgba(255,255,255,.07);flex-wrap:wrap;
  animation:fu .7s .4s ease both}
.stV{font-family:'Cormorant Garamond',serif;font-size:2.6rem;font-weight:700;
  color:var(--gld);line-height:1}
.stL{font-size:.52rem;letter-spacing:.18em;text-transform:uppercase;
  color:var(--muted);margin-top:.3rem}
@keyframes fu{from{opacity:0;transform:translateY(26px)}to{opacity:1;transform:translateY(0)}}

/* ═══ PHONE CLUSTER ═══ */
.pWrap{position:relative;padding:40px 30px}
.pCluster{display:flex;align-items:flex-end;justify-content:center;gap:.8rem}
.iPhone{border-radius:26px;overflow:hidden;flex-shrink:0;
  border:1.5px solid rgba(255,255,255,.1);
  box-shadow:0 36px 80px rgba(0,0,0,.7)}
.iMain{width:175px;height:370px;animation:fl1 5s ease-in-out infinite;z-index:3;position:relative}
.iSide{width:136px;height:295px}
.iSide:first-child{animation:fl3 7s ease-in-out infinite;filter:brightness(.52)}
.iSide:last-child{animation:fl2 6s ease-in-out infinite;filter:brightness(.52)}
@keyframes fl1{0%,100%{transform:translateY(0) rotate(-1deg)}50%{transform:translateY(-15px) rotate(.6deg)}}
@keyframes fl2{0%,100%{transform:translateY(6px) rotate(3.8deg)}50%{transform:translateY(-7px) rotate(5.2deg)}}
@keyframes fl3{0%,100%{transform:translateY(-4px) rotate(-4.5deg)}50%{transform:translateY(10px) rotate(-5.5deg)}}
.iScr{width:100%;height:100%;display:flex;flex-direction:column}
.iVid{flex:1;position:relative;display:flex;align-items:center;justify-content:center}
.bgJw{background:linear-gradient(160deg,#100e00,#201a00,#0a0800)}
.bgJw2{background:linear-gradient(160deg,#0d0b00,#191500,#080600)}
.bgJw3{background:linear-gradient(160deg,#090700,#140f00,#060500)}
.iEm{font-size:2.8rem;position:relative;z-index:2;
  filter:drop-shadow(0 0 18px rgba(212,168,0,.55))}
/* Sparkle ring on main phone */
.iRing{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);
  border-radius:50%;border:1px solid rgba(212,168,0,.2);
  animation:iRing 3.2s ease-out infinite;z-index:1}
.iRing:nth-child(2){animation-delay:1.1s}.iRing:nth-child(3){animation-delay:2.2s}
@keyframes iRing{0%{width:55px;height:55px;opacity:.55}100%{width:200px;height:200px;opacity:0}}
.iOv{position:absolute;inset:0;background:linear-gradient(to top,rgba(6,5,10,.95) 0%,transparent 52%)}
.iInfo{position:absolute;bottom:0;left:0;right:0;padding:.85rem;z-index:3}
.iTag{font-size:.4rem;letter-spacing:.2em;text-transform:uppercase;
  font-weight:800;margin-bottom:.25rem;color:var(--gld);font-family:'Syne Mono',monospace}
.iTitle{font-family:'Cormorant Garamond',serif;font-size:.82rem;font-weight:700;
  color:var(--txt);line-height:1.3;margin-bottom:.35rem}
.iBar{height:2px;background:rgba(255,255,255,.12);overflow:hidden}
.iFill{height:100%;background:var(--grad);animation:fill 3.5s linear infinite}
@keyframes fill{0%{width:0}100%{width:100%}}
.iFoot{padding:.45rem .7rem;display:flex;align-items:center;justify-content:space-between;
  background:rgba(0,0,0,.6);border-top:1px solid rgba(255,255,255,.05)}
.iViews{font-size:.42rem;color:var(--muted);font-family:'Syne Mono',monospace}
.iPlay{width:18px;height:18px;border-radius:50%;background:var(--gld);
  display:flex;align-items:center;justify-content:center;font-size:.4rem;color:var(--ink)}
.iLike{font-size:.5rem;color:var(--red)}

/* Floating badges */
.pBadge{position:absolute;background:var(--card2);
  border:1px solid rgba(255,255,255,.09);
  padding:.9rem 1.1rem;z-index:6;animation:bfl 4s ease-in-out infinite}
.pBadge:nth-of-type(2){animation-delay:.7s;animation-duration:5s}
@keyframes bfl{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
.pBadge.gold{background:var(--gld);border:none}
.pBV{font-family:'Cormorant Garamond',serif;font-size:1.65rem;font-weight:700;
  color:var(--gld);line-height:1}
.pBadge.gold .pBV{color:var(--ink)}
.pBL{font-size:.46rem;letter-spacing:.14em;text-transform:uppercase;
  color:var(--muted);margin-top:.2rem;font-family:'Syne Mono',monospace}
.pBadge.gold .pBL{color:rgba(0,0,0,.65)}

/* ════════════════════════════════════════════════
   TICKER
════════════════════════════════════════════════ */
.ticker{overflow:hidden;background:var(--gld);padding:.65rem 0;position:relative;z-index:10}
.tInner{display:flex;width:max-content;animation:tick 34s linear infinite}
.tItem{display:flex;align-items:center;gap:2rem;padding:0 2rem;white-space:nowrap;
  font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;
  font-weight:800;color:rgba(0,0,0,.75);font-family:'Syne',sans-serif}
.tDot{width:4px;height:4px;background:rgba(0,0,0,.28);border-radius:50%}
@keyframes tick{to{transform:translateX(-50%)}}

/* ════════════════════════════════════════════════
   STATS BAND
════════════════════════════════════════════════ */
.statsBand{background:var(--deep);border-bottom:1px solid var(--brd)}
.sbIn{display:flex}
.sbIt{flex:1;padding:2.8rem 2rem;text-align:center;border-right:1px solid var(--brd3);
  position:relative;overflow:hidden;transition:background .35s;cursor:default}
.sbIt:last-child{border-right:none}
.sbIt:hover{background:var(--gd)}
.sbIt::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;
  background:var(--grad);transform:scaleX(0);transform-origin:center;transition:.45s}
.sbIt:hover::after{transform:scaleX(1)}
.sbN{font-family:'Cormorant Garamond',serif;font-size:2.9rem;font-weight:700;
  color:var(--gld);letter-spacing:.02em;line-height:1}
.sbL{font-size:.53rem;letter-spacing:.16em;text-transform:uppercase;
  color:var(--muted);margin-top:.4rem;font-family:'Syne Mono',monospace}

/* ════════════════════════════════════════════════
   SECTION SHARED
════════════════════════════════════════════════ */
section{position:relative;z-index:5}
.pad{padding:8rem 5%}.padSm{padding:6rem 5%}
.dkSec{background:var(--deep)}.sfSec{background:var(--sur)}
.divider{height:1px;background:linear-gradient(to right,transparent,rgba(255,255,255,.08),transparent)}

.secEye{display:flex;align-items:center;gap:.75rem;margin-bottom:.85rem}
.secEyeLine{width:22px;height:1px;background:var(--gld);flex-shrink:0}
.secEyeTxt{font-size:.54rem;letter-spacing:.28em;text-transform:uppercase;
  color:var(--gld);font-weight:700;font-family:'Syne',sans-serif}

.sH{font-family:'Cormorant Garamond',serif;
  font-size:clamp(2rem,3.5vw,3rem);font-weight:700;font-style:italic;
  line-height:1.08;margin-bottom:1rem}
.sH em{font-style:normal;color:var(--gld)}
.sH .dm{color:transparent;-webkit-text-stroke:1.5px rgba(212,168,0,.2);font-style:italic}
.sSub{font-size:.87rem;color:var(--muted);line-height:1.95;max-width:520px}

/* ════════════════════════════════════════════════
   DELIVERABLES
════════════════════════════════════════════════ */
.delGrid{display:grid;grid-template-columns:repeat(3,1fr);
  gap:1px;background:rgba(255,255,255,.06);margin-top:3.2rem}
.dCard{background:var(--panel);padding:2.2rem;position:relative;overflow:hidden;transition:background .35s}
.dCard:hover{background:var(--card)}
.dCard::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;
  background:var(--grad);transform:scaleX(0);transform-origin:left;transition:.4s}
.dCard:hover::after{transform:scaleX(1)}
.dCard:hover .dTtl{color:var(--gld)}
.dNo{font-family:'Syne Mono',monospace;font-size:.46rem;letter-spacing:.14em;
  color:var(--dim);margin-bottom:1.1rem}
.dIco{font-size:1.8rem;display:block;margin-bottom:.85rem;transition:transform .35s;
  filter:drop-shadow(0 0 10px rgba(212,168,0,.3))}
.dCard:hover .dIco{transform:scale(1.12) rotate(-7deg)}
.dTtl{font-family:'Cormorant Garamond',serif;font-size:1.2rem;font-weight:700;
  margin-bottom:.55rem;transition:color .3s;line-height:1.2}
.dDesc{font-size:.76rem;color:var(--muted);line-height:1.82}
.dTag{display:inline-block;margin-top:1rem;font-size:.48rem;letter-spacing:.12em;
  text-transform:uppercase;padding:.26rem .62rem;font-weight:700;border:1px solid;
  color:var(--gld);border-color:rgba(212,168,0,.28);background:rgba(212,168,0,.08);
  font-family:'Syne',sans-serif}
/* Ghost number */
.dBgN{position:absolute;bottom:-14px;right:-4px;
  font-family:'Cormorant Garamond',serif;font-size:7rem;
  color:rgba(212,168,0,.04);line-height:1;pointer-events:none;font-weight:700;font-style:italic;
  transition:color .3s}
.dCard:hover .dBgN{color:rgba(212,168,0,.09)}

/* ════════════════════════════════════════════════
   PROCESS
════════════════════════════════════════════════ */
.procRow{display:grid;grid-template-columns:repeat(4,1fr);
  gap:1px;background:rgba(255,255,255,.05);margin-top:3.2rem}
.pStep{background:var(--deep);padding:2.5rem 2rem;position:relative;
  overflow:hidden;transition:background .35s}
.pStep:hover{background:var(--panel)}
.pStep::after{content:'';position:absolute;top:0;left:0;bottom:0;width:2px;
  background:var(--grad);transform:scaleY(0);transform-origin:top;transition:.45s}
.pStep:hover::after{transform:scaleY(1)}
.psN{font-family:'Cormorant Garamond',serif;font-size:3.8rem;font-weight:700;font-style:italic;
  color:rgba(212,168,0,.07);line-height:1;margin-bottom:.8rem;transition:color .3s}
.pStep:hover .psN{color:rgba(212,168,0,.18)}
.psI{font-size:1.8rem;display:block;margin-bottom:.9rem;
  transition:transform .3s;filter:drop-shadow(0 0 8px rgba(212,168,0,.2))}
.pStep:hover .psI{transform:scale(1.1) rotate(-5deg)}
.psTtl{font-family:'Cormorant Garamond',serif;font-size:1.15rem;font-weight:700;
  margin-bottom:.6rem;transition:color .3s}
.pStep:hover .psTtl{color:var(--gld)}
.psTxt{font-size:.77rem;color:var(--muted);line-height:1.82}

/* ════════════════════════════════════════════════
   TESTIMONIALS
════════════════════════════════════════════════ */
.testGrid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.4rem;margin-top:3.2rem}
.tCard{background:var(--panel);border:1px solid var(--brd3);
  padding:2rem;position:relative;overflow:hidden;transition:all .35s}
.tCard:hover{transform:translateY(-5px);border-color:var(--brd)}
.tCard::before{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;
  background:var(--grad);transform:scaleX(0);transform-origin:left;transition:.45s}
.tCard:hover::before{transform:scaleX(1)}
.tQm{position:absolute;top:.4rem;right:.9rem;font-family:'Cormorant Garamond',serif;
  font-size:4rem;font-weight:700;font-style:italic;color:rgba(212,168,0,.05);line-height:1}
.tTop{display:flex;align-items:center;gap:.9rem;margin-bottom:1rem}
.tAva{width:42px;height:42px;border-radius:50%;
  background:rgba(255,255,255,.04);border:1px solid rgba(212,168,0,.2);
  display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0}
.tName{font-size:.82rem;font-weight:700;line-height:1.2}
.tBiz{font-size:.58rem;margin-top:.15rem;font-weight:600;color:var(--gld);
  font-family:'Syne Mono',monospace}
.tStars{display:flex;gap:.2rem;margin-bottom:.9rem}
.tStars span{color:var(--gld);font-size:.62rem}
.tQ2{font-family:'Cormorant Garamond',serif;font-size:.96rem;font-style:italic;
  line-height:1.85;color:var(--txt);margin-bottom:1.3rem;position:relative;z-index:1}
.tMets{display:flex;gap:1.5rem;flex-wrap:wrap;padding-top:1rem;
  border-top:1px solid rgba(255,255,255,.06)}
.tmV{font-family:'Cormorant Garamond',serif;font-size:1.7rem;font-weight:700;
  color:var(--gld);line-height:1}
.tmL{font-size:.5rem;letter-spacing:.14em;text-transform:uppercase;
  color:var(--muted);margin-top:.2rem;font-family:'Syne Mono',monospace}

/* ════════════════════════════════════════════════
   FORMATS
════════════════════════════════════════════════ */
.fmtGrid{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-top:3.2rem}
.fCard{background:var(--panel);border:1px solid var(--brd3);
  padding:1.8rem 1.5rem;text-align:center;transition:all .35s;position:relative;overflow:hidden}
.fCard:hover{transform:translateY(-6px);border-color:var(--gld);
  background:var(--card);box-shadow:0 24px 60px var(--gd)}
.fCard::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;
  background:var(--grad);transform:scaleX(0);transform-origin:center;transition:.4s}
.fCard:hover::after{transform:scaleX(1)}
.fEm{font-size:1.9rem;display:block;margin-bottom:.9rem;transition:transform .3s;
  filter:drop-shadow(0 0 12px rgba(212,168,0,.35))}
.fCard:hover .fEm{transform:scale(1.15) rotate(-7deg)}
.fName{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;
  margin-bottom:.45rem;transition:color .3s}
.fCard:hover .fName{color:var(--gld)}
.fSub{font-size:.72rem;color:var(--muted);line-height:1.65}
.fPill{display:inline-block;margin-top:.8rem;font-size:.46rem;letter-spacing:.12em;
  text-transform:uppercase;padding:.24rem .6rem;font-weight:700;border:1px solid;
  color:var(--gld);border-color:rgba(212,168,0,.28);background:rgba(212,168,0,.08);
  font-family:'Syne',sans-serif}

/* ════════════════════════════════════════════════
   WHY SECTION (extra)
════════════════════════════════════════════════ */
.whyGrid{display:grid;grid-template-columns:repeat(2,1fr);gap:1.5rem 3rem;margin-top:3rem}
.why{display:flex;align-items:flex-start;gap:1rem}
.whyIcon{font-size:1.5rem;flex-shrink:0;margin-top:.1rem;
  filter:drop-shadow(0 0 8px rgba(212,168,0,.3))}
.whyT{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;
  margin-bottom:.35rem}
.whyP{font-size:.78rem;color:var(--muted);line-height:1.8}

/* ════════════════════════════════════════════════
   CTA
════════════════════════════════════════════════ */
.ctaSec{position:relative;overflow:hidden;background:var(--deep)}
.ctaGlow{position:absolute;inset:0;
  background:radial-gradient(ellipse at 25% 50%,rgba(212,168,0,.065) 0%,transparent 62%);
  pointer-events:none}
.ctaGrid{display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:center;
  position:relative;z-index:2}
.ctaH{font-family:'Cormorant Garamond',serif;font-size:clamp(2rem,3.8vw,3.4rem);
  font-weight:700;line-height:1.06;margin-bottom:1.2rem}
.ctaH em{font-style:italic;color:var(--gld)}
.ctaP{font-size:.87rem;color:var(--muted);line-height:2;margin-bottom:1.8rem}
.ctaList{list-style:none;display:flex;flex-direction:column;gap:.8rem;margin-bottom:2rem}
.ctaList li{display:flex;align-items:flex-start;gap:.9rem;font-size:.83rem;line-height:1.5;
  font-family:'Syne',sans-serif}
.ck{flex-shrink:0;width:20px;height:20px;background:var(--gd);
  border:1px solid rgba(212,168,0,.28);display:inline-flex;align-items:center;
  justify-content:center;font-size:.55rem;color:var(--gld);margin-top:.1rem}
.ctaBtns{display:flex;gap:1rem;flex-wrap:wrap}

/* ════════════════════════════════════════════════
   FOOTER — full 4-col
════════════════════════════════════════════════ */
footer{background:var(--deep);border-top:1px solid var(--brd);padding:5rem 5% 2.5rem;
  position:relative;z-index:5}
.fGrid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:4rem;
  padding-bottom:3.5rem;border-bottom:1px solid var(--brd3)}

.fLogo{display:flex;align-items:baseline;gap:0;margin-bottom:.35rem;text-decoration:none}
.fLA{font-family:'Syne',sans-serif;font-weight:800;font-size:1.55rem;
  letter-spacing:-.01em;color:var(--txt)}
.fLD{font-family:'Syne',sans-serif;font-weight:800;font-size:1.55rem;
  letter-spacing:-.01em;color:var(--ora)}
.fLM{font-family:'Cormorant Garamond',serif;font-weight:400;font-size:1.6rem;
  letter-spacing:.06em;color:var(--muted);font-style:italic}
.fTagline{font-size:.56rem;letter-spacing:.12em;color:var(--muted);
  font-family:'Syne Mono',monospace;margin-bottom:1.2rem;text-transform:uppercase}
.fAbout{font-size:.8rem;color:var(--muted);line-height:1.85;max-width:240px;margin-bottom:1.5rem}
.fBadge{display:inline-flex;align-items:center;gap:.5rem;
  padding:.42rem .95rem;border:1px solid var(--brd3);
  font-size:.54rem;letter-spacing:.1em;text-transform:uppercase;
  color:var(--muted);font-family:'Syne Mono',monospace}

.fCol h5{font-size:.54rem;letter-spacing:.24em;text-transform:uppercase;
  color:var(--gld);font-weight:700;margin-bottom:1.5rem;font-family:'Syne Mono',monospace}
.fCol ul{list-style:none;display:flex;flex-direction:column;gap:.9rem}
.fCol ul a{font-size:.8rem;color:var(--muted);text-decoration:none;
  transition:color .25s;display:flex;align-items:center;gap:.6rem;
  font-family:'Syne',sans-serif}
.fCol ul a::before{content:'';width:6px;height:1px;background:var(--dim);
  transition:all .25s;flex-shrink:0}
.fCol ul a:hover{color:var(--txt)}
.fCol ul a:hover::before{width:14px;background:var(--gld)}

.fBot{display:flex;justify-content:space-between;align-items:center;
  padding-top:2rem;flex-wrap:wrap;gap:1rem}
.fBot p,.fBot a{font-size:.66rem;color:var(--muted);text-decoration:none;transition:color .25s}
.fBot a:hover{color:var(--gld)}
.fBotL{display:flex;gap:1.8rem}

/* ════════════════════════════════════════════════
   SCROLL REVEAL
════════════════════════════════════════════════ */
.r{opacity:0;transform:translateY(38px);
  transition:opacity .8s cubic-bezier(.16,1,.3,1),transform .8s cubic-bezier(.16,1,.3,1)}
.rl{opacity:0;transform:translateX(-38px);
  transition:opacity .8s cubic-bezier(.16,1,.3,1),transform .8s cubic-bezier(.16,1,.3,1)}
.rr{opacity:0;transform:translateX(38px);
  transition:opacity .8s cubic-bezier(.16,1,.3,1),transform .8s cubic-bezier(.16,1,.3,1)}
.r.on,.rl.on,.rr.on{opacity:1;transform:none}
.d1{transition-delay:.1s}.d2{transition-delay:.2s}.d3{transition-delay:.3s}.d4{transition-delay:.4s}

/* ════════════════════════════════════════════════
   RESPONSIVE
════════════════════════════════════════════════ */
@media(max-width:1280px){
  nav,nav.sc{padding-left:4%;padding-right:4%}
  .hero{padding:8rem 4% 5rem;gap:4rem}
  .pad,.padSm{padding-left:4%;padding-right:4%}
  footer{padding-left:4%;padding-right:4%}
  .delGrid{grid-template-columns:repeat(3,1fr)}
  .fGrid{grid-template-columns:1fr 1fr;gap:3rem}
}
@media(max-width:1080px){
  .hero{grid-template-columns:1fr;min-height:auto;text-align:center;padding:7.5rem 4% 4.5rem;gap:0}
  .heroBg,.heroLine{display:none}
  .eye{justify-content:center}
  .heroDesc{max-width:100%;margin-left:auto;margin-right:auto}
  .heroCtas{justify-content:center}
  .heroStats{justify-content:center}
  .heroR{margin-top:4rem}
  .ctaGrid{grid-template-columns:1fr;gap:3rem}
  .testGrid{grid-template-columns:repeat(2,1fr)}
  .fGrid{grid-template-columns:1fr 1fr}
  .whyGrid{grid-template-columns:1fr}
}
@media(max-width:900px){
  .nLinks,.nTel,.nCta{display:none}
  .burger{display:flex}
  nav,nav.sc{padding:1rem 4%}
  .delGrid{grid-template-columns:repeat(2,1fr)}
  .procRow{grid-template-columns:repeat(2,1fr)}
  .fmtGrid{grid-template-columns:repeat(2,1fr);gap:.85rem}
  .sbIn{flex-wrap:wrap}
  .sbIt{flex:1 1 50%;border-bottom:1px solid var(--brd3)}
  .fGrid{grid-template-columns:1fr}
  footer{padding-top:4rem}
  .pad{padding:6rem 4%}.padSm{padding:4.5rem 4%}
}
@media(max-width:768px){
  .testGrid{grid-template-columns:1fr}
  .heroCtas,.ctaBtns{flex-direction:column;align-items:center}
  .btnP,.btnG{width:100%;max-width:310px;justify-content:center}
  .heroStats{gap:1.5rem}
  .fBotL{display:none}
  .procRow{grid-template-columns:1fr;gap:0;background:none}
  .pStep{border-bottom:1px solid var(--brd3)}
  .pStep:last-child{border-bottom:none}
}
@media(max-width:600px){
  nav{height:60px;padding:0 4%!important}
  .hero{padding-top:60px}
  .heroH{font-size:clamp(2.4rem,9vw,3.2rem)}
  .iMain{width:155px;height:330px}
  .iSide{width:116px;height:260px}
  .pBadge{display:none}
  .delGrid{grid-template-columns:1fr;gap:0}
  .dCard{padding:1.8rem 1.5rem}
  .fmtGrid{grid-template-columns:1fr 1fr}
  .tCard{padding:1.7rem 1.4rem}
  .pad{padding:5rem 4%}.padSm{padding:4rem 4%}
  .sbIt{flex:1 1 50%}
  .sH{font-size:clamp(1.8rem,7.5vw,2.5rem)}
}
@media(max-width:480px){
  .heroH{font-size:clamp(2.2rem,11vw,3rem)}
  .iSide{display:none}
  .iMain{left:50%!important;transform:translateX(-50%)!important;animation:flMob 5s ease-in-out infinite!important}
  @keyframes flMob{0%,100%{transform:translateX(-50%) translateY(0)}50%{transform:translateX(-50%) translateY(-14px)}}
  .pWrap{padding:20px}
  .fmtGrid{grid-template-columns:1fr}
  .sbIt{flex:1 1 100%}
  .pad{padding:4rem 4%}
  footer{padding-top:3rem}
  .whyGrid{grid-template-columns:1fr}
}
@media(max-width:360px){
  .heroH{font-size:clamp(2rem,12vw,2.6rem)}
  .pad{padding:3.5rem 4%}
}
</style>
</head>
<body>
<div class="grid-bg"></div>
<div id="cD"></div>
<div id="cR"></div>

<!-- ════ NAV ════ -->
<nav id="nav">
  <a href="index.html" class="nLogo">
    <span class="lA">A</span><span class="lD">DEAD</span><span class="lM">Media</span>
    <span class="nPulse"></span>
  </a>

  <div class="nLinks">
    <a href="index.html">Home</a>
    <a href="about.html">About</a>
    <a href="portfolio.html">Portfolio</a>
    <div class="nDrop">
      <a href="#">Industries <span class="dArr">▾</span></a>
      <div class="dropMenu">
        <a href="fitness-sports.html"><span class="dEm">🏋️</span>Fitness &amp; Sports</a>
        <a href="jewellery.html" class="actInd"><span class="dEm">💎</span>Jewellery</a>
        <a href="salon-beauty.html"><span class="dEm">💇</span>Salon &amp; Beauty</a>
        <a href="restaurant-food.html"><span class="dEm">🍽️</span>Restaurant &amp; Food</a>
        <a href="real-estate.html"><span class="dEm">🏠</span>Real Estate</a>
        <a href="electronics.html"><span class="dEm">📱</span>Electronics</a>
      </div>
    </div>
    <a href="pricing.html">Pricing</a>
    <a href="blog.html">Blog</a>
    <a href="contact.html">Contact</a>
  </div>

  <div class="nR">
    <a href="tel:+919876543210" class="nTel">+91 98765 43210</a>
    <a href="contact.html" class="nCta">Free Quote</a>
    <button class="burger" id="burgerBtn" aria-label="Menu">
      <b></b><b></b><b></b>
    </button>
  </div>
</nav>

<!-- MOBILE MENU -->
<div class="mMenu" id="mMenu">
  <button class="mmX" id="mmX">✕</button>
  <a href="index.html">Home</a>
  <a href="about.html">About</a>
  <a href="portfolio.html">Portfolio</a>
  <a href="pricing.html">Pricing</a>
  <a href="jewellery.html" style="color:var(--gld)">💎 Jewellery</a>
  <a href="blog.html">Blog</a>
  <a href="contact.html">Contact</a>
  <a href="contact.html" class="mCta">Get a Free Quote</a>
  <div class="mobIndGrp">
    <span class="mobIndLbl">Other Industries</span>
    <a href="fitness-sports.html" style="font-size:1.4rem;font-style:italic;color:var(--muted)">🏋️ Fitness &amp; Sports</a>
    <a href="salon-beauty.html" style="font-size:1.4rem;font-style:italic;color:var(--muted)">💇 Salon &amp; Beauty</a>
    <a href="restaurant-food.html" style="font-size:1.4rem;font-style:italic;color:var(--muted)">🍽️ Restaurant &amp; Food</a>
  </div>
</div>

<!-- ════ HERO ════ -->
<section class="hero">
  <div class="heroBg"></div>
  <div class="heroLine"></div>
  <div class="heroGlow"></div>
  <div class="sparkle">
    <div class="sp"></div><div class="sp"></div><div class="sp"></div>
    <div class="sp"></div><div class="sp"></div><div class="sp"></div>
  </div>

  <!-- LEFT -->
  <div class="heroL rl">
    <div class="eye">
      <span class="eyeBar"></span>
      <span class="eyeTxt">Jewellery &amp; Luxury</span>
      <span class="eyePill">✨ Luxury Production</span>
    </div>

    <h1 class="heroH">
      Every Piece<br>Deserves to
      <em> Sparkle.</em>
      <span class="hl">on every screen.</span>
    </h1>

    <p class="heroDesc">
      Macro close-ups that show every facet, bridal collection reveals,
      gifting reels that sell themselves —
      <strong>we create jewellery videos with the luxury production quality your pieces demand.</strong>
    </p>

    <div class="heroCtas">
      <a href="contact.html" class="btnP">Get Free Strategy Call <div class="btnArr">→</div></a>
      <a href="portfolio.html" class="btnG">▶&ensp;View Our Work</a>
    </div>

    <div class="heroStats">
      <div>
        <div class="stV">8.2M</div>
        <div class="stL">Bridal Reel Views</div>
      </div>
      <div>
        <div class="stV">180%</div>
        <div class="stL">Store Walk-in Growth</div>
      </div>
      <div>
        <div class="stV">5 Days</div>
        <div class="stL">Delivery</div>
      </div>
    </div>
  </div>

  <!-- RIGHT — PHONE CLUSTER -->
  <div class="heroR rr">
    <div class="pWrap">
      <!-- Badge — top left -->
      <div class="pBadge gold" style="top:0;left:0">
        <div class="pBV">8.2M</div>
        <div class="pBL">Bridal reel views</div>
      </div>

      <div class="pCluster">
        <!-- Left phone -->
        <div class="iPhone iSide">
          <div class="iScr bgJw2">
            <div class="iVid">
              <span class="iEm">💍</span>
              <div class="iOv"></div>
              <div class="iInfo">
                <div class="iTag">Rings</div>
                <div class="iTitle">Solitaire Collection</div>
                <div class="iBar"><div class="iFill" style="animation-delay:-1s"></div></div>
              </div>
            </div>
            <div class="iFoot">
              <span class="iViews">1.8M views</span>
              <div class="iPlay">▶</div>
              <span></span>
            </div>
          </div>
        </div>

        <!-- Main phone -->
        <div class="iPhone iMain">
          <div class="iScr bgJw">
            <div class="iVid">
              <div class="iRing"></div>
              <div class="iRing"></div>
              <div class="iRing"></div>
              <span class="iEm">💎</span>
              <div class="iOv"></div>
              <div class="iInfo">
                <div class="iTag">✨ VIRAL · Bridal</div>
                <div class="iTitle">Kundan Bridal Set Reveal</div>
                <div class="iBar"><div class="iFill"></div></div>
              </div>
            </div>
            <div class="iFoot">
              <span class="iViews">8.2M views</span>
              <div class="iPlay">▶</div>
              <span class="iLike">♥ 412k</span>
            </div>
          </div>
        </div>

        <!-- Right phone -->
        <div class="iPhone iSide">
          <div class="iScr bgJw3">
            <div class="iVid">
              <span class="iEm">📿</span>
              <div class="iOv"></div>
              <div class="iInfo">
                <div class="iTag">Casual</div>
                <div class="iTitle">Everyday Gold Edit</div>
                <div class="iBar"><div class="iFill" style="animation-delay:-2.5s"></div></div>
              </div>
            </div>
            <div class="iFoot">
              <span class="iViews">3.4M views</span>
              <div class="iPlay">▶</div>
              <span></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Badge — bottom right -->
      <div class="pBadge" style="bottom:0;right:0">
        <div class="pBV">+180%</div>
        <div class="pBL">Store walk-ins</div>
      </div>
    </div>
  </div>
</section>

<!-- ════ TICKER ════ -->
<div class="ticker" aria-hidden="true">
  <div class="tInner">
    <div class="tItem">Macro Detail Reels<div class="tDot"></div></div>
    <div class="tItem">Bridal Collection Reveals<div class="tDot"></div></div>
    <div class="tItem">Gifting Content<div class="tDot"></div></div>
    <div class="tItem">Styling Lookbooks<div class="tDot"></div></div>
    <div class="tItem">Craftsmanship Stories<div class="tDot"></div></div>
    <div class="tItem">48hr Delivery<div class="tDot"></div></div>
    <div class="tItem">45+ Jewellery Clients<div class="tDot"></div></div>
    <div class="tItem">Luxury Production<div class="tDot"></div></div>
    <div class="tItem">Macro Detail Reels<div class="tDot"></div></div>
    <div class="tItem">Bridal Collection Reveals<div class="tDot"></div></div>
    <div class="tItem">Gifting Content<div class="tDot"></div></div>
    <div class="tItem">Styling Lookbooks<div class="tDot"></div></div>
    <div class="tItem">Craftsmanship Stories<div class="tDot"></div></div>
    <div class="tItem">48hr Delivery<div class="tDot"></div></div>
    <div class="tItem">45+ Jewellery Clients<div class="tDot"></div></div>
    <div class="tItem">Luxury Production<div class="tDot"></div></div>
  </div>
</div>

<!-- ════ STATS BAND ════ -->
<div class="statsBand">
  <div class="sbIn r">
    <div class="sbIt"><div class="sbN">45+</div><div class="sbL">Jewellery Clients</div></div>
    <div class="sbIt"><div class="sbN">8.2M</div><div class="sbL">Record Bridal Reel</div></div>
    <div class="sbIt"><div class="sbN">+180%</div><div class="sbL">Avg Walk-in Growth</div></div>
    <div class="sbIt"><div class="sbN">48hrs</div><div class="sbL">Delivery Turnaround</div></div>
    <div class="sbIt"><div class="sbN">4.9★</div><div class="sbL">Client Rating</div></div>
  </div>
</div>

<!-- ════ DELIVERABLES ════ -->
<section class="dkSec pad">
  <div class="r">
    <div class="secEye"><div class="secEyeLine"></div><div class="secEyeTxt">What You Get</div></div>
    <h2 class="sH">Content Built for<br>the <em>Jewellery</em> Space</h2>
    <p class="sSub">Six proven content formats — each one engineered to stop the scroll, drive DM enquiries, and fill your store with serious buyers.</p>
  </div>
  <div class="delGrid">
    <div class="dCard r">
      <div class="dBgN">01</div>
      <div class="dNo">01 / 06</div>
      <span class="dIco">🔍</span>
      <div class="dTtl">Macro Detail Reels</div>
      <p class="dDesc">Extreme close-up cinematography showcasing every stone, prong setting, and surface finish. Content that makes viewers stop, zoom in, and immediately DM for prices. Our macro lens work is the signature format for luxury jewellery accounts across India.</p>
      <span class="dTag">✨ Highest Engagement</span>
    </div>
    <div class="dCard r d1">
      <div class="dBgN">02</div>
      <div class="dNo">02 / 06</div>
      <span class="dIco">👰</span>
      <div class="dTtl">Bridal Collection Reveals</div>
      <p class="dDesc">Full bridal set presentations shot with wedding-ready styling and professional models. Bridal content peaks before wedding season — we plan, shoot, and release at exactly the right moment so brides find your collection first, not your competitors'.</p>
      <span class="dTag">💍 Seasonal Bestseller</span>
    </div>
    <div class="dCard r d2">
      <div class="dBgN">03</div>
      <div class="dNo">03 / 06</div>
      <span class="dIco">🎁</span>
      <div class="dTtl">Gifting &amp; Occasion Reels</div>
      <p class="dDesc">Valentine's, Diwali, anniversary gifting content with emotional storytelling that converts. Occasion reels drive impulse purchases at exactly the right cultural moment — packaged as a seasonal campaign calendar, planned months in advance.</p>
      <span class="dTag">🎀 Conversion Driver</span>
    </div>
    <div class="dCard r">
      <div class="dBgN">04</div>
      <div class="dNo">04 / 06</div>
      <span class="dIco">👗</span>
      <div class="dTtl">Styling &amp; Lookbooks</div>
      <p class="dDesc">How to wear your pieces — daily, festive, date night, office. Aspirational lookbook content shows buyers exactly how your jewellery fits their real life, dramatically reducing purchase hesitation and increasing average order value.</p>
      <span class="dTag">💫 Aspirational</span>
    </div>
    <div class="dCard r d1">
      <div class="dBgN">05</div>
      <div class="dNo">05 / 06</div>
      <span class="dIco">⚒️</span>
      <div class="dTtl">Craftsmanship Stories</div>
      <p class="dDesc">Behind the bench — the artisan's hands, the polishing, the stone setting, the finishing. Craft content justifies premium pricing, builds deep emotional connection with buyers, and positions your brand above mass-market competitors permanently.</p>
      <span class="dTag">🏆 Premium Positioning</span>
    </div>
    <div class="dCard r d2">
      <div class="dBgN">06</div>
      <div class="dNo">06 / 06</div>
      <span class="dIco">📦</span>
      <div class="dTtl">Monthly Content Package</div>
      <p class="dDesc">8–25 reels per month covering collections, occasions, new arrivals, and craftsmanship. Keeps your feed alive, your DMs filled with serious buyers, and your brand top-of-mind during every gifting and bridal season year-round.</p>
      <span class="dTag">📅 Best Value</span>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ════ PROCESS ════ -->
<section class="sfSec pad">
  <div class="r">
    <div class="secEye"><div class="secEyeLine"></div><div class="secEyeTxt">How It Works</div></div>
    <h2 class="sH">Brief to <em>Beautiful</em><br>in 5 Days</h2>
  </div>
  <div class="procRow r">
    <div class="pStep">
      <div class="psN">01</div>
      <span class="psI">📋</span>
      <div class="psTtl">Strategy Session</div>
      <p class="psTxt">Free 30-min call. We understand your collection, your buyer, your season, and the exact content types most likely to convert your specific jewellery audience on Instagram and YouTube.</p>
    </div>
    <div class="pStep">
      <div class="psN">02</div>
      <span class="psI">🎬</span>
      <div class="psTtl">Luxury Shoot Day</div>
      <p class="psTxt">Our crew arrives with macro lenses, specialist jewellery lighting rigs, velvet boards, and professional models when needed. Every shoot is treated like a luxury editorial, not a product shoot.</p>
    </div>
    <div class="pStep">
      <div class="psN">03</div>
      <span class="psI">✨</span>
      <div class="psTtl">Edit &amp; Deliver</div>
      <p class="psTxt">Colour graded for warmth, gold, and lustre. Captions, hashtags, and audio optimised for maximum reach. Delivered in 48–72 hours with unlimited revisions until every frame is perfect.</p>
    </div>
    <div class="pStep">
      <div class="psN">04</div>
      <span class="psI">📊</span>
      <div class="psTtl">Track &amp; Scale</div>
      <p class="psTxt">Monthly reports on views, saves, DM enquiries, and store visits attributed to content. We adjust strategy every 30 days — doubling down on what's driving actual sales, not just likes.</p>
    </div>
  </div>
</section>

<!-- ════ TESTIMONIALS ════ -->
<section class="dkSec pad">
  <div class="r">
    <div class="secEye"><div class="secEyeLine"></div><div class="secEyeTxt">Client Results</div></div>
    <h2 class="sH">Real Jewellers.<br><em>Real Numbers.</em></h2>
    <p class="sSub">Every result below is verified. These are our clients' actual outcomes from their AdeadMedia campaigns.</p>
  </div>
  <div class="testGrid">
    <div class="tCard r">
      <div class="tQm">"</div>
      <div class="tTop">
        <div class="tAva">👩</div>
        <div>
          <div class="tName">Priya Sharma</div>
          <div class="tBiz">Aurelia Fine Jewellery · Mumbai</div>
        </div>
      </div>
      <div class="tStars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
      <p class="tQ2">"Our reels consistently get 50,000+ views. Customers walk in mentioning specific reels they saw on Instagram. In-store footfall has increased 180% in just three months. The ROI is unlike anything we've tried before."</p>
      <div class="tMets">
        <div><div class="tmV">50K+</div><div class="tmL">Per reel</div></div>
        <div><div class="tmV">+180%</div><div class="tmL">Walk-ins</div></div>
      </div>
    </div>
    <div class="tCard r d1">
      <div class="tQm">"</div>
      <div class="tTop">
        <div class="tAva">💍</div>
        <div>
          <div class="tName">Harish Jain</div>
          <div class="tBiz">Jain Jewellers · Jaipur</div>
        </div>
      </div>
      <div class="tStars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
      <p class="tQ2">"Our bridal reel campaign during wedding season generated ₹80 lakh in orders in one single month. Brides were sharing our reels with their mothers. Bookings poured in from cities we'd never even advertised in before."</p>
      <div class="tMets">
        <div><div class="tmV">₹80L</div><div class="tmL">Bridal orders</div></div>
        <div><div class="tmV">1 Month</div><div class="tmL">Campaign</div></div>
      </div>
    </div>
    <div class="tCard r d2">
      <div class="tQm">"</div>
      <div class="tTop">
        <div class="tAva">💎</div>
        <div>
          <div class="tName">Anita Mehta</div>
          <div class="tBiz">Sparkle &amp; Co. · Delhi</div>
        </div>
      </div>
      <div class="tStars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
      <p class="tQ2">"We launched our online store alongside the content campaign. Within 6 months, 60% of our total sales came directly from social media customers who discovered us through a reel. It completely transformed the shape of our business."</p>
      <div class="tMets">
        <div><div class="tmV">60%</div><div class="tmL">Sales from social</div></div>
        <div><div class="tmV">6 Months</div><div class="tmL">To transform</div></div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ════ FORMATS ════ -->
<section class="sfSec padSm">
  <div class="r">
    <div class="secEye"><div class="secEyeLine"></div><div class="secEyeTxt">Platforms &amp; Formats</div></div>
    <h2 class="sH">Production Styles That<br>Make Jewellery <em>Sell</em></h2>
  </div>
  <div class="fmtGrid r">
    <div class="fCard">
      <span class="fEm">🔭</span>
      <div class="fName">Macro Lens Shoots</div>
      <p class="fSub">Ultra-close stone and setting detail that shows craftsmanship no phone camera ever could</p>
      <span class="fPill">Signature Style</span>
    </div>
    <div class="fCard">
      <span class="fEm">💡</span>
      <div class="fName">Light Play Cinematic</div>
      <p class="fSub">Diamond sparkle, gold gleam, pearl lustre — lit, rigged and shot to absolute perfection</p>
      <span class="fPill">Most Saved</span>
    </div>
    <div class="fCard">
      <span class="fEm">👰</span>
      <div class="fName">Bridal Shoots</div>
      <p class="fSub">Full styled bridal looks with professional models showcasing your complete collection</p>
      <span class="fPill">High Season</span>
    </div>
    <div class="fCard">
      <span class="fEm">🎬</span>
      <div class="fName">Collection Launches</div>
      <p class="fSub">Full reveal campaigns for new collections with launch-day momentum and story arc</p>
      <span class="fPill">Launch Essential</span>
    </div>
  </div>
</section>

<!-- ════ CTA ════ -->
<section class="ctaSec pad">
  <div class="ctaGlow"></div>
  <div class="ctaGrid">
    <div class="rl">
      <div class="secEye"><div class="secEyeLine"></div><div class="secEyeTxt">Ready?</div></div>
      <h2 class="ctaH">Your Jewellery<br>Deserves a <em>Spotlight.</em></h2>
      <p class="ctaP">Every piece you create is a work of art. Let's show it to the world with content production that truly matches the quality, care, and craftsmanship you put into every setting and stone.</p>
    </div>
    <div class="rr">
      <ul class="ctaList">
        <li><span class="ck">✦</span>Free jewellery content strategy consultation — no sales pitch</li>
        <li><span class="ck">✦</span>Macro cinematography specialists on every shoot</li>
        <li><span class="ck">✦</span>Bridal &amp; gifting season campaign planning included</li>
        <li><span class="ck">✦</span>E-commerce content optimisation for product pages</li>
        <li><span class="ck">✦</span>30-day money-back guarantee on all packages</li>
      </ul>
      <div class="ctaBtns">
        <a href="contact.html" class="btnP">Book Free Call <div class="btnArr">→</div></a>
        <a href="pricing.html" class="btnG">See Pricing</a>
      </div>
    </div>
  </div>
</section>

<!-- ════ FOOTER ════ -->
<footer>
  <div class="fGrid">
    <div>
      <a href="index.html" class="fLogo">
        <span class="fLA">A</span><span class="fLD">DEAD</span><span class="fLM">Media</span>
      </a>
      <div class="fTagline">// adeadmedia.in — Killer Content. Dead-On Results.</div>
      <p class="fAbout">India's boldest video marketing studio. Luxury content for jewellery brands that deserve to be seen.</p>
      <div class="fBadge">📍 Mumbai · Delhi · Bangalore · Chennai</div>
    </div>
    <div class="fCol">
      <h5>Company</h5>
      <ul>
        <li><a href="about.html">About Us</a></li>
        <li><a href="portfolio.html">Portfolio</a></li>
        <li><a href="pricing.html">Pricing</a></li>
        <li><a href="blog.html">Blog</a></li>
        <li><a href="careers.html">Careers</a></li>
        <li><a href="contact.html">Contact</a></li>
      </ul>
    </div>
    <div class="fCol">
      <h5>Services</h5>
      <ul>
        <li><a href="instagram-reels.html">Instagram Reels</a></li>
        <li><a href="youtube-shorts.html">YouTube Shorts</a></li>
        <li><a href="brand-films.html">Brand Films</a></li>
        <li><a href="monthly-packages.html">Monthly Packages</a></li>
      </ul>
    </div>
    <div class="fCol">
      <h5>Industries</h5>
      <ul>
        <li><a href="jewellery.html" style="color:var(--gld)">💎 Jewellery</a></li>
        <li><a href="fitness-sports.html">🏋️ Fitness &amp; Sports</a></li>
        <li><a href="salon-beauty.html">💇 Salon &amp; Beauty</a></li>
        <li><a href="restaurant-food.html">🍽️ Restaurant &amp; Food</a></li>
        <li><a href="real-estate.html">🏠 Real Estate</a></li>
      </ul>
    </div>
  </div>
  <div class="fBot">
    <p>© 2024 AdeadMedia.in · All rights reserved</p>
    <div class="fBotL">
      <a href="#">Privacy Policy</a>
      <a href="#">Terms of Service</a>
    </div>
    <p>Made with 💎 in India</p>
  </div>
</footer>

<script>
// ── Cursor
const cD=document.getElementById('cD'),cR=document.getElementById('cR');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cD.style.left=mx+'px';cD.style.top=my+'px'});
setInterval(()=>{rx+=(mx-rx)*.12;ry+=(my-ry)*.12;cR.style.left=rx+'px';cR.style.top=ry+'px'},10);
const hEls=document.querySelectorAll('a,button,.dCard,.tCard,.fCard,.pStep,.sbIt,.why');
hEls.forEach(el=>{
  el.addEventListener('mouseenter',()=>{
    cD.style.transform='translate(-50%,-50%) scale(2.4)';cD.style.background='#fff';
    cR.style.width='50px';cR.style.height='50px';cR.style.borderColor='rgba(212,168,0,.65)';
  });
  el.addEventListener('mouseleave',()=>{
    cD.style.transform='translate(-50%,-50%) scale(1)';cD.style.background='var(--gld)';
    cR.style.width='34px';cR.style.height='34px';cR.style.borderColor='rgba(212,168,0,.5)';
  });
});
if('ontouchstart' in window){cD.style.display='none';cR.style.display='none';document.body.style.cursor='auto'}

// ── Nav scroll
const nav=document.getElementById('nav');
addEventListener('scroll',()=>nav.classList.toggle('sc',scrollY>60),{passive:true});

// ── Mobile menu
const bb=document.getElementById('burgerBtn'),mm=document.getElementById('mMenu'),mx2=document.getElementById('mmX');
function openM(){
  mm.classList.add('open');document.body.style.overflow='hidden';
  const s=bb.querySelectorAll('b');
  s[0].style.cssText='transform:rotate(45deg) translate(5px,5px)';
  s[1].style.cssText='opacity:0';
  s[2].style.cssText='transform:rotate(-45deg) translate(5px,-5px)';
}
function closeM(){
  mm.classList.remove('open');document.body.style.overflow='';
  bb.querySelectorAll('b').forEach(b=>b.style.cssText='');
}
bb.addEventListener('click',openM);
mx2.addEventListener('click',closeM);
mm.querySelectorAll('a').forEach(a=>a.addEventListener('click',closeM));
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeM()});

// ── Scroll reveal
const obs=new IntersectionObserver(es=>es.forEach(e=>{
  if(e.isIntersecting){e.target.classList.add('on');obs.unobserve(e.target)}
}),{threshold:.06,rootMargin:'0px 0px -28px 0px'});
document.querySelectorAll('.r,.rl,.rr').forEach(el=>obs.observe(el));
</script>
</body>
</html>