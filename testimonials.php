<!-- ===================== TESTIMONIALS (Auto slider: 3s) ===================== -->
<section id="testimonials" class="t-section">
  <div class="t-wrap">
    <h2 class="t-title">What Clients Say</h2>
    <div class="t-title-decor"><span></span><i></i><span></span></div>

    <div class="t-slider" data-interval="3000">
      <button class="t-nav t-prev" aria-label="Previous"><span>&lsaquo;</span></button>

      <div class="t-viewport" aria-live="polite">
        <div class="t-track">
          <!-- CARD 1 -->
          <article class="t-card">
            <div class="t-avatar">
              <img src="images/t1.webp" alt="Aarav Sharma">
            </div>
            <h3 class="t-name">Alex</h3>
            <p class="t-role">Verified Client • </p>
            <p class="t-text">
              Pandit Balaji’s career reading gave me clear direction. After his simple remedies, I cracked two interviews and finally got a stable job.
            </p>
          </article>

          <!-- CARD 2 -->
          <article class="t-card">
            <div class="t-avatar">
              <img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12?q=80&w=512" alt="Priya Iyer">
            </div>
            <h3 class="t-name">Pranav</h3>
            <p class="t-role">Verified Client </p>
            <p class="t-text">
              I was confused about my relationship future. Pandit Balaji explained our charts and gave puja and mantra remedies; now we feel calmer and closer.
            </p>
          </article>

          <!-- CARD 3 -->
          <article class="t-card">
            <div class="t-avatar">
              <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?q=80&w=512" alt="Rohit Verma">
            </div>
            <h3 class="t-name">Ria</h3>
            <p class="t-role">Verified Client </p>
            <p class="t-text">
              Pandit Balaji warned me about a risky investment and guided the right time to act. His financial advice protected my savings from a big loss.
            </p>
          </article>

          <!-- CARD 4 -->
          <article class="t-card">
            <div class="t-avatar">
              <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=512" alt="Meera Nair">
            </div>
            <h3 class="t-name">Megrant</h3>
            <p class="t-role">Verified Client </p>
            <p class="t-text">
              Our home felt heavy with arguments and stress. After the family puja suggested by Pandit Balaji, the energy shifted and we enjoy real peace at home.
            </p>
          </article>

          <!-- CARD 5 -->
          <article class="t-card">
            <div class="t-avatar">
              <img src="images/t2.webp" alt="Siddharth Kulkarni">
            </div>
            <h3 class="t-name">Henry</h3>
            <p class="t-role">Verified Client </p>
            <p class="t-text">
              My business was stuck with delays and losses. Pandit Balaji’s remedies and Lakshmi puja helped; within weeks, enquiries, clients and cash flow improved.
            </p>
          </article>

          <!-- CARD 6 -->
          <article class="t-card">
            <div class="t-avatar">
              <img src="images/t3.webp" alt="Ananya Singh">
            </div>
            <h3 class="t-name">Ameli</h3>
            <p class="t-role">Verified Client •</p>
            <p class="t-text">
              I appreciated how honestly Pandit Balaji read my horoscope. He focused on solutions, not fear, and his guidance gave me real confidence about my future.
            </p>
          </article>
        </div>
      </div>

      <button class="t-nav t-next" aria-label="Next"><span>&rsaquo;</span></button>
    </div>
  </div>
</section>

