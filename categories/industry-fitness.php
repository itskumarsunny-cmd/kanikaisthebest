<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fitness & Sports — AdeadMedia.in</title>
<meta name="description" content="Viral transformation reels, gym tours, workout content — AdeadMedia.in, India's top fitness video marketing agency.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Mulish:ital,wght@0,300;0,400;0,600;0,700;0,800;1,300;1,400&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
:root{
  --black:#070707;--ink:#0E0E0E;--surf:#161616;--card:#1E1E1E;--card2:#242424;
  --line:rgba(255,255,255,.07);--line2:rgba(255,255,255,.12);
  --ora:#FF5C00;--ora2:#FF7A2E;--ora3:#CC4900;
  --ora-bg:rgba(255,92,0,.1);--ora-b:rgba(255,92,0,.22);--ora-bh:rgba(255,92,0,.5);
  --ora-gl:rgba(255,92,0,.3);
  --white:#F8F8F8;--off:#CFCFCF;--muted:#717171;--dim:#3A3A3A;
  --grad:linear-gradient(135deg,#CC4900,#FF5C00,#FF7A2E);
  --gradh:linear-gradient(90deg,#FF5C00,#FF7A2E);
}
html{scroll-behavior:smooth}
body{background:var(--black);color:var(--white);font-family:'Mulish',sans-serif;overflow-x:hidden;cursor:none}
body::before{content:'';position:fixed;inset:0;pointer-events:none;z-index:997;opacity:.035;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='f'%3E%3CfeTurbulence baseFrequency='.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23f)'/%3E%3C/svg%3E")}
body::after{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at center,transparent 35%,rgba(7,7,7,.75)100%);pointer-events:none;z-index:996}

/* CURSOR */
#cD{width:8px;height:8px;background:var(--ora);border-radius:50%;position:fixed;pointer-events:none;z-index:9999;transform:translate(-50%,-50%);transition:transform .12s,background .2s;mix-blend-mode:screen}
#cR{width:36px;height:36px;border:1.5px solid var(--ora-bh);border-radius:50%;position:fixed;pointer-events:none;z-index:9998;transform:translate(-50%,-50%);transition:width .3s,height .3s,border-color .3s}

/* NAV */
nav{position:fixed;top:0;left:0;right:0;z-index:800;height:72px;display:flex;align-items:center;justify-content:space-between;padding:0 5%;transition:background .4s,box-shadow .4s}
nav.sc{background:rgba(7,7,7,.97);box-shadow:0 1px 0 var(--line2)}
.nLogo{font-family:'Anton',sans-serif;font-size:1.55rem;letter-spacing:.04em;text-decoration:none;display:flex;align-items:baseline;gap:1px;flex-shrink:0}
.nLogo .nA{color:var(--white)}.nLogo .nD{color:var(--ora)}.nLogo .nM{color:var(--off)}
.nPulse{display:inline-block;width:6px;height:6px;background:var(--ora);border-radius:50%;margin-left:2px;margin-bottom:2px;animation:pulse 2s infinite;flex-shrink:0}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.25;transform:scale(.45)}}
.nLinks{display:flex;align-items:center;gap:2rem}
.nLinks a{font-size:.68rem;letter-spacing:.14em;text-transform:uppercase;font-weight:700;color:var(--muted);text-decoration:none;transition:color .25s;white-space:nowrap}
.nLinks a:hover,.nLinks a.act{color:var(--white)}
.nLinks a.pAct{color:var(--ora)}
.nR{display:flex;align-items:center;gap:1rem;flex-shrink:0}
.nTel{font-size:.65rem;color:var(--muted);text-decoration:none;font-weight:700;letter-spacing:.05em;transition:color .25s;font-family:'Space Mono',monospace;white-space:nowrap}
.nTel:hover{color:var(--ora)}
.nCta{background:var(--ora);color:var(--black);padding:.58rem 1.4rem;font-size:.66rem;letter-spacing:.14em;text-transform:uppercase;font-weight:800;text-decoration:none;transition:all .3s;white-space:nowrap;position:relative;overflow:hidden}
.nCta::before{content:'';position:absolute;inset:0;background:rgba(255,255,255,.2);transform:translateX(-100%);transition:transform .35s}
.nCta:hover::before{transform:translateX(0)}
.nCta:hover{box-shadow:0 8px 24px var(--ora-gl);transform:translateY(-1px)}
.burger{display:none;flex-direction:column;gap:5px;cursor:pointer;background:none;border:none;padding:5px}
.burger b{width:22px;height:2px;background:var(--off);display:block;transition:all .3s}
.mMenu{display:none;position:fixed;inset:0;background:#070707;z-index:790;flex-direction:column;align-items:center;justify-content:center;gap:1.5rem}
.mMenu.open{display:flex}
.mMenu a{font-family:'Anton',sans-serif;font-size:2.8rem;letter-spacing:.04em;color:var(--muted);text-decoration:none;transition:color .25s;line-height:1}
.mMenu a:hover{color:var(--ora)}
.mMenu .mmCta{font-size:1.1rem!important;letter-spacing:.1em;background:var(--ora);color:var(--black)!important;padding:.9rem 3rem;margin-top:.5rem}
.mmX{position:absolute;top:1.5rem;right:1.5rem;background:none;border:none;color:var(--muted);font-size:1.8rem;cursor:pointer}

/* HERO */
.hero{min-height:100vh;padding-top:72px;display:grid;grid-template-columns:55% 45%;position:relative;overflow:hidden}
.heroBg{position:absolute;right:0;top:0;bottom:0;width:52%;background:var(--surf);clip-path:polygon(12% 0,100% 0,100% 100%,0% 100%);z-index:0}
.heroLine{position:absolute;right:46.5%;top:0;bottom:0;width:3px;background:var(--grad);z-index:1;filter:blur(.4px);box-shadow:0 0 18px var(--ora-gl);transform:skewX(-3deg)}
.heroGlw{position:absolute;width:600px;height:600px;border-radius:50%;background:radial-gradient(circle,rgba(255,92,0,.07) 0%,transparent 70%);top:-100px;right:10%;pointer-events:none;z-index:0;animation:glw 6s ease-in-out infinite}
@keyframes glw{0%,100%{transform:scale(1);opacity:1}50%{transform:scale(1.2);opacity:.6}}
.heroL{padding:5rem 4% 5rem 5%;position:relative;z-index:2;display:flex;flex-direction:column;justify-content:center}
.heroR{padding:5rem 5% 5rem 5%;position:relative;z-index:2;display:flex;flex-direction:column;justify-content:center;align-items:center}
.eye{display:inline-flex;align-items:center;gap:.7rem;margin-bottom:1.4rem;animation:fu .6s ease both}
.eyeDot{width:8px;height:8px;border-radius:50%;background:var(--ora);box-shadow:0 0 10px var(--ora-gl);flex-shrink:0}
.eyeText{font-size:.58rem;letter-spacing:.3em;text-transform:uppercase;color:var(--ora);font-weight:800;font-family:'Space Mono',monospace}
.eyePill{font-size:.5rem;letter-spacing:.12em;text-transform:uppercase;font-weight:800;color:var(--black);background:var(--ora);padding:.2rem .6rem}
.heroH{font-family:'Anton',sans-serif;font-size:clamp(3.2rem,7vw,7rem);line-height:.9;letter-spacing:.02em;text-transform:uppercase;margin-bottom:1.8rem;animation:fu .6s .1s ease both}
.heroH .h1{display:block;color:var(--white)}
.heroH .h2{display:block;color:var(--ora);position:relative;display:inline-block}
.heroH .h2::after{content:'';position:absolute;bottom:-3px;left:0;right:0;height:4px;background:var(--gradh)}
.heroH .h3{display:block;color:transparent;-webkit-text-stroke:2px rgba(255,255,255,.16);letter-spacing:.06em}
.heroSub{font-size:.92rem;color:var(--muted);line-height:1.9;max-width:460px;margin-bottom:2.5rem;animation:fu .6s .2s ease both}
.heroSub strong{color:var(--off);font-weight:700}
.heroCtas{display:flex;align-items:center;gap:1.2rem;flex-wrap:wrap;margin-bottom:3rem;animation:fu .6s .3s ease both}
.btnMain{display:inline-flex;align-items:center;gap:.8rem;background:var(--ora);color:var(--black);padding:1rem 2.2rem;font-size:.72rem;letter-spacing:.16em;text-transform:uppercase;font-weight:800;font-family:'Mulish',sans-serif;text-decoration:none;transition:all .3s;position:relative;overflow:hidden}
.btnMain::before{content:'';position:absolute;inset:0;background:rgba(0,0,0,.15);transform:translateX(-100%);transition:transform .4s}
.btnMain:hover::before{transform:translateX(0)}
.btnMain:hover{transform:translateY(-2px);box-shadow:0 14px 36px var(--ora-gl)}
.arr{width:32px;height:32px;background:rgba(0,0,0,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;transition:transform .3s;flex-shrink:0}
.btnMain:hover .arr{transform:translateX(4px)}
.btnSec{display:inline-flex;align-items:center;gap:.7rem;padding:1rem 1.8rem;font-size:.72rem;letter-spacing:.14em;text-transform:uppercase;font-weight:700;font-family:'Mulish',sans-serif;text-decoration:none;border:1.5px solid var(--line2);color:var(--off);transition:all .3s}
.btnSec:hover{border-color:var(--ora);color:var(--ora)}
.heroStats{display:flex;gap:0;border-top:1px solid var(--line);padding-top:2.5rem;animation:fu .6s .4s ease both;flex-wrap:wrap}
.hs{padding-right:2.5rem;margin-right:2.5rem;border-right:1px solid var(--line)}
.hs:last-child{border-right:none;margin-right:0;padding-right:0}
.hsN{font-family:'Anton',sans-serif;font-size:2.8rem;color:var(--ora);letter-spacing:.02em;line-height:1}
.hsL{font-size:.55rem;letter-spacing:.16em;text-transform:uppercase;color:var(--muted);margin-top:.25rem;font-family:'Space Mono',monospace}
@keyframes fu{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}

/* PHONE */
.pScene{position:relative;width:320px;height:520px}
.pMain,.pBack{position:absolute;background:var(--card);border-radius:32px;overflow:hidden;box-shadow:0 40px 80px rgba(0,0,0,.7);border:1px solid rgba(255,255,255,.08)}
.pMain{width:200px;height:420px;left:60px;top:30px;z-index:3;animation:pf1 5s ease-in-out infinite}
.pBack{width:160px;height:340px;right:0;top:80px;z-index:2;filter:brightness(.45) saturate(.5);animation:pf2 6.5s ease-in-out infinite}
@keyframes pf1{0%,100%{transform:translateY(0) rotate(-.5deg)}50%{transform:translateY(-16px) rotate(.7deg)}}
@keyframes pf2{0%,100%{transform:translateY(-6px) rotate(4deg)}50%{transform:translateY(8px) rotate(5.5deg)}}
.pScreen{width:100%;height:100%;display:flex;flex-direction:column}
.pVid{flex:1;position:relative;display:flex;align-items:center;justify-content:center}
.bg1{background:linear-gradient(160deg,#150a00,#2a1200,#0f0600)}
.bg2{background:linear-gradient(160deg,#0a0500,#1c0c00,#080400)}
.pEm{font-size:3rem;position:relative;z-index:1;filter:drop-shadow(0 0 16px rgba(255,92,0,.4))}
.pOv{position:absolute;inset:0;background:linear-gradient(to top,rgba(7,7,7,.95) 0%,transparent 48%)}
.pInfo{position:absolute;bottom:0;left:0;right:0;padding:.9rem}
.pCat{font-size:.42rem;letter-spacing:.2em;text-transform:uppercase;font-weight:800;color:var(--ora);margin-bottom:.2rem;font-family:'Space Mono',monospace}
.pTitle{font-size:.68rem;font-weight:800;line-height:1.25;color:var(--white)}
.pBar{height:2px;background:rgba(255,255,255,.1);margin-top:.5rem;overflow:hidden}
.pFill{height:100%;background:var(--ora);animation:pbar 3.5s linear infinite}
@keyframes pbar{0%{width:0}100%{width:100%}}
.pFoot{padding:.5rem .75rem;display:flex;align-items:center;justify-content:space-between;background:rgba(0,0,0,.5)}
.pViews{font-size:.44rem;color:var(--muted);font-family:'Space Mono',monospace}
.pPlay{width:20px;height:20px;background:var(--ora);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.5rem;color:var(--black);font-weight:900}
.pLike{font-size:.55rem;color:#FF4757}
.pRing{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);border-radius:50%;border:1px solid var(--ora-b);animation:ring 3s ease-out infinite;z-index:0}
.pRing:nth-child(2){animation-delay:.9s}.pRing:nth-child(3){animation-delay:1.8s}
@keyframes ring{0%{width:60px;height:60px;opacity:.5}100%{width:200px;height:200px;opacity:0}}
.pBadge{position:absolute;z-index:5;padding:.7rem 1rem}
.pBadge.b1{top:-15px;left:0;background:var(--ora);color:var(--black)}
.pBadge.b2{bottom:-20px;right:0;background:var(--card2);border:1px solid var(--line2)}
.bNum{font-family:'Anton',sans-serif;font-size:1.5rem;letter-spacing:.02em;line-height:1}
.bLbl{font-size:.42rem;letter-spacing:.12em;text-transform:uppercase;font-weight:700;margin-top:.15rem;opacity:.7;font-family:'Space Mono',monospace}
.pBadge.b2 .bNum{color:var(--ora)}.pBadge.b2 .bLbl{color:var(--muted)}

/* TICKER */
.ticker{overflow:hidden;background:var(--ora);padding:.7rem 0;position:relative;z-index:10}
.tInner{display:flex;width:max-content;animation:tick 30s linear infinite}
.tItem{display:flex;align-items:center;gap:2rem;padding:0 2rem;white-space:nowrap;font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;font-weight:800;color:rgba(0,0,0,.8);font-family:'Mulish',sans-serif}
.tDot{width:4px;height:4px;background:rgba(0,0,0,.3);border-radius:50%}
@keyframes tick{to{transform:translateX(-50%)}}

/* SECTIONS */
section{position:relative;z-index:5}
.pad{padding:8rem 5%}.padSm{padding:6rem 5%}
.dkSec{background:var(--ink)}.sfSec{background:var(--surf)}
.divv{height:1px;background:var(--line)}
.lbl{display:inline-flex;align-items:center;gap:.75rem;margin-bottom:.75rem}
.lLine{width:24px;height:2px;background:var(--ora);flex-shrink:0}
.lText{font-size:.56rem;letter-spacing:.28em;text-transform:uppercase;color:var(--ora);font-weight:800;font-family:'Space Mono',monospace}
.sH{font-family:'Anton',sans-serif;font-size:clamp(2.2rem,4.5vw,4rem);letter-spacing:.03em;text-transform:uppercase;line-height:.95;margin-bottom:1.2rem}
.sH .hl{color:var(--ora)}
.sH .dm{color:transparent;-webkit-text-stroke:1.5px rgba(255,255,255,.15)}
.sSub{font-size:.9rem;color:var(--muted);line-height:1.9;max-width:520px}

/* STATS BAND */
.sband{background:var(--surf);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.sbandIn{display:flex;justify-content:center}
.sbItem{flex:1;padding:3rem 2rem;text-align:center;border-right:1px solid var(--line);position:relative;overflow:hidden;transition:background .3s}
.sbItem:last-child{border-right:none}
.sbItem:hover{background:rgba(255,92,0,.04)}
.sbItem::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--ora);transform:scaleX(0);transform-origin:center;transition:transform .4s}
.sbItem:hover::after{transform:scaleX(1)}
.sbN{font-family:'Anton',sans-serif;font-size:3rem;color:var(--ora);letter-spacing:.03em;line-height:1}
.sbL{font-size:.56rem;letter-spacing:.16em;text-transform:uppercase;color:var(--muted);margin-top:.35rem;font-family:'Space Mono',monospace}

/* DELIVERABLES */
.delWrap{margin-top:3.5rem;display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:var(--line)}
.dCard{background:var(--ink);padding:2.5rem 2rem;position:relative;overflow:hidden;transition:background .35s}
.dCard:hover{background:var(--surf)}
.dCard::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--ora);transform:scaleX(0);transform-origin:left;transition:transform .45s}
.dCard:hover::after{transform:scaleX(1)}
.dNo{font-family:'Space Mono',monospace;font-size:.5rem;color:var(--dim);letter-spacing:.14em;margin-bottom:1.2rem}
.dIco{font-size:2rem;margin-bottom:1rem;display:block;transition:transform .3s}
.dCard:hover .dIco{transform:scale(1.1) rotate(-6deg)}
.dTtl{font-family:'Anton',sans-serif;font-size:1.35rem;letter-spacing:.04em;text-transform:uppercase;margin-bottom:.7rem;transition:color .3s}
.dCard:hover .dTtl{color:var(--ora)}
.dTxt{font-size:.8rem;color:var(--muted);line-height:1.82}
.dBadge{display:inline-block;margin-top:1.2rem;font-size:.48rem;letter-spacing:.14em;text-transform:uppercase;font-weight:800;padding:.25rem .65rem;background:var(--ora-bg);border:1px solid var(--ora-b);color:var(--ora);font-family:'Space Mono',monospace}
.dBg{position:absolute;bottom:-12px;right:-4px;font-family:'Anton',sans-serif;font-size:7rem;color:rgba(255,92,0,.04);line-height:1;pointer-events:none;letter-spacing:.02em;transition:color .3s}
.dCard:hover .dBg{color:rgba(255,92,0,.09)}

/* PROCESS */
.procRow{display:grid;grid-template-columns:repeat(4,1fr);margin-top:3.5rem;background:var(--line);gap:1px}
.pStep{background:var(--ink);padding:2.5rem 2rem;position:relative;overflow:hidden;transition:background .35s}
.pStep:hover{background:var(--surf)}
.pStep::after{content:'';position:absolute;top:0;left:0;bottom:0;width:2px;background:var(--ora);transform:scaleY(0);transform-origin:top;transition:transform .4s}
.pStep:hover::after{transform:scaleY(1)}
.psN{font-family:'Anton',sans-serif;font-size:3.5rem;color:rgba(255,92,0,.07);letter-spacing:.02em;line-height:1;margin-bottom:.8rem;transition:color .3s}
.pStep:hover .psN{color:rgba(255,92,0,.18)}
.psI{font-size:1.8rem;margin-bottom:.9rem;display:block;transition:transform .3s}
.pStep:hover .psI{transform:scale(1.12) rotate(-5deg)}
.psTtl{font-family:'Anton',sans-serif;font-size:1.15rem;letter-spacing:.04em;text-transform:uppercase;margin-bottom:.6rem;transition:color .3s}
.pStep:hover .psTtl{color:var(--ora)}
.psTxt{font-size:.78rem;color:var(--muted);line-height:1.8}

/* TESTIMONIALS */
.testGrid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;margin-top:3.5rem}
.tCard{background:var(--surf);border:1px solid var(--line);padding:2.2rem;position:relative;overflow:hidden;transition:all .35s}
.tCard:hover{border-color:rgba(255,92,0,.3);transform:translateY(-5px)}
.tCard::before{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--ora);transform:scaleX(0);transform-origin:left;transition:transform .45s}
.tCard:hover::before{transform:scaleX(1)}
.tQ{position:absolute;top:.5rem;right:1.2rem;font-family:'Anton',sans-serif;font-size:5rem;color:rgba(255,92,0,.06);line-height:1;letter-spacing:.02em}
.tStars{color:var(--ora);font-size:.7rem;letter-spacing:.1em;margin-bottom:1rem}
.tTxt{font-size:.9rem;color:var(--off);line-height:1.85;margin-bottom:1.8rem;font-style:italic;font-weight:300;position:relative;z-index:1}
.tFoot{display:flex;align-items:center;gap:.9rem;padding-top:1.4rem;border-top:1px solid var(--line);position:relative;z-index:1}
.tAva{width:42px;height:42px;border-radius:50%;background:var(--card);border:1.5px solid var(--line2);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0}
.tName{font-size:.88rem;font-weight:800;line-height:1.2}
.tBiz{font-size:.58rem;color:var(--ora);font-weight:700;margin-top:.12rem;font-family:'Space Mono',monospace}
.tRes{margin-left:auto;text-align:right}
.tRV{font-family:'Anton',sans-serif;font-size:1.7rem;color:var(--ora);letter-spacing:.03em;line-height:1}
.tRL{font-size:.46rem;letter-spacing:.14em;text-transform:uppercase;color:var(--muted);font-family:'Space Mono',monospace}

/* FORMATS */
.fmtGrid{display:grid;grid-template-columns:repeat(4,1fr);margin-top:3.5rem;gap:1px;background:var(--line)}
.fCard{background:var(--surf);padding:2rem 1.6rem;text-align:center;transition:all .35s;position:relative;overflow:hidden}
.fCard:hover{background:var(--card);transform:translateY(-4px);z-index:2}
.fCard::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--ora);transform:scaleX(0);transform-origin:center;transition:transform .4s}
.fCard:hover::after{transform:scaleX(1)}
.fEm{font-size:2rem;display:block;margin-bottom:.9rem;transition:transform .3s;filter:drop-shadow(0 0 8px rgba(255,92,0,.2))}
.fCard:hover .fEm{transform:scale(1.15) rotate(-6deg)}
.fName{font-family:'Anton',sans-serif;font-size:1.1rem;letter-spacing:.04em;text-transform:uppercase;margin-bottom:.5rem;transition:color .3s}
.fCard:hover .fName{color:var(--ora)}
.fSub{font-size:.75rem;color:var(--muted);line-height:1.65}
.fPill{display:inline-block;margin-top:.9rem;font-size:.46rem;letter-spacing:.12em;text-transform:uppercase;font-weight:800;padding:.25rem .65rem;background:var(--ora-bg);border:1px solid var(--ora-b);color:var(--ora);font-family:'Space Mono',monospace}

