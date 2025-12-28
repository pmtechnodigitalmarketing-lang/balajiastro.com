<!-- NOW WE HAVE / STATS SECTION -->
<section class="now-we-have">
  <style>
    /* ===== GLOBAL SAFETY FIX ===== */
    html, body {
      max-width: 100%;
      overflow-x: hidden;
    }

    * {
      box-sizing: border-box;
    }

    /* ====== Scoped styles to .now-we-have only ====== */
    .now-we-have{
      --accent: #ff6a00;
      --text: #ffffff;
      --muted: rgba(255,255,255,.85);
      --ring: rgba(255,255,255,.55);
      --card: rgba(0,0,0,.42);
      position: relative;
      width: 100%;
      overflow-x: hidden;
      color: var(--text);
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;

      background:
        linear-gradient(180deg, rgba(8,8,10,.50), rgba(8,8,10,.65)),
        url("images/c1.webp") center/cover no-repeat;

      padding: 64px 0 48px;
    }

    .now-we-have .container{
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      overflow-x: hidden;
    }

    /* Heading */
    .now-we-have .title{
      margin: 0 0 10px;
      text-align: center;
      font-weight: 800;
      font-size: clamp(26px, 2.7vw, 44px);
      letter-spacing: .3px;
    }

    .now-we-have .title .accent{
      color: var(--accent);
    }

    .now-we-have .lead{
      margin: 0 auto 28px;
      text-align: center;
      max-width: 880px;
      color: var(--muted);
      line-height: 1.6;
      font-size: clamp(14px, 1.45vw, 18px);
    }

    /* Grid */
    .now-we-have .grid{
      display: grid;
      gap: clamp(20px, 3vw, 42px);
      grid-template-columns: repeat(4, 1fr);
      align-items: start;
      justify-items: center;
      max-width: 100%;
      overflow-x: hidden;
    }

    @media (max-width: 980px){
      .now-we-have .grid{
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 520px){
      .now-we-have .grid{
        grid-template-columns: 1fr;
      }
    }

    /* Stat card */
    .stat{
      text-align: center;
      max-width: 100%;
    }

    .badge{
      position: relative;
      width: min(152px, 80vw);
      height: min(152px, 80vw);
      max-width: 152px;
      max-height: 152px;
      margin-inline: auto;
    }

    .badge .ring{
      position:absolute;
      inset:0;
      filter: drop-shadow(0 2px 12px rgba(0,0,0,.35));
    }

    .badge .icon-wrap{
      position:absolute;
      inset: 16px;
      background: var(--card);
      border-radius: 50%;
      display:flex;
      align-items:center;
      justify-content:center;
      border: 1px solid rgba(255,255,255,.18);
      box-shadow: inset 0 0 24px rgba(0,0,0,.45);
    }

    .badge svg.icon{
      width: 64px;
      height: 64px;
      color: #fff;
    }

    .num{
      margin: 18px 0 6px;
      font-size: clamp(30px, 3.6vw, 48px);
      font-weight: 800;
      color: var(--accent);
    }

    .label{
      font-size: clamp(14px, 1.5vw, 20px);
      font-weight: 700;
      color: var(--text);
      opacity: .95;
      letter-spacing: .2px;
    }
  </style>

  <div class="container">
    <h2 class="title">Now <span class="accent">We Have</span></h2>

    <p class="lead">
      Our services have grown worldwide, helping people gain clarity, overcome challenges,
      and move toward a better future. With expert astrologers, global reach, and decades
      of experience, we continue to provide trusted guidance.
    </p>

    <div class="grid">

      <!-- Stat 1 -->
      <article class="stat">
        <div class="badge">
          <svg class="ring" viewBox="0 0 160 160">
            <circle cx="80" cy="80" r="70" fill="none"
              stroke="var(--ring)" stroke-width="2"
              stroke-dasharray="1 8" stroke-linecap="round"/>
          </svg>
          <div class="icon-wrap">
            <svg class="icon" viewBox="0 0 64 64" fill="currentColor">
              <rect x="10" y="8" width="28" height="44" rx="2"/>
              <rect x="40" y="20" width="14" height="32" rx="2"/>
            </svg>
          </div>
        </div>
        <div class="num">200</div>
        <div class="label">Offices Worldwide</div>
      </article>

      <!-- Stat 2 -->
      <article class="stat">
        <div class="badge">
          <svg class="ring" viewBox="0 0 160 160">
            <circle cx="80" cy="80" r="70" fill="none"
              stroke="var(--ring)" stroke-width="2"
              stroke-dasharray="1 8" stroke-linecap="round"/>
          </svg>
          <div class="icon-wrap">
            <svg class="icon" viewBox="0 0 64 64" fill="currentColor">
              <circle cx="32" cy="22" r="12"/>
              <path d="M10 54c2-8 10-13 22-13s20 5 22 13"/>
            </svg>
          </div>
        </div>
        <div class="num">800</div>
        <div class="label">Skilled Astrologers</div>
      </article>

      <!-- Stat 3 -->
      <article class="stat">
        <div class="badge">
          <svg class="ring" viewBox="0 0 160 160">
            <circle cx="80" cy="80" r="70" fill="none"
              stroke="var(--ring)" stroke-width="2"
              stroke-dasharray="1 8" stroke-linecap="round"/>
          </svg>
          <div class="icon-wrap">
            <svg class="icon" viewBox="0 0 64 64" fill="currentColor">
              <circle cx="32" cy="32" r="16"/>
            </svg>
          </div>
        </div>
        <div class="num">60</div>
        <div class="label">Countries Covered</div>
      </article>

      <!-- Stat 4 -->
      <article class="stat">
        <div class="badge">
          <svg class="ring" viewBox="0 0 160 160">
            <circle cx="80" cy="80" r="70" fill="none"
              stroke="var(--ring)" stroke-width="2"
              stroke-dasharray="1 8" stroke-linecap="round"/>
          </svg>
          <div class="icon-wrap">
            <svg class="icon" viewBox="0 0 64 64" fill="currentColor">
              <circle cx="32" cy="32" r="4"/>
              <circle cx="32" cy="32" r="10" fill="none" stroke="#fff" stroke-width="2"/>
              <circle cx="32" cy="32" r="16" fill="none" stroke="#fff" stroke-width="2"/>
            </svg>
          </div>
        </div>
        <div class="num">30</div>
        <div class="label">Years of Experience</div>
      </article>

    </div>
  </div>
</section>