<style>
  /* ---------- Base / Theme ---------- */
  #testimonials.t-section{
    --bg:#0f0f11;
    --panel:#1a1b20;
    --border:rgba(255,255,255,0.12);
    --gold:#ff9f43;
    --text:#e8eaf6;
    --muted:#aeb3cc;
    --gap:28px;
    --radius:18px;
    --perView:2; /* desktop: 2 columns */
    --cardW: calc((100% - (var(--gap) * (var(--perView) - 1))) / var(--perView));
    font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    background:var(--bg);
    color:var(--text);
    padding:28px 0 40px;
  }
  @media (max-width: 860px){
    #testimonials.t-section{ --perView:1; --gap:18px; } /* mobile: 1 column */
  }

  .t-wrap{max-width:1200px;margin:0 auto;padding:0 18px;}
  .t-title{margin:0 0 6px;text-align:center;font-size:34px;font-weight:800;letter-spacing:.2px;}
  .t-title-decor{display:flex;align-items:center;justify-content:center;gap:14px;margin:6px 0 22px;}
  .t-title-decor span{display:block;height:2px;width:110px;background:linear-gradient(90deg,transparent, var(--gold), transparent);}
  .t-title-decor i{display:block;width:10px;height:10px;border-radius:50%;background:var(--gold);}

  /* ---------- Slider ---------- */
  .t-slider{position:relative;}
  .t-viewport{overflow-x:hidden; overflow-y:visible; scroll-behavior:smooth;}
  .t-track{display:flex; gap:var(--gap); padding:6px 4px;}

  .t-card{
    box-sizing:border-box;
    background:var(--panel);
    border:1px solid var(--border);
    box-shadow: inset 0 0 0 1px rgba(255,159,67,.25);
    border-radius:var(--radius);
    padding:96px 26px 28px;
    flex: 0 0 var(--cardW);
    width: var(--cardW);
    min-width: var(--cardW);
    position:relative;
  }
  .t-avatar{
    position:absolute; left:50%; top:0px; transform:translateX(-50%);
    width:100px; height:100px; border-radius:50%; padding:3px;
    background:radial-gradient(circle at 30% 30%, #ffd8a8, #d67a00);
    outline:3px solid #1a1b20;
    z-index:3;
  }
  .t-avatar img{
    width:100%; height:100%; border-radius:100%; display:block;
    object-fit:cover; object-position:center;
    border:6px solid #0f0f11;
  }
  .t-name{margin:0 0 6px; text-align:center; font-size:22px; font-weight:700;}
  .t-role{margin:0 0 16px; text-align:center; color:var(--muted); font-weight:600;}
  .t-text{margin:0; line-height:1.7; text-align:center; color:var(--text);}
  .t-quotes{position:absolute; left:50%; bottom:10px; transform:translateX(-50%);
    font-size:48px; line-height:1; color:var(--gold); font-weight:900;}

  /* ---------- Arrows ---------- */
  .t-nav{
    position:absolute; top:50%; transform:translateY(-50%);
    width:36px; height:36px; border:none; border-radius:8px;
    background:#ff9f43; color:#111; cursor:pointer; display:grid; place-items:center;
    transition:transform .15s ease, filter .2s ease; z-index:4;
  }
  .t-nav:hover{filter:brightness(1.05); transform:translateY(-50%) scale(1.06);}
  .t-prev{left:-4px;} .t-next{right:-4px;}
  .t-nav span{font-size:20px; font-weight:900; line-height:1;}

  /* Small phones */
  @media (max-width:520px){
    .t-avatar{width:95px;height:95px; top:0px;}
    .t-card{padding-top:88px;}
    .t-name{font-size:20px;}
  }
</style>

<script>
  (function(){
    const slider = document.querySelector('#testimonials .t-slider');
    if(!slider) return;

    const viewport = slider.querySelector('.t-viewport');
    const track    = slider.querySelector('.t-track');
    const prevBtn  = slider.querySelector('.t-prev');
    const nextBtn  = slider.querySelector('.t-next');
    let autoplay   = null;
    let stepLock   = false;

    const root = document.querySelector('#testimonials.t-section');
    const cards = () => Array.from(track.children);

    function perView(){
      const v = getComputedStyle(root).getPropertyValue('--perView').trim();
      return Math.max(1, parseInt(v || '2', 10));
    }

    function cardIndexAtScroll(){
      const list = cards();
      const x = viewport.scrollLeft;
      let idx = 0, best = Infinity;
      list.forEach((el,i)=>{
        const dist = Math.abs(el.offsetLeft - x);
        if(dist < best){ best = dist; idx = i; }
      });
      return idx;
    }

    function scrollToIndex(idx){
      const el = cards()[idx];
      if(!el) return;
      viewport.scrollTo({ left: el.offsetLeft, behavior: 'smooth' });
    }

    function go(dir){
      if(stepLock) return;
      stepLock = true;
      const total = cards().length;
      const step  = perView();         // desktop: jump 2; mobile: jump 1
      const cur   = cardIndexAtScroll();
      let next    = cur + (dir>0 ? step : -step);

      if(next < 0) next = Math.max(0, total - step);
      if(next > total - step) next = 0;

      scrollToIndex(next);
      setTimeout(()=> stepLock = false, 600);
    }

    function start(){ stop(); autoplay = setInterval(()=> go(1), +slider.dataset.interval || 3000); }
    function stop(){ if(autoplay){ clearInterval(autoplay); autoplay=null; } }

    prevBtn.addEventListener('click', ()=> go(-1));
    nextBtn.addEventListener('click', ()=> go(1));

    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);
    slider.addEventListener('touchstart', stop, {passive:true});
    slider.addEventListener('touchend',   start);

    window.addEventListener('resize', ()=>{
      setTimeout(()=> scrollToIndex(Math.floor(cardIndexAtScroll()/perView())*perView()), 50);
    });
    document.addEventListener('visibilitychange', ()=> document.hidden ? stop() : start());

    start();
  })();
</script>