/* CTA */
.ctaSec{position:relative;overflow:hidden;background:var(--ink)}
.ctaGlw{position:absolute;inset:0;background:radial-gradient(ellipse at 30% center,rgba(255,92,0,.06) 0%,transparent 65%);pointer-events:none}
.ctaGrid{display:grid;grid-template-columns:1fr 1fr;gap:6rem;align-items:center;position:relative;z-index:2}
.ctaH{font-family:'Anton',sans-serif;font-size:clamp(2.2rem,4vw,3.8rem);letter-spacing:.03em;text-transform:uppercase;line-height:.95;margin-bottom:1.2rem}
.ctaH .hl{color:var(--ora)}
.ctaP{font-size:.9rem;color:var(--muted);line-height:1.95}
.ctaList{list-style:none;display:flex;flex-direction:column;gap:.85rem;margin-bottom:2rem}
.ctaList li{display:flex;align-items:flex-start;gap:.9rem;font-size:.85rem;line-height:1.4}
.ck{flex-shrink:0;width:20px;height:20px;background:var(--ora-bg);border:1px solid var(--ora-b);display:inline-flex;align-items:center;justify-content:center;font-size:.55rem;color:var(--ora);margin-top:.05rem}
.ctaBtns{display:flex;gap:1rem;flex-wrap:wrap}

