<!-- ======================= FOOTER (AstroGuide style) ======================= -->
<footer class="astro-footer">
  <div class="af-wrap">

    <!-- Col 1: Contact -->
    <div class="af-col">
      <h3 class="af-head">Contact</h3>
      <ul class="af-contact">
        <li>
          <span class="af-ico">📍</span>
          2/1379 Centre Rd, Clayton VIC 3168, Australia
        </li>
        <li>
          <span class="af-ico">📞</span>
          +61 437 603 882
        </li>
        <li>
          <span class="af-ico">✉️</span>
          vinayvarma263@gmail.com
        </li>
      </ul>
    </div>

    <!-- Col 2: Quick Links -->
    <div class="af-col">
      <h3 class="af-head">Quick Links</h3>
      <ul class="af-list">
        <li><a href="index.php">Home</a></li>
        <li><a href="about-us.php">About Us</a></li>
        <li><a href="contact-us.php">Contact Us</a></li>
        <li><a href="legal.php">Terms & Conditions</a></li>
        <li><a href="blog.php">Blog</a></li>
      </ul>
    </div>

    <!-- Col 3: Services -->
    <div class="af-col">
      <h3 class="af-head">Our Services</h3>
      <ul class="af-list">
        <li><a href="palm-reading.php">Palm Reading</a></li>
        <li><a href="black-magic.php">Black Magic Expert</a></li>
        <li><a href="love-problem.php">Love Problem</a></li>
        <li><a href="spiritual-healing.php">Spiritual Healing</a></li>
        <li><a href="negative-energy.php">Negative Energy Removal</a></li>
      </ul>
    </div>

  </div>

  <div class="af-divider"></div>

  <div class="af-copy">
    © 2025 AstroGuide – All Rights Reserved |
    <a href="legal.php">Terms & Conditions</a>
  </div>
</footer>

<!-- ================= FLOATING CALL & WHATSAPP ================= -->
<div class="floating-actions">
  <a href="tel:+61437603882" class="float-btn call-btn" aria-label="Call Pandit Balaji">📞</a>
  <a href="https://wa.me/61437603882"
     target="_blank"
     class="float-btn whatsapp-btn"
     aria-label="Chat on WhatsApp">💬</a>
</div>

<!-- ======================= FOOTER + FLOATING CSS ======================= -->
<style>
/* ===== FOOTER THEME ===== */
.astro-footer{
  background:#E2852E;
  color:#000;
  font-family:Inter, Arial, sans-serif;
}

.af-wrap{
  max-width:1200px;
  margin:auto;
  padding:36px 22px 18px;
  display:grid;
  grid-template-columns:1.1fr .9fr .9fr;
  gap:38px;
}

.af-head{
  font-size:24px;
  font-weight:800;
  margin-bottom:14px;
  border-bottom:3px solid #000;
  width:fit-content;
}

.af-contact,
.af-list{
  list-style:none;
  padding:0;
  margin:0;
  display:grid;
  gap:12px;
}

.af-contact li{
  display:flex;
  gap:10px;
}

.af-list li{
  padding-left:16px;
  position:relative;
}

.af-list li::before{
  content:"";
  position:absolute;
  left:0;
  top:9px;
  width:6px;
  height:6px;
  background:yellow;
}

.astro-footer a{
  color:#000;
  text-decoration:none;
}

.astro-footer a:hover{
  text-decoration:underline;
}

.af-divider{
  height:1px;
  background:#111;
  opacity:.4;
}

.af-copy{
  text-align:center;
  padding:14px 22px 22px;
  font-weight:600;
}

/* ===== RESPONSIVE FOOTER ===== */
@media(max-width:980px){
  .af-wrap{grid-template-columns:1fr 1fr;}
}
@media(max-width:560px){
  .af-wrap{grid-template-columns:1fr;}
}

/* ================= FLOATING BUTTONS ================= */
.floating-actions{
  position:fixed;
  bottom:20px;
  right:20px;
  display:flex;
  flex-direction:column;
  gap:14px;
  z-index:9999;
}

.float-btn{
  width:56px;
  height:56px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:26px;
  text-decoration:none;
  box-shadow:0 10px 25px rgba(0,0,0,.25);
  transition:.2s ease;
}

.float-btn:hover{
  transform:scale(1.08);
}

.call-btn{
  background:#f7b500;
  color:#000;
}

.whatsapp-btn{
  background:#25D366;
  color:#fff;
}

/* Mobile spacing */
@media(max-width:768px){
  .floating-actions{
    bottom:16px;
    right:16px;
  }
}
</style>
