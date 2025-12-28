

<section class="rotate-zodiac-section">
  <div class="container">

    <h2 class="rotate-title">
      Choose Your <span>Zodiac Sign</span>
    </h2>

    <p class="rotate-subtitle">
      Select your zodiac sign to unlock predictions, guidance, and remedies tailored to you.
    </p>

    <div class="rotate-grid">

      <?php
      $zodiacs = [
        "aries.webp","taurus","gemini","cancer","leo","virgo",
        "libra","scorpio","sagittairus","capricorn","aquarius","pisces"
      ];

      foreach ($zodiacs as $zodiac): ?>
        <div class="rotate-item" tabindex="0">

          <h3><?= ucfirst($zodiac) ?></h3>

          <div class="orbit-wrapper">
            <div class="orbit-rotate"></div>

            <div class="orbit-inner">
              <img
                src="images/<?= $zodiac ?>.webp"
                alt="<?= ucfirst($zodiac) ?> zodiac sign astrology"
                loading="lazy"
                width="160"
                height="160"
              >
            </div>
          </div>

        </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>


<!-- CONTACT POPUP -->
<div id="contactPopup" class="contact-popup" aria-hidden="true">
  <div class="popup-content">
    <button class="close-btn" aria-label="Close popup">&times;</button>

    <h3>Contact Us</h3>
    <p>Get instant astrology solutions, predictions & remedies.</p>

    <a href="tel:+61437603882" class="popup-btn">📞 Call Now</a>
    <a href="https://wa.me/61437603882" target="_blank" class="popup-btn whatsapp">💬 WhatsApp</a>
  </div>
</div>

<link rel="stylesheet" href="assets/css/zodiac-sign.css">
<script src="assets/js/zodiac-sign.js" defer></script>


