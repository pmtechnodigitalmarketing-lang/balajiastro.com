<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Best Astrologer in Australia | Trusted Vedic Astrology</title>
<meta name="description" content="Consult the best astrologer in Australia for Vedic astrology, love marriage and career guidance.">

<?php include 'header.php'; ?>

<link rel="stylesheet" href="assets/css/hero-slider.css">
</head>

<body>

<!-- ================= HERO SLIDER ================= -->
<section class="marquee-slider" id="slider">

  <img src="images/carousel1.webp" class="active"
       data-title="Read Your Daily Horoscope Today"
       data-desc="Get accurate daily horoscope readings and zodiac insights tailored for you.">

  <img src="images/carousel2.webp"
       data-title="Love, Marriage & Relationship Solutions"
       data-desc="Expert astrology guidance for love marriage, disputes and relationship harmony.">

  <img src="images/carousel3.webp"
     data-title="Black Magic Removal & Negative Energy Cleansing"
     data-desc="Expert black magic removal, negative energy cleansing and powerful spiritual remedies to restore peace, protection and success.">

  <div class="slider-overlay"></div>

  <div class="hero-content">
    <h1 id="heroTitle">Read Your Daily Horoscope Today</h1>
    <p id="heroDesc">
      Get accurate daily horoscope readings and zodiac insights tailored for you.
    </p>

    <div class="hero-actions">
      <a href="tel:+61437603882" class="hero-btn call-btn">
        📞 Call Now
      </a>

      <a href="https://wa.me/61437603882" target="_blank" class="hero-btn whatsapp-btn">
        🟢 WhatsApp Now
      </a>
    </div>
  </div>

</section>

<?php include 'one.php'; ?>
<?php include 'services.php'; ?>
<?php include 'why-choose-us.php'; ?>
<?php include 'pooja-services.php'; ?>
<?php include 'zodiac-sign.php'; ?>
<?php include 'testimonials.php'; ?>
<?php include 'footer.php'; ?>

<!-- ================= SLIDER JS ================= -->
<script>
(function () {
  const slider = document.getElementById("slider");
  if (!slider) return;

  const slides = slider.querySelectorAll("img");
  const titleEl = document.getElementById("heroTitle");
  const descEl  = document.getElementById("heroDesc");

  let index = 0;

  function updateContent(slide){
    titleEl.textContent = slide.dataset.title;
    descEl.textContent  = slide.dataset.desc;
  }

  updateContent(slides[0]);

  setInterval(() => {
    slides[index].classList.remove("active");
    index = (index + 1) % slides.length;
    slides[index].classList.add("active");
    updateContent(slides[index]);
  }, 4000);
})();
</script>

</body>
</html>