/* FOOTER */
footer{background:var(--ink);border-top:1px solid var(--line);padding:5rem 5% 2.5rem}
.fGrid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:4rem;padding-bottom:3.5rem;border-bottom:1px solid var(--line)}
.fLogo{font-family:'Anton',sans-serif;font-size:1.6rem;letter-spacing:.04em;display:flex;align-items:baseline;gap:1px;margin-bottom:.35rem}
.fLogo .fA{color:var(--white)}.fLogo .fD{color:var(--ora)}.fLogo .fM{color:var(--muted)}
.fTagline{font-size:.58rem;letter-spacing:.12em;color:var(--muted);font-family:'Space Mono',monospace;margin-bottom:1.2rem;text-transform:uppercase}
.fAbout{font-size:.82rem;color:var(--muted);line-height:1.8;max-width:240px;margin-bottom:1.5rem}
.fBadge{display:inline-flex;align-items:center;gap:.5rem;padding:.4rem .9rem;border:1px solid var(--line2);font-size:.56rem;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);font-family:'Space Mono',monospace}
.fCol h5{font-size:.56rem;letter-spacing:.22em;text-transform:uppercase;color:var(--ora);font-weight:800;margin-bottom:1.5rem;font-family:'Space Mono',monospace}
.fCol ul{list-style:none;display:flex;flex-direction:column;gap:.85rem}
.fCol ul a{font-size:.82rem;color:var(--muted);text-decoration:none;transition:color .25s;display:flex;align-items:center;gap:.6rem}
.fCol ul a::before{content:'';width:6px;height:1.5px;background:var(--dim);transition:all .25s;flex-shrink:0}
.fCol ul a:hover{color:var(--white)}
.fCol ul a:hover::before{width:12px;background:var(--ora)}
.fBot{display:flex;justify-content:space-between;align-items:center;padding-top:2rem;flex-wrap:wrap;gap:1rem}
.fBot p,.fBot a{font-size:.68rem;color:var(--muted);text-decoration:none;transition:color .25s}
.fBot a:hover{color:var(--ora)}
.fBotL{display:flex;gap:1.5rem}

