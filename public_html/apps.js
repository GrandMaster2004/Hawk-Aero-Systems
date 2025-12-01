const appScreens = {
  customer: "https://placehold.co/250x500/2c523f/ffffff?text=Customer+App",
  pilot: "https://placehold.co/250x500/1d3557/ffffff?text=Pilot+Access",
  vendor: "https://placehold.co/250x500/283618/ffffff?text=Vendor+Portal",
  sales: "https://placehold.co/250x500/4b3f72/ffffff?text=Sales+Hub",
  technician: "https://placehold.co/250x500/0a9396/ffffff?text=Technician",
  admin: "https://placehold.co/250x500/001219/ffffff?text=Admin+Center",
};

const appsData = [
  { id: "customer", title: "Customer Access", desc: "Initiate, track & manage drone services easily." },
  { id: "pilot", title: "Pilot Access", desc: "Flight logs, mission handling and reporting." },
  { id: "vendor", title: "Vendor Access", desc: "Sales, inventory & dealer operations centralized." },
  { id: "sales", title: "Sales Aggregator", desc: "Lead management, conversion tracking & quoting." },
  { id: "technician", title: "Technician Access", desc: "Diagnostics, repair logs & maintenance workflows." },
  { id: "admin", title: "Admin Access", desc: "Full master control of system & user management." },
];

const appsListContainer = document.getElementById("appsListContainer");
const phoneScreen = document.getElementById("appPhoneScreen");

let activeApp = "customer";

function renderApps(){
  appsListContainer.innerHTML="";
  appsData.forEach(app=>{
    const el = document.createElement("div");
    el.className = "app-card "+(activeApp==app.id ? "active":"");
    el.innerHTML = `
      <div class="app-card-icon"><svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg></div>
      <div>
        <div class="app-card-title">${app.title}</div>
        <div class="app-card-desc">${app.desc}</div>
      </div>
    `;
    el.addEventListener("mouseenter", ()=>{
      activeApp = app.id;
      phoneScreen.style.backgroundImage = `url(${appScreens[app.id]})`;
      renderApps();
    });
    appsListContainer.appendChild(el);
  });
}

phoneScreen.style.backgroundImage = `url(${appScreens[activeApp]})`;
renderApps();
