<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Contact Us – Pandit Balaji | Astrology & Remedies</title>
  <meta name="description" content="Get in touch with Pandit Balaji, expert astrologer in Australia. Call, WhatsApp, or send a message for accurate predictions and remedies.">
  <meta name="robots" content="index, follow">
  <meta name="author" content="Pandit Balaji">

  <link rel="icon" href="/images/favicon.ico" type="image/x-icon">

  <?php include 'header.php'; ?>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Page CSS -->
  <link rel="stylesheet" href="assets/css/contact-us.css">
</head>

<body>

<section class="c-wrap">
  <header class="c-head">
    <span class="eyebrow">Pandit Balaji • Astrology & Remedies</span>
    <h1 class="c-title">Contact Us</h1>
    <p class="c-sub">
      For accurate predictions and personalized remedies in love, marriage, career,
      finance, and negative energy removal. Reach us by phone, WhatsApp, or message.
    </p>
  </header>

  <div class="c-grid">

    <!-- FORM CARD -->
    <section class="card card-pad">
      <h2>Send a Message</h2>

      <form action="send.php" method="POST" novalidate>
        <div class="f-grid">

          <div class="fg">
            <input id="name" name="name" type="text" placeholder="Your full name" required>
            <label for="name">Your Name *</label>
          </div>

          <div class="fg">
            <input id="phone" name="phone" type="tel" placeholder="+61 234 567 890" required>
            <label for="phone">Phone / WhatsApp</label>
          </div>

          <div class="fg">
            <input id="email" name="email" type="email" placeholder="your@email.com" required>
            <label for="email">Email *</label>
          </div>

          <div class="fg">
            <select id="service" name="service">
              <option value="" selected></option>
              <option>Palm Reading</option>
              <option>Love & Relationship</option>
              <option>Marriage & Family</option>
              <option>Career & Finance</option>
              <option>Vastu & Remedies</option>
              <option>Negative Energy Removal</option>
              <option>Get Ex Love Back</option>
            </select>
            <label for="service">I’m interested in</label>
          </div>

          <div class="fg row-span">
            <textarea id="message" name="message" placeholder="Share your concerns or questions..." required></textarea>
            <label for="message">Your Message *</label>
          </div>

        </div>

        <div class="btn-row">
          <button class="btn" type="submit">Send Message</button>
          <a class="btn outline" href="tel:+61437603882">Call</a>
          <a class="btn outline" href="https://wa.me/61437603882" target="_blank">Chat on WhatsApp</a>
        </div>
      </form>
    </section>

    <!-- INFO CARD -->
    <aside class="card card-pad">
      <h2>Visit or Call</h2>

      <ul class="info-list">
        <li class="info">
          <div>
            <b>Address</b>
            <div>2/1379 Centre Rd, Clayton VIC 3168</div>
          </div>
        </li>

        <li class="info">
          <div>
            <b>Phone</b>
            <div><a href="tel:+61437603882">+61 437 603 882</a></div>
          </div>
        </li>

        <li class="info">
          <div>
            <b>Email</b>
            <div><a href="mailto:vinayvarma263@gmail.com">vinayvarma263@gmail.com</a></div>
          </div>
        </li>

        <li class="info">
          <div>
            <b>Hours</b>
            <div>Mon–Sun: 9:00 AM – 9:00 PM</div>
          </div>
        </li>
      </ul>
    </aside>

  </div>
</section>

<!-- MAP -->
<section class="map-band">
  <div class="map-wrap">
    <iframe
      class="map"
      loading="lazy"
      src="https://www.google.com/maps?q=1379%20Centre%20Rd,%20Clayton%20VIC%203168,%20Australia&output=embed">
    </iframe>
  </div>
</section>

<?php include "footer.php"; ?>

</body>
</html>