/* SCROLL REVEAL */
.rv{opacity:0;transform:translateY(40px);transition:opacity .8s cubic-bezier(.22,1,.36,1),transform .8s cubic-bezier(.22,1,.36,1)}
.rvl{opacity:0;transform:translateX(-40px);transition:opacity .8s cubic-bezier(.22,1,.36,1),transform .8s cubic-bezier(.22,1,.36,1)}
.rvr{opacity:0;transform:translateX(40px);transition:opacity .8s cubic-bezier(.22,1,.36,1),transform .8s cubic-bezier(.22,1,.36,1)}
.rv.on,.rvl.on,.rvr.on{opacity:1;transform:none}
.d1{transition-delay:.1s}.d2{transition-delay:.2s}.d3{transition-delay:.3s}.d4{transition-delay:.4s}

/* ─── RESPONSIVE ─── */
@media(max-width:1280px){
  .heroH{font-size:clamp(3rem,6.5vw,6rem)}
  .heroBg{width:50%}
  .heroLine{right:48.5%}
  .delWrap{grid-template-columns:repeat(3,1fr)}
  .fGrid{grid-template-columns:1fr 1fr;gap:3rem}
  footer,.pad,.padSm{padding-left:4%;padding-right:4%}
}
@media(max-width:1080px){
  .hero{grid-template-columns:1fr;min-height:auto}
  .heroBg{clip-path:none;width:100%;height:40%;top:auto;bottom:0;left:0;right:0}
  .heroLine{display:none}
  .heroL{padding:5rem 5% 3rem;text-align:center;align-items:center}
  .heroSub{max-width:100%}
  .heroCtas{justify-content:center}
  .heroStats{justify-content:center}
  .heroR{padding:0 5% 5rem}
  .ctaGrid{grid-template-columns:1fr;gap:3rem}
  .procRow{grid-template-columns:repeat(2,1fr)}
  .testGrid{grid-template-columns:repeat(2,1fr)}
  .fGrid{grid-template-columns:1fr 1fr}
}
@media(max-width:900px){
  .nLinks,.nTel,.nCta{display:none}
  .burger{display:flex}
  nav,nav.sc{padding:0 4%}
  .delWrap{grid-template-columns:repeat(2,1fr)}
  .fmtGrid{grid-template-columns:repeat(2,1fr)}
  .sbandIn{flex-wrap:wrap}
  .sbItem{flex:1 1 50%;border-bottom:1px solid var(--line)}
  .fGrid{grid-template-columns:1fr}
  footer{padding:3.5rem 5% 2rem}
  .pad{padding:6rem 4%}.padSm{padding:4.5rem 4%}
}
@media(max-width:768px){
  .testGrid{grid-template-columns:1fr}
  .procRow{grid-template-columns:1fr;gap:0;background:none}
  .pStep{border-bottom:1px solid var(--line)}
  .pStep:last-child{border-bottom:none}
  .heroCtas,.ctaBtns{flex-direction:column;align-items:center}
  .btnMain,.btnSec{width:100%;max-width:300px;justify-content:center}
  .heroStats{flex-wrap:wrap}
  .hs{padding:0 2rem 1.5rem;margin:0 0 1.5rem 0;border-right:none;border-bottom:1px solid var(--line);width:50%}
  .hs:nth-child(odd){border-right:1px solid var(--line)}
  .hs:nth-last-child(-n+2){border-bottom:none;padding-bottom:0;margin-bottom:0}
  .fBotL{display:none}
}
@media(max-width:600px){
  nav{height:60px}
  .hero{padding-top:60px}
  .heroL{padding:4rem 5% 2.5rem}
  .heroR{padding:0 5% 4rem}
  .pScene{width:260px;height:430px}
  .pMain{width:168px;height:355px;left:46px}
  .pBack{width:130px;height:280px}
  .pBadge{display:none}
  .delWrap{grid-template-columns:1fr}
  .fmtGrid{grid-template-columns:1fr 1fr}
  .pad{padding:5rem 5%}.padSm{padding:4rem 5%}
  .sbItem{flex:1 1 50%}
  .tCard{padding:1.8rem 1.4rem}
  .sH{font-size:clamp(2rem,8vw,2.8rem)}
}
@media(max-width:480px){
  .heroH{font-size:clamp(2.6rem,12vw,3.5rem)}
  .nLogo{font-size:1.25rem}
  .pBack{display:none}
  .pMain{left:50%;transform:translateX(-50%);animation:pfMob 5s ease-in-out infinite}
  @keyframes pfMob{0%,100%{transform:translateX(-50%) translateY(0)}50%{transform:translateX(-50%) translateY(-14px)}}
  .pScene{width:220px;height:400px}
  .fmtGrid{grid-template-columns:1fr}
  .sbItem{flex:1 1 100%}
  .pad{padding:4rem 5%}
  footer{padding:3rem 5% 2rem}
}
@media(max-width:360px){
  .heroH{font-size:clamp(2.2rem,13vw,3rem)}
  .pad{padding:3.5rem 4%}
}
</style>
</head>
<body>
<div id="cD"></div>
<div id="cR"></div>

