<style> /* ─── FOOTER ─── */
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
</style>

<!-- ═══ FOOTER ═══ -->
<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <div class="footer-brand-logo"><b>FRAME</b>UP</div>
      <p>India's leading short-form video studio creating viral Reels and Shorts for businesses in every industry.</p>
      <div class="footer-brand-note">Est. 2021 · Mumbai, India</div>
    </div>
    <div class="footer-col">
      <h5>Services</h5>
      <ul>
        <li><a href="services\instagram-reels">Instagram Reels</a></li>
        <li><a href="services\youtube-shorts">YouTube Shorts</a></li>
        <li><a href="#">TikTok Videos</a></li>
        <li><a href="services\brand-films">Brand Films</a></li>
        <li><a href="#">Monthly Packages</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h5>Industries</h5>
      <ul>
        <li><a href="categories\industry-jewellery">Restaurants & Cafés</a></li>
        <li><a href="categories\industry-salons">Salons & Beauty</a></li>
        <li><a href="categories\industry-realestate">Real Estate</a></li>
        <li><a href="categories\industry-jewellery">Jewellery</a></li>
        <li><a href="categories\industry-fitness">Fitness & Sports</a></li>
        <li><a href="#">All Industries →</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h5>Company</h5>
      <ul>
        <li><a href="#">About Us</a></li>
        <li><a href="#">Portfolio</a></li>
        <li><a href="#">Pricing</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Careers</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2024 FrameUp Studio. All rights reserved.</p>
    <span>Crafting viral content that grows real businesses.</span>
  </div>
</footer>