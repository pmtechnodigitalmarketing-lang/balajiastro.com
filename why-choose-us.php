<!-- WHY CHOOSE — MASTER BALAJI -->
<section class="why-choose-astro">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Cormorant+Garamond:wght@700&display=swap');

    .why-choose-astro{
      --bg:#140e3b;
      --panel:#0f0a30;
      --dash:#4e4970;
      --gold:#e7c28b;
      --muted:#d9d6e6;
      --grad1:#0f1238;
      --grad2:#0a2d33;
      --grad3:#0b1436;
      --grad4:#0e1237;
      font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background: var(--bg);
      color: #fff;
      position: relative;
      overflow: hidden;
      padding: 70px 0;
    }
    .why-choose-astro .container{
      max-width: 1200px; margin: 0 auto; padding: 0 24px;
      display: grid; grid-template-columns: 1.05fr 1.25fr; gap: 44px;
    }
    .why-choose-astro .eyebrow{
      
      font: 700 12px/1 Inter, system-ui;
      letter-spacing: .18em; text-transform: uppercase; color: #c7c2e2;
      margin-bottom: 12px;
    }
    .why-choose-astro .title{
      font-family: "Cormorant Garamond", serif;
      font-weight: 700; line-height: 1.05;
      font-size: clamp(34px, 4vw, 56px);
      color: var(--gold);
      margin: 0 0 18px;
    }
    .why-choose-astro .lead{
      max-width: 520px;
      color: var(--muted);
      line-height: 1.7; font-size: 16px;
    }
    .why-choose-astro .cards{
      display: grid; gap: 28px;
      grid-template-columns: repeat(2, 1fr);
    }
    .why-choose-astro .card{
      position: relative;
      border: 1px dashed var(--dash);
      background: linear-gradient(135deg, var(--grad1), var(--grad1));
      border-radius: 6px;
      padding: 36px 28px;
      isolation: isolate;
      box-shadow: 0 0 0 1px rgba(255,255,255,0.02) inset, 0 10px 30px rgba(0,0,0,.25);
    }
    .why-choose-astro .card:nth-child(1){ background: linear-gradient(135deg, #10163e 0%, #0c1238 100%); }
    .why-choose-astro .card:nth-child(2){ background: linear-gradient(135deg, #0f143f 0%, #0a2d33 100%); }
    .why-choose-astro .card:nth-child(3){ background: linear-gradient(135deg, #0e153f 0%, #0c1a3b 100%); }
    .why-choose-astro .card:nth-child(4){ background: linear-gradient(135deg, #10133f 0%, #0f1a3d 100%); }
    .why-choose-astro .icon{
      width: 36px; height: 36px; color: var(--gold); margin-bottom: 14px;
    }
    .why-choose-astro .card h4{
      font-family: "Cinzel", serif;
      font-weight: 700; color: var(--gold);
      font-size: 22px; margin: 0 0 10px;
      letter-spacing: .2px;
      text-align: center;
    }
    .why-choose-astro .card p{
      color: #e9e6f6; opacity: .9; margin: 0;
      text-align: center; line-height: 1.7;
      max-width: 32ch; margin-inline: auto;
      font-size: 15px;
    }
    .why-choose-astro .ornament{
      position: absolute; left: max(8px, 6%); top: 50%;
      transform: translateY(-50%);
      width: min(520px, 42vw); height: auto; opacity: .12; pointer-events: none;
    }
    @media (max-width: 1024px){
      .why-choose-astro .container{ grid-template-columns: 1fr; gap: 28px; }
      .why-choose-astro .ornament{ left: 24px; top: 90px; width: 65vw; }
      .why-choose-astro .lead{ max-width: none; }
    }
    @media (max-width: 640px){
      .why-choose-astro{ padding: 54px 0; }
      .why-choose-astro .cards{ grid-template-columns: 1fr; gap: 18px; }
      .why-choose-astro .card{ padding: 28px 20px; }
      .why-choose-astro .title{ font-size: clamp(28px, 8vw, 42px); }
      .why-choose-astro .ornament{ width: 85vw; opacity: .09; top: 70px; }
    }
  </style>

  <svg class="ornament" viewBox="0 0 540 540" aria-hidden="true">
    <g fill="none" stroke="#fff" stroke-opacity=".8" stroke-width="1">
      <path d="M270 20L520 470H20Z" opacity=".35" stroke-dasharray="3 10"/>
      <ellipse cx="270" cy="250" rx="120" ry="70" opacity=".35"/>
      <circle cx="270" cy="250" r="18" opacity=".5"/>
      <circle cx="270" cy="20" r="6" opacity=".4"/>
      <circle cx="520" cy="470" r="6" opacity=".4"/>
      <circle cx="20"  cy="470" r="6" opacity=".4"/>
      <circle cx="90"  cy="160" r="4" opacity=".25"/>
      <circle cx="450" cy="160" r="4" opacity=".25"/>
    </g>
  </svg>

  <div class="container">
    <div class="left">
      <div class="eyebrow" style="font-size: 34px;">WHY CHOOSE PANDIT BALAJI </div>
      <h2 class="title">Guiding You Towards Clarity, Peace & Prosperity</h2>
      <p class="lead">
        With decades of experience in Vedic astrology, palmistry, and spiritual healing, Master  
        has helped thousands find solutions to love, career, family, and health concerns. His guidance 
        combines ancient wisdom with a compassionate, personalized approach to lead you towards a 
        brighter future.
      </p>
    </div>

    <div class="cards">
      <article class="card">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l6 6M12 3L6 9M12 3v18"/></svg>
        <h4>Highly Accurate Predictions</h4>
        <p>Pandit Balaji  readings are known for their precision, offering clear insights and practical guidance.</p>
      </article>

      <article class="card">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M19.1 4.9l-2.8 2.8M7.7 16.3l-2.8 2.8"/></svg>
        <h4>Personalized Solutions</h4>
        <p>Every consultation is tailored to your unique situation for the most effective remedies and advice.</p>
      </article>

      <article class="card">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4v5c0 5-3.5 8.5-8 9-4.5-.5-8-4-8-9V7l8-4z"/><path d="M8.5 12.5l2.5 2.5 4.5-4.5"/></svg>
        <h4>Confidential Consultations</h4>
        <p>Your privacy is our priority—every session is discreet, safe, and respectful of your trust.</p>
      </article>

      <article class="card">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 10-12 0"/><rect x="3" y="9" width="18" height="11" rx="3"/><path d="M8 14h8M8 17h5"/><circle cx="6.5" cy="9" r="1.2"/><circle cx="17.5" cy="9" r="1.2"/></svg>
        <h4>24/7 Support</h4>
        <p>We are available anytime you need guidance, offering help and remedies without delay.</p>
      </article>
    </div>
  </div>
</section>