<!-- NAV -->
<nav id="nav">
  <a href="index.html" class="nLogo">
    <span class="nA">A</span><span class="nD">DEAD</span><span class="nM">MEDIA</span>
    <span class="nPulse"></span>
  </a>
  <div class="nLinks">
    <a href="index.html">Home</a>
    <a href="about.html">About</a>
    <a href="portfolio.html">Portfolio</a>
    <a href="pricing.html">Pricing</a>
    <a href="fitness-sports.html" class="pAct">Fitness &amp; Sports</a>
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
<div class="mMenu" id="mMenu">
  <button class="mmX" id="mmX">✕</button>
  <a href="index.html">Home</a>
  <a href="about.html">About</a>
  <a href="portfolio.html">Portfolio</a>
  <a href="pricing.html">Pricing</a>
  <a href="fitness-sports.html" style="color:var(--ora)">Fitness &amp; Sports</a>
  <a href="blog.html">Blog</a>
  <a href="contact.html">Contact</a>
  <a href="contact.html" class="mmCta">Get a Free Quote</a>
</div>

<!-- HERO -->
<section class="hero">
  <div class="heroBg"></div>
  <div class="heroLine"></div>
  <div class="heroGlw"></div>

  <div class="heroL">
    <div class="eye">
      <span class="eyeDot"></span>
      <span class="eyeText">Fitness &amp; Sports</span>
      <span class="eyePill">🔥 Highest Viral Rate</span>
    </div>
    <h1 class="heroH">
      <span class="h1">Content That</span>
      <span class="h2">Motivates</span>
      <span class="h3">&amp; CONVERTS</span>
    </h1>
    <p class="heroSub">Transformation stories, gym tours, workout reels — <strong>fitness is social media's most powerful niche.</strong> We don't just make videos. We pack your gym with members.</p>
    <div class="heroCtas">
      <a href="contact.html" class="btnMain">Get Free Strategy Call <div class="arr">→</div></a>
      <a href="portfolio.html" class="btnSec">▶&ensp;View Our Work</a>
    </div>
    <div class="heroStats">
      <div class="hs"><div class="hsN">11M</div><div class="hsL">Views / Reel</div></div>
      <div class="hs"><div class="hsN">220%</div><div class="hsL">Avg Member Growth</div></div>
      <div class="hs"><div class="hsN">5 Days</div><div class="hsL">Delivery</div></div>
    </div>
  </div>

  <div class="heroR">
    <div class="pScene">
      <div class="pBadge b1"><div class="bNum">11M</div><div class="bLbl">Single reel views</div></div>
      <div class="pBack">
        <div class="pScreen bg2">
          <div class="pVid">
            <span class="pEm">🏃</span>
            <div class="pOv"></div>
            <div class="pInfo">
              <div class="pCat">Running</div>
              <div class="pTitle">5K Training Plan</div>
              <div class="pBar"><div class="pFill" style="animation-delay:-1.2s"></div></div>
            </div>
          </div>
          <div class="pFoot"><span class="pViews">1.5M views</span><div class="pPlay">▶</div></div>
        </div>
      </div>
      <div class="pMain">
        <div class="pScreen bg1">
          <div class="pVid">
            <div class="pRing"></div><div class="pRing"></div><div class="pRing"></div>
            <span class="pEm">🏆</span>
            <div class="pOv"></div>
            <div class="pInfo">
              <div class="pCat">🔴 VIRAL · Transformation</div>
              <div class="pTitle">90-Day Body Transformation</div>
              <div class="pBar"><div class="pFill"></div></div>
            </div>
          </div>
          <div class="pFoot"><span class="pViews">11.2M views</span><div class="pPlay">▶</div><span class="pLike">♥ 892k</span></div>
        </div>
      </div>
      <div class="pBadge b2"><div class="bNum">+220%</div><div class="bLbl">New memberships</div></div>
    </div>
  </div>
