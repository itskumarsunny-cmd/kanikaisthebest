<body>
<div id="noise"></div>
<div class="grid-bg"></div>
<div class="cur" id="cur"></div>
<div class="cur-o" id="curO"></div>
<div class="cur-text" id="curText">VIEW</div>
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
</style>
<body>
<!-- ═══ NAV ═══ -->
<nav id="nav">
  <a href="" class="nav-logo"><b>AdeAd</b>Media</a>
  <div class="nav-center">
    <a href="company/about">Studio</a>
    <a href="#categories">Services</a>
    <a href="company/portfolio">Work</a>
    <a href="company/pricing">Pricing</a>
    <a href="company/contact-us">Contact</a>
  </div>
  <div class="nav-right">
    <a href="tel:+919876543210" class="nav-contact">+91 88095 75556</a>
    <a href="#contact" class="nav-btn">Start Project</a>
    <div class="hamburger" id="ham">
      <span></span><span></span><span></span>
    </div>
  </div>
</nav>

<!-- Mobile nav -->
<div class="mob-nav" id="mobNav">
  <a href="#about" onclick="closeMob()">Studio</a>
  <a href="#categories" onclick="closeMob()">Services</a>
  <a href="company/portfolio" onclick="closeMob()">Work</a>
  <a href="company/pricing" onclick="closeMob()">Pricing</a>
  <a href="#contact" onclick="closeMob()">Contact</a>
</div>
</body>