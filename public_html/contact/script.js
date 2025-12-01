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
      const demoBtn = document.getElementById('demoBtn');
      const modal = document.getElementById('demoModal');
      const closeBtn = modal?.querySelector('.close-modal');
      const form = document.getElementById('demoForm');

      if (demoBtn && modal) {
        demoBtn.addEventListener('click', () => {
          modal.style.display = 'flex';
          document.body.style.overflow = 'hidden';
        });
      }

      if (closeBtn && modal) {
        closeBtn.addEventListener('click', () => {
          modal.style.display = 'none';
          document.body.style.overflow = 'auto';
        });
      }

      if (modal) {
        modal.addEventListener('click', (e) => {
          if (e.target === modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
          }
        });
      }

      if (form && modal) {
  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(form);

    const res = await fetch("http://localhost:5000/api/submit-demo", {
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