</section>

<!-- TICKER -->
<div class="ticker">
  <div class="tInner">
    <div class="tItem">Transformation Reels<div class="tDot"></div></div>
    <div class="tItem">Workout Content<div class="tDot"></div></div>
    <div class="tItem">Gym Tours<div class="tDot"></div></div>
    <div class="tItem">Community Reels<div class="tDot"></div></div>
    <div class="tItem">Education Shorts<div class="tDot"></div></div>
    <div class="tItem">48hr Delivery<div class="tDot"></div></div>
    <div class="tItem">120+ Fitness Clients<div class="tDot"></div></div>
    <div class="tItem">Viral Fitness Content<div class="tDot"></div></div>
    <div class="tItem">Transformation Reels<div class="tDot"></div></div>
    <div class="tItem">Workout Content<div class="tDot"></div></div>
    <div class="tItem">Gym Tours<div class="tDot"></div></div>
    <div class="tItem">Community Reels<div class="tDot"></div></div>
    <div class="tItem">Education Shorts<div class="tDot"></div></div>
    <div class="tItem">48hr Delivery<div class="tDot"></div></div>
    <div class="tItem">120+ Fitness Clients<div class="tDot"></div></div>
    <div class="tItem">Viral Fitness Content<div class="tDot"></div></div>
  </div>
</div>

<!-- STATS BAND -->
<div class="sband">
  <div class="sbandIn rv">
    <div class="sbItem"><div class="sbN">120+</div><div class="sbL">Fitness Clients</div></div>
    <div class="sbItem"><div class="sbN">11M</div><div class="sbL">Record Single Reel</div></div>
    <div class="sbItem"><div class="sbN">+220%</div><div class="sbL">Avg Membership Growth</div></div>
    <div class="sbItem"><div class="sbN">48hrs</div><div class="sbL">Delivery Turnaround</div></div>
    <div class="sbItem"><div class="sbN">4.9★</div><div class="sbL">Client Rating</div></div>
  </div>
</div>

