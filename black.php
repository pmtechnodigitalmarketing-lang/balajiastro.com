<!-- =================== ASTROLOGY PORTAL SECTION =================== -->
<section class="astro-portal">
  <div class="ap-container">
    <!-- LEFT SIDE -->
    <div class="ap-left">
      <h2 class="ap-title">Welcome To Astrology Portal</h2>
      <span class="ap-underline"></span>

      <p class="ap-text">
        It is a long established fact that a reader will be distracted by the
        readable content of a page when looking at its layout. The point of using
        Ipsum is that it esdehas a more-or less normal distribution of letters.
        As opposed to using Content here content here making it look
        likesdesdee readable English.Many desktop publishing packages and
        web page editors sdesnow use em Ipsum as their default model text, and
        a search for lorem will usndecover many web sites still in their web page
        editors sdesnow infancy.
      </p>

      <a href="#" class="ap-btn">Read More</a>

      <!-- CONTACT CARD -->
      <div class="ap-contact">
        <div class="ap-contact-icon">
          <!-- phone icon -->
          <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
            <path fill="currentColor"
              d="M21 16.5v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.39 19.39 0 0 1-6-6A19.79 19.79 0 0 1 1.5 3.18 2 2 0 0 1 3.5 1h3a2 2 0 0 1 2 1.72c.14 1.06.38 2.1.7 3.12a2 2 0 0 1-.45 2.11L8.2 8.73a16 16 0 0 0 6.07 6.07l.78-.55a2 2 0 0 1 2.11-.45c1.02.32 2.06.56 3.12.7A2 2 0 0 1 21 16.5z"/>
          </svg>
        </div>
        <div class="ap-contact-copy">
          <p class="ap-contact-label">Contact Our Expert Astrologers</p>
          <p class="ap-contact-phone">+11000000</p>
        </div>
      </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="ap-right">
      <!-- decorative magenta ring -->
      <span class="ap-ring" aria-hidden="true"></span>

      <!-- main portrait -->
      <img class="ap-portrait" src="images/portrait.webp" alt="Astrologer">

      <!-- small bottom-left image overlay -->
      <img class="ap-mini" src="images/palm-candle.webp" alt="Palm reading">

      <!-- dotted decorations -->
      <span class="ap-dots-vert" aria-hidden="true"></span>
      <span class="ap-dots-base" aria-hidden="true"></span>
    </div>
  </div>
</section>

<style>
  /* ---------- COLORS & BASE ---------- */
  .astro-portal{
    --bg:#0b1130;           /* deep navy */
    --text:#cdd3ff;         /* soft light text */
    --white:#ffffff;
    --muted:#9aa3d6;
    --card:#141c44;         /* contact card bg */
    --accent:#ff36ff;       /* magenta-pink */
    --accent-2:#b140ff;     /* purple */
    background:var(--bg);
    color:var(--text);
    padding:70px 18px 90px;
    font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
  }
  .ap-container{
    max-width:1220px; margin:0 auto;
    display:grid; grid-template-columns: 1.1fr 1fr; gap:40px;
    align-items:center;
  }

  /* ---------- LEFT ---------- */
  .ap-title{
    font-size: clamp(28px, 3.2vw, 44px);
    line-height:1.15; font-weight:800; margin:0 0 12px;
  }
  .ap-underline{
    display:block; width:230px; height:4px; background:var(--accent-2);
    box-shadow: 0 0 0 2px transparent; margin:10px 0 22px;
  }
  .ap-text{
    color:var(--muted);
    font-size:16.5px; line-height:1.8; max-width:620px; margin:0 0 26px;
  }
  .ap-btn{
    display:inline-block; text-decoration:none; text-transform:uppercase;
    background:var(--accent); color:var(--white); font-weight:700;
    letter-spacing:.6px; padding:14px 26px; border-radius:6px;
    box-shadow: 0 12px 24px rgba(255,54,255,.12);
    transition: transform .15s ease;
  }
  .ap-btn:active{ transform: translateY(1px); }

  /* contact card */
  .ap-contact{
    margin-top:34px; background:var(--card); border-radius:14px;
    padding:18px 22px; display:flex; align-items:center; gap:16px;
    max-width:640px; box-shadow: 0 10px 24px rgba(0,0,0,.25) inset, 0 10px 24px rgba(0,0,0,.15);
  }
  .ap-contact-icon{
    width:84px; height:84px; border-radius:50%;
    display:grid; place-items:center;
    color:#fff; font-weight:700;
    background:
      radial-gradient(circle at 30% 30%, #ff77ff 0 28%, transparent 29%),
      radial-gradient(circle at 70% 70%, #b57bff 0 28%, transparent 29%),
      radial-gradient(circle at 50% 50%, #8a3cff 0 100%);
    box-shadow: 0 10px 24px rgba(138,60,255,.35), inset 0 0 0 8px rgba(255,255,255,.06);
  }
  .ap-contact-label{
    margin:0; color:#b9c2ff; font-size:15px;
  }
  .ap-contact-phone{
    margin:2px 0 0; color:var(--accent-2);
    font-weight:800; font-size: clamp(20px, 2.4vw, 32px);
    letter-spacing:.3px;
  }

  /* ---------- RIGHT ---------- */
  .ap-right{ position:relative; min-height:520px; }
  .ap-portrait{
    width:min(640px, 100%); height:auto; display:block;
    border-radius:6px; position:relative; z-index:2;
  }
  /* magenta ring */
  .ap-ring{
    position:absolute; z-index:1; width:220px; height:220px; border-radius:50%;
    border:28px solid var(--accent);
    top:82px; left:-90px; filter: drop-shadow(0 8px 24px rgba(255,54,255,.35));
  }
  /* mini image bottom-left over portrait */
  .ap-mini{
    position:absolute; z-index:3; left: -10px; bottom: 8px;
    width: 300px; height: 220px; object-fit: cover; border-radius:6px;
    box-shadow: 0 12px 28px rgba(0,0,0,.45);
  }
  /* vertical dotted column on far right */
  .ap-dots-vert{
    position:absolute; right:-26px; top:210px; height:360px; width:12px; z-index:1;
    background:
      radial-gradient(circle, var(--accent) 2px, transparent 2px);
    background-size: 10px 10px;
  }
  /* dotted baseline under portrait */
  .ap-dots-base{
    position:absolute; left: 32px; bottom:-10px; height:10px; width:360px; z-index:1;
    background:
      radial-gradient(circle, var(--accent) 2px, transparent 2px);
    background-size: 16px 10px;
  }

  /* ---------- RESPONSIVE ---------- */
  @media (max-width: 1020px){
    .ap-container{ grid-template-columns:1fr; gap:28px; }
    .ap-right{ order: -1; min-height: unset; }
    .ap-mini{ left: 12px; width: 58%; height: 200px; }
    .ap-ring{ left:-40px; top:40px; width:170px; height:170px; border-width:22px; }
    .ap-dots-vert{ display:none; }
    .ap-dots-base{ left: 16px; width: 60%; }
  }
</style>
<!-- ================= END ASTROLOGY PORTAL SECTION ================ -->
