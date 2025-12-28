<section class="pooja-section">
  <div class="pooja-wrapper">

    <!-- LEFT SIDE BUTTONS -->
    <div class="pooja-left-panel">
      <!-- rotating background image -->
      <div class="rotating-bg" aria-hidden="true">
        <img src="images/zo.webp" alt="" />
      </div>

      <h2 class="pooja-title">List of Pooja Services<br>We Provide</h2>

      <div class="pooja-list-grid">
        <button class="pooja-item" onclick="showPooja('Kali Mata')">Kali Mata Pooja</button>
        <button class="pooja-item" onclick="showPooja('Shiva Pooja')">Shiva Pooja</button>
        <button class="pooja-item" onclick="showPooja('Ganesha')">Ganesha Pooja</button>
        <button class="pooja-item" onclick="showPooja('Hanuman')">Hanuman Pooja</button>
        <button class="pooja-item" onclick="showPooja('Radha Krishna')">Radha Krishna Pooja</button>
      </div>

      <style>
        /* rotating background inside left panel */
        .pooja-left-panel { position: relative; overflow: hidden; }
        .pooja-left-panel .rotating-bg {
          position: absolute;
          top: 0%;
          right: 5%;
          width: 500px;
          height: 500px;
          display: flex;
          align-items: center;
          justify-content: center;
          pointer-events: none;
          opacity: 0.12;
          z-index: 0;
        }
        .pooja-left-panel .rotating-bg img {
          width: 100%;
          height: 100%;
          object-fit: cover;
          transform-origin: 50% 50%;
          animation: rotateBg 30s linear infinite;
        }
        /* keep content above background */
        .pooja-left-panel > .pooja-title,
        .pooja-left-panel > .pooja-list-grid,
        .pooja-left-panel .pooja-item {
          position: relative;
          z-index: 1;
        }
        @keyframes rotateBg {
          from { transform: rotate(0deg); }
          to   { transform: rotate(360deg); }
        }
      </style>
    </div>

    <!-- RIGHT SIDE CHANGING CONTENT -->
    <div class="pooja-right" id="poojaContent">
      <img id="poojaImg" src="images/kali.webp" class="pooja-img" />
      <div class="pooja-right-body">
        <h3 id="poojaTitle">Kali Mata Pooja</h3>
        <p id="poojaText">
          Invoke Goddess Kali’s divine energy to remove negativity, destroy obstacles,
          and bring courage, protection and transformation in your life.
        </p>
      </div>
    </div>

  </div>
</section>

<style>
.pooja-section {
  padding: 40px 0;
  background: #f5f7ff;
  font-family: "Poppins", sans-serif;
}

.pooja-wrapper {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1.1fr 1fr;
  gap: 30px;
}

.pooja-left-panel {
  background: #2c0fa4;
  color: #fff;
  padding: 35px 30px;
  border-radius: 12px;
}

.pooja-title {
  text-align: center;
  font-size: 34px;
  margin-bottom: 20px;
}

.pooja-list-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 15px;
}

.pooja-item {
  background: transparent;
  border: 2px solid white;
  padding: 12px;
  color: #fff;
  font-size: 16px;
  border-radius: 6px;
  text-align: left;
  transition: .3s;
  cursor: pointer;
}

.pooja-item:hover {
  background: white;
  color: #2c0fa4;
}

/* RIGHT SIDE */
.pooja-right {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0px 10px 25px rgba(0,0,0,0.1);
  overflow: hidden;
  animation: fade .4s ease;
}

.pooja-img {
  width: 100%;
  height: 280px;
  object-fit: cover;
}

.pooja-right-body {
  padding: 25px;
}

.pooja-right-body h3 {
  background: #2c0fa4;
  color: #fff;
  display: inline-block;
  padding: 10px 20px;
  border-radius: 50px;
  margin-bottom: 10px;
}

.pooja-right-body p {
  font-size: 15px;
  color: #333;
  line-height: 1.6;
}

@media(max-width: 900px) {
  .pooja-wrapper {
    grid-template-columns: 1fr;
  }
}

@keyframes fade {
  from {opacity: 0;}
  to {opacity: 1;}
}
</style>
<script>
function showPooja(type) {
  const data = {
    "Kali Mata": {
      img: "images/kali.webp",
      title: "Kali Mata Pooja",
      text: "Kali Mata Pooja is performed to remove strong negative energies, evil eye, black magic, and deep-rooted obstacles that block progress in life. With Her fierce yet protective form, Goddess Kali destroys negativity, fear, and inner confusion, giving you courage and mental strength. This pooja is especially recommended for those facing repeated failures, sudden losses, unknown fears, or spiritual blockages, and helps invite protection, confidence, and a fresh start in life."
    },
    "Shiva Pooja": {
      img: "images/shiva.webp",
      title: "Shiva Pooja",
      text: "Shiva Pooja helps in attaining inner peace, spiritual growth, and relief from past karmic burdens. Lord Shiva is the destroyer of ignorance and ego, and His blessings bring clarity of mind, emotional balance, and stability in family and professional life. This pooja is ideal for those seeking harmony in relationships, protection from planetary doshas, better health, and a deeper spiritual connection through meditation and devotion."
    },
    "Ganesha": {
      img: "images/ganesh.webp",
      title: "Ganesha Pooja",
      text: "Ganesha Pooja is performed at the beginning of new ventures, jobs, business deals, travels, and important life events to ensure success and smooth progress. Lord Ganesha is Vighnaharta – the remover of obstacles – and His blessings help clear delays, confusion, and unnecessary hurdles on your path. This pooja supports students, business owners, professionals, and families who wish to invite good fortune, wisdom, positivity, and auspicious beginnings in all areas of life."
    },
    "Hanuman": {
      img: "images/hanuman.webp",
      title: "Hanuman Pooja",
      text: "Hanuman Pooja is a powerful remedy against fear, black magic, evil eye, and negative influences from people or situations. Lord Hanuman represents strength, courage, devotion, and protection, and this pooja is especially beneficial for those dealing with court cases, enemies, mental stress, or sudden setbacks. By performing Hanuman Pooja, one gains confidence, willpower, and divine protection, helping life move towards success, safety, and stability."
    },
    "Radha Krishna": {
      img: "images/radhakrishna.webp",
      title: "Radha Krishna Pooja",
      text: "Radha Krishna Pooja is dedicated to divine love, harmony, and emotional healing in relationships. This pooja is highly recommended for couples facing misunderstandings, distance, or lack of peace in marriage, as well as for those seeking a true soulmate or wishing to reunite with their loved one. With the blessings of Radha and Krishna, this pooja helps attract pure love, restore trust, balance emotions, and bring long-lasting joy and togetherness in family and romantic life."
    }
  };

  const item = data[type];
  if (!item) return;  // safety check

  document.getElementById("poojaImg").src = item.img;
  document.getElementById("poojaTitle").innerText = item.title;
  document.getElementById("poojaText").innerText = item.text;

  // Fade Animation Trigger
  const box = document.getElementById("poojaContent");
  box.style.animation = "none";
  void box.offsetWidth;
  box.style.animation = "fade .4s ease";
}
</script>