<!-- DELIVERABLES -->
<section class="dkSec pad">
  <div class="rv">
    <div class="lbl"><div class="lLine"></div><div class="lText">What You Get</div></div>
    <h2 class="sH">Content Built for the<br><span class="hl">Fitness Space</span></h2>
    <p class="sSub">Six proven formats. Every one engineered to grow memberships, followers, and revenue.</p>
  </div>
  <div class="delWrap rv">
    <div class="dCard"><div class="dBg">01</div><div class="dNo">01 / 06</div><span class="dIco">💪</span><div class="dTtl">Transformation Reels</div><p class="dTxt">Before-and-after journey content with your real members. The highest-converting format in fitness — one great reel can add 100+ new members. Consistently the most viral content type across all fitness accounts.</p><div class="dBadge">⚡ Highest Viral Rate</div></div>
    <div class="dCard"><div class="dBg">02</div><div class="dNo">02 / 06</div><span class="dIco">🏋️</span><div class="dTtl">Workout Reels</div><p class="dTxt">High-energy, music-driven clips showcasing your training style, equipment, and coaching. These reels attract your ideal client before they walk through the door — and pre-sell your methodology to a warmed-up audience.</p><div class="dBadge">🎯 Audience Magnet</div></div>
    <div class="dCard"><div class="dBg">03</div><div class="dNo">03 / 06</div><span class="dIco">🏟️</span><div class="dTtl">Gym Facility Tours</div><p class="dTxt">Cinematic walk-throughs of your gym floor, equipment, and community energy. A great facility tour builds desire before the first visit and converts viewers into trial members within days of going live.</p><div class="dBadge">🔄 Conversion Driver</div></div>
    <div class="dCard"><div class="dBg">04</div><div class="dNo">04 / 06</div><span class="dIco">🧠</span><div class="dTtl">Education Content</div><p class="dTxt">Workout tips, nutrition, form corrections, myth-busting. Educational content builds deep trust, positions your coaches as city-wide experts, and grows an audience of future long-term members across YouTube and Instagram.</p><div class="dBadge">📚 Authority Building</div></div>
    <div class="dCard"><div class="dBg">05</div><div class="dNo">05 / 06</div><span class="dIco">🎽</span><div class="dTtl">Community Reels</div><p class="dTxt">Group classes, milestones, challenges, events. Fitness community content has the highest share rate of any category. Your members become brand ambassadors. New joiners say they wanted to be "part of that community."</p><div class="dBadge">🔗 Most Shared</div></div>
    <div class="dCard"><div class="dBg">06</div><div class="dNo">06 / 06</div><span class="dIco">📆</span><div class="dTtl">Monthly Package</div><p class="dTxt">8–25 reels per month covering all formats. Timed to seasonal peaks — New Year, summer shred, festive recovery — when fitness intent is highest. One retainer, a complete content engine, no stress.</p><div class="dBadge">📅 Seasonal Power</div></div>
  </div>
</section>

<div class="divv"></div>

<!-- PROCESS -->
<section class="sfSec pad">
  <div class="rv">
    <div class="lbl"><div class="lLine"></div><div class="lText">How It Works</div></div>
    <h2 class="sH">Brief to Viral<br><span class="hl">in 5 Days</span></h2>
  </div>
  <div class="procRow rv">
    <div class="pStep"><div class="psN">01</div><span class="psI">📋</span><div class="psTtl">Strategy Brief</div><p class="psTxt">Free 30-min call. We map your goals, audience, and the exact content formats most likely to grow your specific gym — CrossFit, yoga, HIIT, or traditional.</p></div>
    <div class="pStep"><div class="psN">02</div><span class="psI">🎬</span><div class="psTtl">Shoot Day</div><p class="psTxt">Our crew arrives with full professional setup — lighting, camera rigs, directing your members and coaches. Zero disruption to your gym operations.</p></div>
    <div class="pStep"><div class="psN">03</div><span class="psI">✂️</span><div class="psTtl">Edit & Deliver</div><p class="psTxt">Colour graded, sound designed, captioned, and hashtag-optimised. Delivered in 48–72 hours. Unlimited revisions until you're completely happy.</p></div>
    <div class="pStep"><div class="psN">04</div><span class="psI">📊</span><div class="psTtl">Track & Scale</div><p class="psTxt">Monthly analytics reports tracking views, followers, saves, and membership enquiries. Strategy adjusted every 30 days based on exactly what's working.</p></div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="dkSec pad">
  <div class="rv">
    <div class="lbl"><div class="lLine"></div><div class="lText">Client Results</div></div>
    <h2 class="sH">Real Gyms.<br><span class="hl">Real Numbers.</span></h2>
    <p class="sSub">Every result below is verified. These are our clients' actual outcomes.</p>
  </div>
  <div class="testGrid">
    <div class="tCard rv">
      <div class="tQ">"</div>
      <div class="tStars">★★★★★</div>
      <p class="tTxt">"Our 90-day transformation reel hit 11 million views. We added 120 new memberships in a single month. The PT waiting list went from zero to 3 months long. I didn't believe social media could do this."</p>
      <div class="tFoot"><div class="tAva">🏋️</div><div><div class="tName">Vikram Singh</div><div class="tBiz">IronCore Gym · Delhi</div></div><div class="tRes"><div class="tRV">120</div><div class="tRL">New members/mo</div></div></div>
    </div>
    <div class="tCard rv d1">
      <div class="tQ">"</div>
      <div class="tStars">★★★★★</div>
      <p class="tTxt">"My morning flow reels built a 12,000-follower audience in 4 months. I launched an online course and sold out 200 spots in 48 hours. AdeadMedia completely changed the direction of my business."</p>
      <div class="tFoot"><div class="tAva">🧘</div><div><div class="tName">Kavita Rao</div><div class="tBiz">Serene Yoga · Hyderabad</div></div><div class="tRes"><div class="tRV">12K</div><div class="tRL">Followers in 4mo</div></div></div>
    </div>
    <div class="tCard rv d2">
      <div class="tQ">"</div>
      <div class="tStars">★★★★★</div>
      <p class="tTxt">"Community reels completely transformed our gym culture. New joiners say they chose us because they wanted to be part of that community they saw on Instagram. Member retention is up 45%."</p>
      <div class="tFoot"><div class="tAva">⚡</div><div><div class="tName">Rohit Malhotra</div><div class="tBiz">Elite CrossFit · Mumbai</div></div><div class="tRes"><div class="tRV">+45%</div><div class="tRL">Retention rate</div></div></div>
    </div>
  </div>
