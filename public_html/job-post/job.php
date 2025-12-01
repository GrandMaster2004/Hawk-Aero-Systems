<?php
// job.php - Single-file job listing + login/register + apply UI
require __DIR__ . '/../admin/config.php'; // adjust path if needed
// Note: session-based auth is handled by auth/*.php endpoints (session.php, send-otp.php, verify-otp.php, login.php, logout.php)
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Job Openings – Hawk Aerosystem</title>

  <!-- Optionally include your header.css / footer.css -->
  <link rel="stylesheet" href="/header/header.css" />
  <link rel="stylesheet" href="../footer/footer.css" />

  <style>
  :root{--accent:#111;--muted:#666}
  body{font-family:Inter,system-ui,Arial, sans-serif;margin:0;background:#f5f5f7;color:#111}
  /* Header top */
  .header-top{display:flex;align-items:center;justify-content:space-between;padding:12px 18px;background:#fff;box-shadow:0 6px 18px rgba(0,0,0,0.03);position:sticky;top:0;z-index:70}
  .brand-row{display:flex;align-items:center;gap:12px}
  .brand-row img.logo{height:40px;object-fit:contain;border-radius:6px}
  .header-actions{display:flex;gap:10px;align-items:center}
  .user-pill{background:#000;color:#fff;padding:8px 12px;border-radius:999px;text-decoration:none;cursor:pointer}
  .profile-btn{background:transparent;border:none;padding:6px 8px;font-size:18px;cursor:pointer;display:flex;align-items:center;gap:8px}
  .profile-dropdown{position:absolute;right:18px;top:62px;background:#fff;border:1px solid #eee;border-radius:8px;box-shadow:0 8px 30px rgba(0,0,0,0.08);display:none;min-width:160px;z-index:90}
  .profile-dropdown a{display:block;padding:10px 12px;color:#111;text-decoration:none;border-bottom:1px solid rgba(0,0,0,0.03)}
  .profile-dropdown a:last-child{border-bottom:none}
  .profile-dropdown a:hover{background:#f6f6f8}
  /* jobs */
  .job-container{max-width:1200px;margin:36px auto;padding:10px}
  .page-title{text-align:center;font-size:2.2rem;font-weight:700;margin-bottom:20px}
  .job-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px}
  .job-card{background:#fff;padding:20px;border-radius:14px;border:1px solid rgba(0,0,0,0.06);box-shadow:0 10px 30px rgba(0,0,0,0.04);cursor:pointer;transition:transform .18s,box-shadow .18s}
  .job-card:hover{transform:translateY(-6px);box-shadow:0 18px 50px rgba(0,0,0,0.08)}
  .job-card h3{margin:0 0 8px;font-size:1.15rem}
  .job-card p{margin:0;color:var(--muted);font-size:.95rem}
  /* job popup */
  .job-popup-overlay{position:fixed;inset:0;display:none;background:rgba(0,0,0,.55);justify-content:center;align-items:flex-end;z-index:9999}
  .job-popup{width:100%;max-width:820px;background:rgba(255,255,255,.98);border-radius:18px 18px 8px 8px;padding:22px;max-height:92vh;overflow:auto;box-shadow:0 -20px 50px rgba(0,0,0,0.2)}
  .popup-close{float:right;border:none;background:#111;color:#fff;width:40px;height:40px;border-radius:50%;cursor:pointer}
  /* apply form */
  .apply-form{display:none;margin-top:14px;background:#fff;padding:14px;border-radius:12px;border:1px solid rgba(0,0,0,.04)}
  .apply-form input,.apply-form textarea{width:100%;padding:10px 12px;margin-bottom:8px;border-radius:8px;border:1px solid #ddd}
  .apply-btn{padding:12px 14px;border-radius:999px;background:var(--accent);color:#fff;border:none;cursor:pointer;font-weight:600}
  /* login overlay */
  .login-overlay{position:fixed;inset:0;display:none;justify-content:center;align-items:center;background:rgba(0,0,0,.5);z-index:10000}
  .login-box{width:460px;max-width:96%;background:#fff;padding:18px;border-radius:12px;box-shadow:0 12px 40px rgba(0,0,0,.18)}
  .tab-row{display:flex;gap:8px;margin-bottom:12px}
  .tab{flex:1;padding:10px;text-align:center;border-radius:8px;cursor:pointer;border:1px solid #eee}
  .tab.active{background:var(--accent);color:#fff;border-color:var(--accent)}
  .small{font-size:.9rem;color:var(--muted);margin-bottom:8px}
  .debug{font-size:.85rem;color:#777;margin-top:8px;white-space:pre-wrap}
  /* responsive */
  @media(max-width:640px){.job-container{margin:14px}.login-box{padding:14px}}
  </style>
</head>
<body>

<!-- header area (we will replace with header partial if available) -->

  <div class="header-top">
    <div class="brand-row">
      <!-- use uploaded local logo per developer instruction -->
      <img src="/mnt/data/ffdbda6b-1059-47da-a49e-1c871ddd33b1.png" class="logo" alt="Hawk Aerosystem">
      <div style="font-weight:700">Hawk Aerosystem Careers</div>
    </div>
    <div class="header-actions" id="headerActions">
      <button class="apply-btn" id="openLoginCta" onclick="showLogin()">Login / Register</button>
    </div>
  </div>
</div>

<!-- main content -->
<div class="job-container">
  <h1 class="page-title">Current Job Openings</h1>

  <div class="job-grid">
    <?php
      $jobs = $conn->query("SELECT * FROM jobs ORDER BY id DESC");
      while ($j = $jobs->fetch_assoc()):
        $title = htmlspecialchars($j['title'], ENT_QUOTES);
        $loc = htmlspecialchars($j['location'], ENT_QUOTES);
        $type = htmlspecialchars($j['type'], ENT_QUOTES);
        $salary = htmlspecialchars($j['salary'], ENT_QUOTES);
        $overview = json_encode($j['overview']);
        $resp = json_encode(array_filter(array_map('trim', explode("\n", $j['responsibilities']))));
        $req = json_encode(array_filter(array_map('trim', explode("\n", $j['requirements']))));
    ?>
      <div class="job-card" onclick='openJobPopup({
          title: <?= json_encode($title) ?>,
          location: <?= json_encode($loc) ?>,
          type: <?= json_encode($type) ?>,
          salary: <?= json_encode($salary) ?>,
          overview: <?= $overview ?>,
          responsibilities: <?= $resp ?>,
          requirements: <?= $req ?>
        })'>
        <h3><?= $title ?></h3>
        <p><?= $loc ?> • <?= $type ?> • <?= $salary ?></p>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- job popup -->
<div class="job-popup-overlay" id="jobPopup" role="dialog" aria-modal="true" aria-hidden="true">
  <div class="job-popup">
    <button class="popup-close" onclick="closeJobPopup()">×</button>
    <h1 id="popupTitle"></h1>
    <p id="popupMeta" class="small"></p>

    <div>
      <h3>Overview</h3>
      <p id="popupOverview"></p>
    </div>

    <div>
      <h3>Responsibilities</h3>
      <ul id="popupResp"></ul>
    </div>

    <div>
      <h3>Requirements</h3>
      <ul id="popupReq"></ul>
    </div>

    <button class="apply-btn" onclick="openApplyForm()">Apply Now</button>

    <div class="apply-form" id="applyForm">
      <h3>Apply for this job</h3>
      <p class="small">Position: <strong id="applyJobTitle"></strong></p>

      <form id="applyJobForm" enctype="multipart/form-data">
        <input type="hidden" id="jobTitleField" name="job_title">
        <input id="appFullName" type="text" name="full_name" placeholder="Full name" required>
        <input id="appEmail" type="email" name="email" placeholder="Email address" required>
        <input id="appPhone" type="text" name="phone" placeholder="Phone number" required>
        <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
        <textarea name="message" rows="4" placeholder="Why should we hire you?"></textarea>
        <div style="margin-top:8px"><button type="submit" class="apply-btn">Submit Application</button></div>
      </form>

      <div id="statusMsg" class="debug"></div>
    </div>
  </div>
</div>

<!-- login/register overlay -->
<div class="login-overlay" id="loginOverlay" aria-hidden="true">
  <div class="login-box" role="dialog" aria-modal="true">
    <button class="close-login" onclick="closeLogin()">×</button>
    <h2 id="authTitle">Login</h2>

    <div class="tab-row">
      <div class="tab active" id="tab-login" onclick="switchTab('login')">OTP Login</div>
      <div class="tab" id="tab-password" onclick="switchTab('password')">Password Login</div>
      <div class="tab" id="tab-register" onclick="switchTab('register')">Register</div>
    </div>

    <!-- OTP pane -->
    <div id="pane-login">
      <p class="small">Enter email to receive a one-time code (OTP).</p>
      <form id="emailLoginForm">
        <input id="loginEmail" type="email" placeholder="Email address" required>
        <div style="margin-top:8px"><button class="apply-btn" type="submit">Send OTP</button></div>
      </form>

      <form id="otpVerifyForm" style="display:none;margin-top:8px">
        <input id="otpCode" placeholder="Enter OTP" maxlength="6" required>
        <div style="margin-top:8px"><button class="apply-btn" type="submit">Verify OTP</button></div>
      </form>
    </div>

    <!-- password pane -->
    <div id="pane-password" style="display:none">
      <p class="small">Login with email and password</p>
      <form id="passwordLoginForm">
        <input id="passEmail" type="email" placeholder="Email address" required>
        <input id="passPassword" type="password" placeholder="Password" required>
        <div style="margin-top:8px"><button class="apply-btn" type="submit">Login</button></div>
      </form>
    </div>

    <!-- register pane -->
    <div id="pane-register" style="display:none">
      <p class="small">Register with email + password. We'll send OTP to verify.</p>
      <form id="registerForm">
        <input id="regName" type="text" placeholder="Full name" required>
        <input id="regEmail" type="email" placeholder="Email address" required>
        <input id="regPassword" type="password" placeholder="Choose password" required>
        <div style="margin-top:8px"><button class="apply-btn" type="submit">Register (send OTP)</button></div>
      </form>

      <form id="registerVerifyForm" style="display:none;margin-top:8px">
        <input id="regOtpCode" placeholder="Enter OTP" maxlength="6" required>
        <div style="margin-top:8px"><button class="apply-btn" type="submit">Verify & Complete</button></div>
      </form>
    </div>

    <div id="authDebug" class="debug" aria-live="polite"></div>
  </div>
</div>

<script>
/* ---------- Helpers ---------- */
function safeJSONParse(t){
  try { return JSON.parse(t); } catch(e){ console.warn('JSON parse failed', e, t); return null; }
}
function show(el){ if(el) el.style.display='block'; }
function hide(el){ if(el) el.style.display='none'; }
function $(id){ return document.getElementById(id); }

/* ---------- Job popup ---------- */
let currentJobTitle = '';
function openJobPopup(data){
  currentJobTitle = data.title || '';
  $('popupTitle').innerText = data.title || '';
  $('popupMeta').innerText = (data.location||'') + ' • ' + (data.type||'') + ' • ' + (data.salary||'');
  $('popupOverview').innerText = data.overview || '';
  $('popupResp').innerHTML = (data.responsibilities||[]).map(i=>`<li>${i}</li>`).join('');
  $('popupReq').innerHTML = (data.requirements||[]).map(i=>`<li>${i}</li>`).join('');
  $('jobPopup').style.display = 'flex';
  hide($('applyForm'));
  // if logged in, show apply form automatically to make it clear it's available
  if (window.LOGGED_USER) show($('applyForm'));
}
function closeJobPopup(){ $('jobPopup').style.display='none'; }

/* ---------- Auth UI ---------- */
function showLogin(){ $('loginOverlay').style.display='flex'; $('loginOverlay').removeAttribute('aria-hidden'); }
function closeLogin(){ $('loginOverlay').style.display='none'; $('loginOverlay').setAttribute('aria-hidden','true'); }
function switchTab(tab){
  ['login','password','register'].forEach(t=>{
    $('tab-'+t).classList.toggle('active', t===tab);
    $('pane-'+t).style.display = (t===tab ? 'block' : 'none');
  });
  hide($('otpVerifyForm')); hide($('registerVerifyForm'));
  $('authDebug').innerText = '';
}

/* ---------- Session refresh (show header user or login) ---------- */
async function refreshAuthUI(){
  try{
    let r = await fetch('auth/session.php');
    let j = await r.json();
    const header = document.getElementById('headerActions');
    header.innerHTML = '';
    // inject a profile/action area into the header itself AND into the header partial if you fetch it
    if (j.logged) {
      window.LOGGED_USER = j.email;
      window.LOGGED_NAME = j.name || '';
      // show profile icon with dropdown
      const wrapper = document.createElement('div');
      wrapper.style.position = 'relative';
      wrapper.innerHTML = `
        <button id="profileBtn" class="profile-btn" aria-haspopup="true" aria-expanded="false">👤 <span style="font-size:13px">${escapeHtml(j.name || j.email)}</span></button>
        <div id="profileDropdown" class="profile-dropdown" role="menu">
          <a href="/profile.php">Profile</a>
          <a href="auth/logout.php" id="logoutLink">Logout</a>
        </div>
      `;
      header.appendChild(wrapper);
      // event handlers
      document.getElementById('profileBtn').addEventListener('click', function(e){
        const dd = document.getElementById('profileDropdown');
        const open = dd.style.display === 'block';
        dd.style.display = open ? 'none' : 'block';
      });
      // close dropdown when clicking outside
      document.addEventListener('click', function(ev){
        const dd = document.getElementById('profileDropdown');
        const btn = document.getElementById('profileBtn');
        if (!dd) return;
        if (btn && btn.contains(ev.target)) return;
        if (dd && !dd.contains(ev.target)) dd.style.display = 'none';
      });
      autofillApplyForm();
    } else {
      window.LOGGED_USER = null;
      window.LOGGED_NAME = null;
      header.innerHTML = `<button class="apply-btn" id="openLoginCta" onclick="showLogin()">Login / Register</button>`;
    }
  }catch(err){ console.error('session fetch failed',err); }
}
function escapeHtml(s){ return String(s||'').replace(/[&<>"']/g, function(m){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];}); }
refreshAuthUI();

/* ---------- Autofill logic ---------- */
function autofillApplyForm(){
  const email = window.LOGGED_USER || localStorage.getItem('loggedUser');
  const name = window.LOGGED_NAME || localStorage.getItem('loggedName');
  if (!email) return;
  const eInput = $('appEmail');
  const nInput = $('appFullName');
  if (eInput && !eInput.value) eInput.value = email;
  if (nInput && !nInput.value && name) nInput.value = name;
}

/* ensure apply form is visible *after* login when job popup is open */
function openApplyForm(){
  if (!window.LOGGED_USER) { showLogin(); return; }
  show($('applyForm'));
  $('applyJobTitle').innerText = currentJobTitle;
  $('jobTitleField').value = currentJobTitle;
  autofillApplyForm();
}

/* ---------- Submit application ---------- */
$('applyJobForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const form = e.currentTarget;
  const fd = new FormData(form);
  if (window.LOGGED_USER && !fd.get('email')) fd.set('email', window.LOGGED_USER);
  const res = await fetch('job-apply.php', { method:'POST', body: fd });
  const raw = await res.text();
  let j = safeJSONParse(raw);
  if (!j) {
    $('statusMsg').innerText = 'Unexpected server response. See console for details.';
    console.log('Raw apply response:', raw);
    return;
  }
  $('statusMsg').innerHTML = j.status === 'success' ? "<span style='color:green'>Application submitted</span>" : "<span style='color:red'>Error: "+j.message+"</span>";
  if (j.status === 'success') form.reset();
});

/* ---------- OTP login flow ---------- */
$('emailLoginForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const email = $('loginEmail').value.trim();
  if (!email) return;
  $('authDebug').innerText = 'Sending OTP...';
  const r = await fetch('auth/send-otp.php', {
    method:'POST', body: new URLSearchParams({ email, action: 'login' })
  });
  const txt = await r.text();
  $('authDebug').innerText = txt;
  const j = safeJSONParse(txt) || {status:'error', message:'Invalid response'};
  if (j.status === 'success') {
    show($('otpVerifyForm'));
    $('authDebug').innerText = 'OTP sent — check your email.';
  } else {
    $('authDebug').innerText = 'Error: ' + j.message;
  }
});

$('otpVerifyForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const email = $('loginEmail').value.trim();
  const otp = $('otpCode').value.trim();
  if (!email || !otp) return;
  $('authDebug').innerText = 'Verifying...';
  const r = await fetch('auth/verify-otp.php', { method:'POST', body: new URLSearchParams({ email, otp, action: 'login' }) });
  const txt = await r.text();
  $('authDebug').innerText = txt;
  const j = safeJSONParse(txt) || {status:'error', message:'Invalid response'};
  if (j.status === 'success') {
    closeLogin(); refreshAuthUI(); localStorage.setItem('loggedUser', email); if (j.name) localStorage.setItem('loggedName', j.name);
    alert('Logged in');
  } else {
    $('authDebug').innerText = 'Verify error: ' + j.message;
  }
});

/* ---------- Password login ---------- */
$('passwordLoginForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const email = $('passEmail').value.trim();
  const pw = $('passPassword').value;
  $('authDebug').innerText = 'Logging in...';
  const r = await fetch('auth/login.php', { method:'POST', body: new URLSearchParams({ email, password: pw }) });
  const txt = await r.text();
  $('authDebug').innerText = txt;
  const j = safeJSONParse(txt) || {status:'error', message:'Invalid response'};
  if (j.status === 'success') {
    closeLogin(); refreshAuthUI(); localStorage.setItem('loggedUser', email); if (j.name) localStorage.setItem('loggedName', j.name);
    alert('Logged in');
  } else {
    $('authDebug').innerText = 'Login error: ' + j.message;
  }
});

/* ---------- Register (send OTP with temp password) ---------- */
$('registerForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const name = $('regName').value.trim();
  const email = $('regEmail').value.trim();
  const pw = $('regPassword').value;
  if (!name || !email || !pw) return;
  $('authDebug').innerText = 'Sending registration OTP...';
  const r = await fetch('auth/send-otp.php', { method:'POST', body: new URLSearchParams({ email, action:'register', password: pw, name }) });
  const txt = await r.text();
  $('authDebug').innerText = txt;
  const j = safeJSONParse(txt) || {status:'error', message:'Invalid response'};
  if (j.status === 'success') {
    show($('registerVerifyForm'));
    $('authDebug').innerText = 'OTP sent. Enter OTP to complete registration.';
  } else {
    $('authDebug').innerText = 'Error: ' + j.message;
  }
});

$('registerVerifyForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const email = $('regEmail').value.trim();
  const otp = $('regOtpCode').value.trim();
  if (!email || !otp) return;
  $('authDebug').innerText = 'Completing registration...';
  const r = await fetch('auth/verify-otp.php', { method:'POST', body: new URLSearchParams({ email, otp, action:'register' }) });
  const txt = await r.text();
  $('authDebug').innerText = txt;
  const j = safeJSONParse(txt) || {status:'error', message:'Invalid response'};
  if (j.status === 'success') {
    closeLogin(); refreshAuthUI(); localStorage.setItem('loggedUser', email); if (j.name) localStorage.setItem('loggedName', j.name);
    alert('Registration complete & logged in');
  } else {
    $('authDebug').innerText = 'Verify error: ' + j.message;
  }
});

/* enable accessibility closing of overlays with Escape */
document.addEventListener('keydown', function(e){
  if (e.key === 'Escape') {
    closeLogin(); closeJobPopup();
  }
});

/* init default tab */
switchTab('login');
</script>

<!-- optional site script -->
<script src="../script.js"></script>
</body>
</html>
