<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Best Vedic Astrologer in Melbourne, Australia – Pandit Balaji</title>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
  href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap"
  rel="stylesheet">

<style>
/* ================== ROOT ================== */
:root{
  --ink:#1b1b1f;
  --muted:#5f5f6a;
  --brand:#ff6a00;
}

/* ================== GLOBAL FIX ================== */
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}

html, body{
  max-width:100%;
  overflow-x:hidden; /* 🔥 removes right white space */
}

body{
  font-family:Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
  color:var(--ink);
  line-height:1.6;
  background:#fff;
}

/* ================== SECTION ================== */
.palmistry{
  padding:clamp(40px,6vw,96px) 20px;
  background:#fff;
}

.pm-wrap{
  max-width:1200px;
  margin:0 auto;
  display:grid;
  grid-template-columns:1.1fr 1fr;
  gap:clamp(24px,4vw,56px);
  align-items:center;
}

/* ================== VISUAL ================== */
.pm-visual{
  position:relative;
  aspect-ratio:1;
  width:100%;
  max-width:640px;
  margin-inline:auto;
  display:flex;
  align-items:center;
  justify-content:center;
}

.pm-ring{
  position:absolute;
  inset:0;
  width:100%;
  height:100%;
  object-fit:contain;
  animation:spin 36s linear infinite;
  pointer-events:none;
}

.pm-hand{
  position:absolute;
  inset:12%;
  display:flex;
  align-items:center;
  justify-content:center;
  z-index:1;
}

.pm-hand img{
  max-width:100%;
  height:auto;
  display:block;
}

/* ================== CONTENT ================== */
.pm-copy h2{
  font-family:"Playfair Display", Georgia, serif;
  font-size:clamp(28px,3vw,44px);
  line-height:1.15;
  margin-bottom:14px;
}

.pm-copy .underline{
  width:120px;
  height:4px;
  background:var(--brand);
  margin:12px 0 22px;
  border-radius:2px;
}

.pm-copy p{
  color:var(--muted);
  margin-bottom:14px;
  font-size:16px;
}

.pm-copy p strong{
  color:var(--ink);
  font-weight:600;
}

.btn{
  display:inline-block;
  margin-top:12px;
  padding:14px 26px;
  border-radius:12px;
  background:var(--brand);
  color:#fff;
  text-decoration:none;
  font-weight:700;
  transition:transform .2s ease, box-shadow .2s ease;
}

.btn:hover{
  transform:translateY(-2px);
  box-shadow:0 10px 24px rgba(0,0,0,.15);
}

/* ================== TABLET & MOBILE ================== */
@media (max-width:980px){
  .pm-wrap{
    grid-template-columns:1fr;
    gap:32px;
  }

  .pm-copy{
    order:2;
  }

  .pm-visual{
    order:1;
    max-width:520px;
  }
}

/* ================== SMALL PHONES FIX 🔥 ================== */
@media (max-width:480px){
  .pm-visual{
    max-width:340px;
  }

  .pm-hand{
    inset:14%;
  }

  .pm-copy h2{
    font-size:26px;
  }

  .pm-copy{
    text-align:left;
  }
}

/* ================== MOTION SAFETY ================== */
@media (prefers-reduced-motion:reduce){
  .pm-ring{
    animation:none;
  }
}

@keyframes spin{
  to{ transform:rotate(360deg); }
}
</style>
</head>

<body>

<section class="palmistry" aria-labelledby="pm-title">
  <div class="pm-wrap">

    <!-- VISUAL -->
    <div class="pm-visual">
      <img
        class="pm-ring"
        src="images/a.webp"
        alt=""
        aria-hidden="true"
        loading="lazy">

      <div class="pm-hand">
        <img
          src="images/hand.webp"
          alt="Vedic astrology hand illustration"
          loading="lazy">
      </div>
    </div>

    <!-- CONTENT -->
    <div class="pm-copy">
      <h2 id="pm-title">
        Best Vedic Astrologer in Melbourne, Australia – Pandit Balaji
      </h2>

      <div class="underline" aria-hidden="true"></div>

      <p>
        <strong>Pandit Balaji</strong> is a respected Vedic astrologer based in
        Melbourne, Australia, known for offering clear guidance rooted in
        traditional astrological knowledge.
      </p>

      <p>
        His consultations address love and relationships, marriage, career,
        financial stability, and health-related concerns through careful birth
        chart analysis.
      </p>

      <p>
        By blending classical Vedic astrology with a modern outlook, every
        consultation is designed to bring clarity, balance, and peace of mind.
      </p>

      <a class="btn" href="about-us.php">
        Learn More About Pandit Balaji
      </a>
    </div>

  </div>
</section>

</body>
</html>