</section>

<div class="divv"></div>

<!-- FORMATS -->
<section class="sfSec padSm">
  <div class="rv">
    <div class="lbl"><div class="lLine"></div><div class="lText">Platforms & Formats</div></div>
    <h2 class="sH">Built to Perform<br><span class="hl">Everywhere</span></h2>
  </div>
  <div class="fmtGrid rv">
    <div class="fCard"><span class="fEm">💥</span><div class="fName">Transformation Reels</div><p class="fSub">Before & after content — the #1 viral fitness format on Instagram</p><span class="fPill">Highest Viral</span></div>
    <div class="fCard"><span class="fEm">🔥</span><div class="fName">Workout Clips</div><p class="fSub">High-energy training footage cut to trending audio for daily feed performance</p><span class="fPill">Daily Content</span></div>
    <div class="fCard"><span class="fEm">📚</span><div class="fName">Education Shorts</div><p class="fSub">Tips, form corrections, myth-busting — builds coach authority across platforms</p><span class="fPill">Authority</span></div>
    <div class="fCard"><span class="fEm">🎉</span><div class="fName">Community Reels</div><p class="fSub">Group energy, milestones, events — content your members actually share</p><span class="fPill">Most Shared</span></div>
  </div>
</section>

<!-- CTA -->
<section class="ctaSec pad">
  <div class="ctaGlw"></div>
  <div class="ctaGrid">
    <div class="rvl">
      <div class="lbl"><div class="lLine"></div><div class="lText">Ready?</div></div>
      <h2 class="ctaH">Fill Your Gym<br>with <span class="hl">Social Power.</span></h2>
      <p class="ctaP">Your members' transformations are the most powerful marketing tool you own. Let us capture those stories and turn every viewer into a lifetime member.</p>
    </div>
    <div class="rvr">
      <ul class="ctaList">
        <li><span class="ck">✓</span> Free fitness content strategy session — no sales pitch</li>
        <li><span class="ck">✓</span> First transformation reel in your very first week</li>
        <li><span class="ck">✓</span> Seasonal campaign planning — Jan, June, festive</li>
        <li><span class="ck">✓</span> Multi-location packages with volume pricing</li>
        <li><span class="ck">✓</span> 30-day money-back guarantee on all packages</li>
      </ul>
      <div class="ctaBtns">
        <a href="contact.html" class="btnMain">Book Free Call <div class="arr">→</div></a>
        <a href="pricing.html" class="btnSec">See Pricing</a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="fGrid">
    <div>
      <div class="fLogo"><span class="fA">A</span><span class="fD">DEAD</span><span class="fM">MEDIA</span></div>
      <div class="fTagline">// adeadmedia.in</div>
      <p class="fAbout">India's boldest video marketing studio. Killer content for fitness businesses that refuse to be average.</p>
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
        <li><a href="fitness-sports.html" style="color:var(--ora)">Fitness & Sports</a></li>
        <li><a href="salon-beauty.html">Salon & Beauty</a></li>
        <li><a href="restaurant-food.html">Restaurant & Food</a></li>
        <li><a href="jewellery.html">Jewellery</a></li>
        <li><a href="real-estate.html">Real Estate</a></li>
      </ul>
    </div>
  </div>
  <div class="fBot">
    <p>© 2024 AdeadMedia.in · All rights reserved</p>
    <div class="fBotL"><a href="#">Privacy Policy</a><a href="#">Terms of Service</a></div>
    <p>Made with 💪 in India</p>
  </div>
</footer>

<script>
// Cursor
const cd=document.getElementById('cD'),cr=document.getElementById('cR');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cd.style.left=mx+'px';cd.style.top=my+'px'});
setInterval(()=>{rx+=(mx-rx)*.13;ry+=(my-ry)*.13;cr.style.left=rx+'px';cr.style.top=ry+'px'},10);
document.querySelectorAll('a,button,.dCard,.tCard,.fCard,.pStep,.sbItem').forEach(el=>{
  el.addEventListener('mouseenter',()=>{cd.style.transform='translate(-50%,-50%) scale(2.5)';cd.style.background='#fff';cr.style.width='52px';cr.style.height='52px';cr.style.borderColor='rgba(255,92,0,.7)'});
  el.addEventListener('mouseleave',()=>{cd.style.transform='translate(-50%,-50%) scale(1)';cd.style.background='var(--ora)';cr.style.width='36px';cr.style.height='36px';cr.style.borderColor='var(--ora-bh)'});
});
if('ontouchstart' in window){cd.style.display='none';cr.style.display='none';document.body.style.cursor='auto'}

// Nav scroll
const nav=document.getElementById('nav');
addEventListener('scroll',()=>nav.classList.toggle('sc',scrollY>60),{passive:true});

// Mobile menu
const bb=document.getElementById('burgerBtn'),mm=document.getElementById('mMenu'),mx2=document.getElementById('mmX');
function openM(){mm.classList.add('open');document.body.style.overflow='hidden';const s=bb.querySelectorAll('b');s[0].style.cssText='transform:rotate(45deg) translate(5px,5px)';s[1].style.cssText='opacity:0';s[2].style.cssText='transform:rotate(-45deg) translate(5px,-5px)'}
function closeM(){mm.classList.remove('open');document.body.style.overflow='';bb.querySelectorAll('b').forEach(b=>b.style.cssText='')}
bb.addEventListener('click',openM);mx2.addEventListener('click',closeM);
mm.querySelectorAll('a').forEach(a=>a.addEventListener('click',closeM));
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeM()});

// Scroll reveal
const obs=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('on');obs.unobserve(e.target)}}),{threshold:.06,rootMargin:'0px 0px -30px 0px'});
document.querySelectorAll('.rv,.rvl,.rvr').forEach(el=>obs.observe(el));
</script>
</body>
</html>