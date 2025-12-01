let currentIndex = 0;
const slides = document.querySelectorAll(".slide");
let autoPlay = setInterval(nextSlide, 6000);

// Navigation function
function navigateTo(path) {
  // If path starts with '/', keep it as is, otherwise make it relative to current directory
  const fullPath = path.startsWith('/') ? path : './' + path;
  window.location.href = fullPath;
}

// Mobile menu toggle
function setupMobileMenu() {
  const mobileToggle = document.getElementById('mobileToggle');
  const mobileMenu = document.getElementById('mobileMenu');
  if (mobileToggle && mobileMenu) {
    mobileToggle.addEventListener('click', () => {
      mobileMenu.classList.toggle('active');
    });
  }
}

// Helper: try multiple paths to fetch a resource (useful for nested folders)
function fetchWithFallback(filename) {
  const candidates = [
    filename,
    `../${filename}`,
    `/aero1-main/${filename}`
  ];

  return new Promise((resolve, reject) => {
    let i = 0;
    function tryNext() {
      if (i >= candidates.length) return reject(new Error('All fetch attempts failed for ' + filename));
      fetch(candidates[i])
        .then(res => {
          if (res && res.ok) return res.text().then(resolve);
          i++;
          tryNext();
        })
        .catch(() => {
          i++;
          tryNext();
        });
    }
    tryNext();
  });
}

// Helper: insert a <script> tag with fallback src values (tries primary then fallbacks onerror)
function insertScriptWithFallback(filename) {
  const candidates = [filename, `../${filename}`, `/aero1-main/${filename}`];
  const script = document.createElement('script');
  let idx = 0;
  function setSrc(i) {
    script.src = candidates[i];
  }
  script.onerror = function () {
    idx++;
    if (idx < candidates.length) setSrc(idx);
  };
  setSrc(0);
  document.head.appendChild(script);
  return script;
}

// Load header (tries local, ../, then absolute path)
// The header was moved — request it as 'header/header.html'.
// fetchWithFallback will still try ../header/header.html and the absolute path as fallbacks.
fetchWithFallback('header/header.html')
  .then(data => {
    const holder = document.getElementById('header-placeholder');
    if (holder) holder.innerHTML = data;
    // Setup mobile menu after header is loaded
    setupMobileMenu();

    // Setup demo modal functionality (attach handlers after injection)
    setTimeout(() => {
   // DEMO MODAL — FIXED (prevents popup on every page load)
// DEMO MODAL — FIXED (prevents popup on every page load)
const demoBtn = document.getElementById('demoBtn');
const modal = document.getElementById('demoModal');
const closeBtn = modal?.querySelector('.close-modal');
const form = document.getElementById('demoForm');

// Ensure modal stays hidden on page load
if (modal) {
  modal.style.display = "none";
}

// Open modal ONLY when user clicks button
if (demoBtn && modal) {
  demoBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  });
}

// Close modal
if (closeBtn && modal) {
  closeBtn.addEventListener('click', () => {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
  });
}

// Click outside to close
if (modal) {
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.style.display = 'none';
      document.body.style.overflow = 'auto';
    }
  });
}

// Close modal



     
     

      if (form && modal) {
  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(form);

    const res = await fetch("/demo/demo.php", {
      method: "POST",
      body: formData
    });

    const msg = await res.text();
    alert(msg);

    form.reset();
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  });
}


      // Dropdown interactions
      document.querySelectorAll('.menu-item').forEach(item => {
        const button = item.querySelector('button');
        const dropdown = item.querySelector('.dropdown');
        if (button && dropdown) {
          button.addEventListener('click', () => {
            document.querySelectorAll('.menu-item').forEach(other => {
              if (other !== item) other.querySelector('.dropdown')?.classList.remove('active');
            });
            dropdown.classList.toggle('active');
          });
        }
      });
    }, 50);
  })
  .catch(err => console.warn('Header not loaded:', err));

// Load TCO Calculator Initialization (with fallback paths)
insertScriptWithFallback('tco-init.js');

// Load footer (inject only the <footer> element from footer.html) with fallbacks
fetchWithFallback('footer/footer.html')
  .then(html => {
    try {
      const parser = new DOMParser();
      const doc = parser.parseFromString(html, 'text/html');
      const footerEl = doc.querySelector('footer');
      if (footerEl) {
        // Append footer to the end of the document body
        document.body.insertAdjacentElement('beforeend', footerEl.cloneNode(true));
        // Initialize lucide icons inside newly added footer if available
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
          window.lucide.createIcons();
        }
      } else {
        // Fallback: insert whole body content if footer not found
        const bodyContent = doc.querySelector('body');
        if (bodyContent) document.getElementById('tco-placeholder').insertAdjacentHTML('afterend', bodyContent.innerHTML);
      }
    } catch (e) {
      console.error('Failed to inject footer:', e);
    }
  })
  .catch(err => console.warn('Footer load error', err));

function showSlide(i) {
  slides.forEach((s, idx) => s.classList.toggle("active", idx === i));
}

function nextSlide() {
  currentIndex = (currentIndex + 1) % slides.length;
  showSlide(currentIndex);
}

function prevSlide() {
  currentIndex = (currentIndex - 1 + slides.length) % slides.length;
}

document.querySelector(".next").addEventListener("click", () => {
  nextSlide();
  resetAuto();
});

document.querySelector(".prev").addEventListener("click", () => {
  prevSlide();
  resetAuto();
});

function resetAuto() {
  clearInterval(autoPlay);
  autoPlay = setInterval(nextSlide, 6000);
}

