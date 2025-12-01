// Escape HTML
function escapeHtml(str) {
  return String(str || "").replace(/[&<>"']/g, function (m) {
    return {
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      "\"": "&quot;",
      "'": "&#39;"
    }[m];
  });
}

// Load login state in global header
async function loadHeaderAuthBox() {
  const box = document.getElementById("headerAuthBox");
  if (!box) return;

  try {
    let res = await fetch("/job-post/auth/session.php");
    let j = await res.json();

    box.innerHTML = ""; // clear previous content

    if (j.logged) {
      // Logged-in UI
      const name = escapeHtml(j.name || j.email);
      const firstName = name.split(" ")[0];

      box.innerHTML = `
        <div class="profile-icon" onclick="toggleHeaderProfile()">
          👤
        </div>

        <div class="profile-dropdown" id="headerProfileMenu">
          <a><b>${firstName}</b></a>
          <a href="/job-post/auth/logout.php">Logout</a>
        </div>
      `;
    } else {
      // Not logged in UI
      box.innerHTML = `
        <button class="demo-btn" onclick="navigateTo('/job-post/job.php?login=1')">
            Login / Register
        </button>
      `;
    }

  } catch (err) {
    console.error("Header session load failed:", err);
  }
}

// toggle dropdown
function toggleHeaderProfile() {
  const menu = document.getElementById("headerProfileMenu");
  if (!menu) return;
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

// close profile menu when clicking outside
document.addEventListener("click", (e) => {
  const menu = document.getElementById("headerProfileMenu");
  if (!menu) return;

  if (!menu.contains(e.target) && !e.target.classList.contains("profile-icon")) {
    menu.style.display = "none";
  }
});

// Initialize
loadHeaderAuthBox();
