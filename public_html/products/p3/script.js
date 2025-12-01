let currentIndex = 0;
const slides = document.querySelectorAll(".slide");
let autoPlay = setInterval(nextSlide, 6000);

// Helper: try multiple paths to fetch a resource (useful for nested folders)
function fetchWithFallback(filename) {
  const candidates = [
    filename,
    `../${filename}`,
    `../../${filename}`,
    `/${filename}`,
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

// Load header (use relative paths that work from any subfolder)
fetchWithFallback('header/header.html')
  .then(data => {
    document.getElementById("header-placeholder").innerHTML = data;
  })
  .catch(err => console.log(err));

// Load TCO Calculator
fetchWithFallback('tco.html')
  .then(data => {
    // Extract the content between container div
    const parser = new DOMParser();
    const doc = parser.parseFromString(data, 'text/html');
    const container = doc.querySelector('.container');
    const placeholder = document.getElementById('tco-placeholder');
    if (container && placeholder) {
      // Create a root wrapper so embedded styles can be scoped and layout correctly
      const root = document.createElement('div');
      root.className = 'tco-embed-root';
      // Clone the container node to preserve structure and append
      const cloned = container.cloneNode(true);
      // Ensure the inner container does not exceed available width when embedded
      cloned.style.maxWidth = '100%';
      cloned.style.margin = '0 auto';
      root.appendChild(cloned);
      // Replace placeholder content with the root
      placeholder.innerHTML = '';
      placeholder.appendChild(root);
      // If tco script provides an init hook, call it after a short delay to ensure it's loaded
      setTimeout(() => {
        try { if (window.tcoInit) window.tcoInit(); } catch(e){ console.error('tco init failed', e); }
      }, 50);
    }
  })
  .catch(err => console.log(err));

// Load footer (inject only the <footer> element from footer.html)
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
  .catch(err => console.log('Footer load error', err));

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



    
    // Setup demo modal functionality
    // Give a small delay to ensure DOM is fully loaded
    setTimeout(() => {
      const demoBtn = document.getElementById('demoBtn');
      const modal = document.getElementById('demoModal');
      const closeBtn = modal?.querySelector('.close-modal');
      const form = document.getElementById('demoForm');
      
      // Setup demo button click handler
      if (demoBtn && modal) {
        demoBtn.addEventListener('click', () => {
          console.log('Demo button clicked'); // Debug log
          modal.style.display = 'flex';
          document.body.style.overflow = 'hidden';
        });
      }

      // Setup modal close functionality
      if (closeBtn && modal) {
        closeBtn.addEventListener('click', () => {
          modal.style.display = 'none';
          document.body.style.overflow = 'auto';
        });
      }

      // Close on outside click
      if (modal) {
        modal.addEventListener('click', (e) => {
          if (e.target === modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
          }
        });
      }

      // Setup form submission
      if (form && modal) {
        form.addEventListener('submit', (e) => {
          e.preventDefault();
          alert('Thank you! We will contact you soon to schedule your demo.');
          modal.style.display = 'none';
          document.body.style.overflow = 'auto';
        });
      }

      // Debug logs to check element existence
      console.log('Demo button found:', !!demoBtn);
      console.log('Modal found:', !!modal);
      console.log('Close button found:', !!closeBtn);
      console.log('Form found:', !!form);
    }, 100);


    document.addEventListener("DOMContentLoaded", () => {
  const btn = document.querySelector(".menu-toggle");
  const menu = document.querySelector(".mobile-menu");

  btn.addEventListener("click", () => {
    menu.classList.toggle("active");
  });
});