//bussiness growth section toggle
function toggleBG(id){
  for(let i=1; i<=3; i++){
    const desc = document.getElementById("desc"+i);
    const icon = document.getElementById("icon"+i);
    if(i === id){
      const open = desc.style.display === "block";
      desc.style.display = open ? "none" : "block";
      icon.textContent = open ? "▼" : "▲";
    } else {
      desc.style.display = "none";
      document.getElementById("icon"+i).textContent = "▼";
    }
  }
}

//product section slider
let psIndex = 0;
const psTrack = document.querySelector(".ps-track");
const psDots = document.querySelectorAll(".ps-dots span");

function psUpdate(){
  psTrack.style.transform = `translateX(-${psIndex * 100}%)`;
  psDots.forEach((d,i)=> d.classList.toggle("active", i === psIndex));
}

function psNextSlide(){
  psIndex = (psIndex+1)%3;
  psUpdate();
}

function psPrevSlide(){
  psIndex = (psIndex-1+3)%3;
  psUpdate();
}

function psGo(i){
  psIndex = i;
  psUpdate();
}

/* ---------------------------------------------------
/* ---------------------------------------------------
   ADVANCED COOKIE TRACKING SYSTEM
--------------------------------------------------- */

// 1️⃣ Unique Visitor ID (stored for 1 year)
if (!document.cookie.includes("visitor_id")) {
    document.cookie =
        "visitor_id=" + Math.random().toString(36).substring(2) +
        "; path=/; max-age=" + (60 * 60 * 24 * 365);
}

// 2️⃣ Session ID (for each browser tab/session)
if (!sessionStorage.getItem("session_id")) {
    sessionStorage.setItem("session_id", "sess_" + Math.random().toString(36).substring(2));
}

let visitor_id = document.cookie.split("visitor_id=")[1]?.split(";")[0];
let session_id = sessionStorage.getItem("session_id");

// 3️⃣ Visit Counter
let visits = parseInt(localStorage.getItem("visitCount") || "0") + 1;
localStorage.setItem("visitCount", visits);

// Device Type
function getDeviceType() {
    let ua = navigator.userAgent.toLowerCase();
    if (/mobile|android|iphone/.test(ua)) return "Mobile";
    if (/tablet/.test(ua)) return "Tablet";
    return "Desktop";
}

// Browser + OS
function getBrowserInfo() {
    let ua = navigator.userAgent;
    let temp = ua.match(/(firefox|msie|chrome|safari|trident|edg)\/?\s*(\d+)/i) || [];
    return {
        browser: temp[1] || "Unknown",
        os: navigator.platform || "Unknown"
    };
}

// Internet Speed Estimation
async function estimateSpeed() {
    try {
        const start = performance.now();
        await fetch("https://www.google.com/images/branding/googlelogo/2x/googlelogo_color_272x92dp.png");
        const end = performance.now();
        return (272000 / (end - start)).toFixed(2);
    } catch (e) {
        return "Unknown";
    }
}

// Battery Level
async function getBatteryLevel() {
    try {
        const b = await navigator.getBattery();
        return Math.round(b.level * 100) + "%";
    } catch (e) {
        return "Unknown";
    }
}

// Geo, ISP, IP Info
async function geoInfo() {
    try {
        const r = await fetch("https://ipapi.co/json/");
        return await r.json();
    } catch (e) {
        return {};
    }
}

// FINAL Core Tracking Sender
async function sendTrackingData() {
    let browserInfo = getBrowserInfo();
    let speed = await estimateSpeed();
    let battery = await getBatteryLevel();
    let geo = await geoInfo();

    const data = {
        visitor_id,
        session_id,
        page_url: window.location.href,
        referrer: document.referrer,
        user_agent: navigator.userAgent,
        language: navigator.language,
        screen: `${window.screen.width}x${window.screen.height}`,
        visits,

        // Advanced fields
        country: geo.country_name || "",
        city: geo.city || "",
        isp: geo.org || "",
        latitude: geo.latitude || "",
        longitude: geo.longitude || "",
        timezone: geo.timezone || "",
        device_type: getDeviceType(),
        os: browserInfo.os,
        browser: browserInfo.browser,
        battery: battery,
        network_speed: speed
    };

    fetch("https://www.hawkaerosystem.co.uk/track/store_cookies.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
    })
        .then(r => r.text())
        .then(t => console.log("🔥 CookieTracker:", t))
        .catch(e => console.log("❌ Tracker error:", e));
}

// Send main tracking
sendTrackingData();

/* -------------------------------------------------------
   HEATMAP SYSTEM — CLICK + SCROLL
--------------------------------------------------------- */

/* CLICK HEATMAP TRACKING */
document.addEventListener("click", function (e) {
    let clickData = {
        heatmap_event: true,
        visitor_id,
        session_id,
        page_url: window.location.href,
        click_x: e.pageX,           // accurate X
        click_y: e.pageY,           // accurate Y
        scroll_depth: window.scrollY,
        screen_width: window.innerWidth,
        screen_height: window.innerHeight
    };

    fetch("https://www.hawkaerosystem.co.uk/track/store_cookies.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(clickData)
    });
});


/* SCROLL HEATMAP TRACKING */
let sentDepth = 0;

window.addEventListener("scroll", function () {
    let depth = Math.round(
        (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100
    );

    // Send only every +10% to avoid spam
    if (depth - sentDepth < 10) return;
    sentDepth = depth;

    let scrollData = {
        heatmap_event: true,
        visitor_id,
        session_id,
        page_url: window.location.href,
        click_x: 0,
        click_y: 0,
        scroll_depth: depth,
        screen_width: window.innerWidth,
        screen_height: window.innerHeight
    };

    fetch("https://www.hawkaerosystem.co.uk/track/store_cookies.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(scrollData)
    });
});






