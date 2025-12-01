// REQUIRE in index.html <head>:
// <script src="https://unpkg.com/lucide@latest"></script>

(function(){
  // Data map (match your React techData)
  const techData = {
    spraying: {
      title: "Precision Spraying",
      desc: "Delivers pesticides and fertilizers exactly where needed, reducing chemical usage by 30–40% while ensuring healthier crops and sustainable farming practices.",
      image: "/pics/drone1.avif",
    },
    battery: {
      title: "Extended Battery Life",
      desc: "Advanced lithium battery technology enables longer flight durations and faster charging cycles, maximizing uptime and field coverage efficiency.",
      image: "/pics/drone2.webp",
    },
    mapping: {
      title: "AI-Powered GPS Mapping",
      desc: "Utilizes AI-driven GPS mapping to autonomously plan optimized flight routes, ensuring comprehensive area coverage with minimal overlap or waste.",
      image: "/pics/drone3.webp",
    },
    modular: {
      title: "Modular Design",
      desc: "Built with replaceable and upgradeable modules that simplify maintenance, reduce downtime, and extend overall product lifecycle.",
      image: "/pics/drone4.webp",
    },
  };

  const section = document.getElementById("technologySection");
  if(!section) return;

  const imgEl = document.getElementById("techImage");
  const descEl = document.getElementById("techDesc");
  const tabsWrap = document.getElementById("techTabs");
  const tabs = Array.from(tabsWrap.querySelectorAll(".tech-tab"));
  const CIRC = 113; // circumference for r=18

  let activeId = "spraying";
  let progress = 0;
  let timer = null;

  function updateUI(id){
    const data = techData[id];
    activeId = id;
    // swap image & desc
    imgEl.src = data.image;
    imgEl.alt = data.title;
    descEl.textContent = data.desc;

    // set tab active + reset progress rings
    tabs.forEach(btn=>{
      const isActive = btn.dataset.id === id;
      btn.classList.toggle("active", isActive);
      const fg = btn.querySelector(".fg");
      if(fg){
        fg.style.strokeDashoffset = isActive ? (CIRC - (progress/100)*CIRC) : CIRC;
      }
    });

    // re-render lucide if needed
    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }
  }

  function tick(){
    progress += 2; // every 100ms = 5s total to reach 100
    if(progress >= 100){
      progress = 0;
      // go next tab
      const ids = tabs.map(b=>b.dataset.id);
      const idx = ids.indexOf(activeId);
      const next = ids[(idx+1)%ids.length];
      updateUI(next);
    }else{
      // update ring stroke for active
      const activeBtn = tabs.find(b=>b.dataset.id===activeId);
      if(activeBtn){
        const fg = activeBtn.querySelector(".fg");
        if(fg) fg.style.strokeDashoffset = (CIRC - (progress/100)*CIRC);
      }
    }
  }

  function start(){
    stop();
    timer = setInterval(tick, 100);
  }
  function stop(){
    if(timer) clearInterval(timer);
    timer = null;
  }

  // tab clicks reset progress and switch
  tabs.forEach(btn=>{
    btn.addEventListener("click", ()=>{
      progress = 0;
      updateUI(btn.dataset.id);
      start();
    });
  });

  // init after icons rendered
  if (window.lucide && typeof window.lucide.createIcons === "function") {
    window.lucide.createIcons();
  }
  updateUI(activeId);
  start();

  // (optional) pause on hover over right tab area
  tabsWrap.addEventListener("mouseenter", stop);
  tabsWrap.addEventListener("mouseleave", start);
})();
