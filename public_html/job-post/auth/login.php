<?php
// login.php - Full page login UI
session_start();
if (isset($_SESSION['user_email'])) {
    header("Location: ../job.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login – Hawk Aerosystem</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body {
    font-family: Inter, sans-serif;
    background: #f5f5f7;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 420px;
    margin: 60px auto;
    background: #fff;
    padding: 28px;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}
h2 { margin-top: 0; text-align:center; }
.tab-row {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}
.tab {
    flex: 1;
    padding: 10px;
    text-align: center;
    background: #eee;
    cursor: pointer;
    border-radius: 8px;
    font-weight: 500;
}
.tab.active {
    background: #111;
    color: #fff;
}
input {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
}
button {
    width: 100%;
    padding: 12px;
    background: #111;
    color: #fff;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}
.debug {
    margin-top: 10px;
    font-size: 14px;
    color: #555;
}
a { text-decoration:none; color:#111; font-weight:500; }
</style>

</head>
<body>

<div class="container">
    <h2>Login</h2>

    <div class="tab-row">
        <div class="tab active" id="t1" onclick="switchTab(1)">OTP Login</div>
        <div class="tab" id="t2" onclick="switchTab(2)">Password Login</div>
    </div>

    <!-- OTP LOGIN -->
    <div id="pane1">
        <input id="emailOtp" type="email" placeholder="Email Address">
        <button onclick="sendOtp()">Send OTP</button>

        <div id="otpBox" style="display:none; margin-top:10px;">
            <input id="otpCode" type="text" maxlength="6" placeholder="Enter OTP">
            <button onclick="verifyOtp()">Verify OTP</button>
        </div>
    </div>

    <!-- PASSWORD LOGIN -->
    <div id="pane2" style="display:none;">
        <input id="passEmail" type="email" placeholder="Email Address">
        <input id="passPassword" type="password" placeholder="Password">
        <button onclick="passwordLogin()">Login</button>
    </div>

    <p style="text-align:center; margin-top:18px;">
        New user? <a href="register.php">Register here</a>
    </p>

    <div id="status" class="debug"></div>
</div>

<script>
function switchTab(n){
    document.getElementById("t1").classList.toggle("active", n==1);
    document.getElementById("t2").classList.toggle("active", n==2);
    document.getElementById("pane1").style.display = n==1 ? "block" : "none";
    document.getElementById("pane2").style.display = n==2 ? "block" : "none";
}

async function sendOtp(){
    let email = document.getElementById("emailOtp").value;
    if(!email) return alert("Enter email");

    let r = await fetch("send-otp.php", {
        method:"POST",
        body:new URLSearchParams({ email, action:"login" })
    });
    let t = await r.text();
    document.getElementById("status").innerText = t;

    let j = null;
    try { j = JSON.parse(t); } catch{}
    if(j && j.status === "success"){
        document.getElementById("otpBox").style.display = "block";
    }
}

async function verifyOtp(){
    let email = document.getElementById("emailOtp").value;
    let otp = document.getElementById("otpCode").value;

    let r = await fetch("verify-otp.php", {
        method:"POST",
        body:new URLSearchParams({ email, otp, action:"login" })
    });
    let t = await r.text();
    document.getElementById("status").innerText = t;

    let j = null;
    try { j = JSON.parse(t); } catch{}
    if(j && j.status==="success"){
        window.location.href = "../job.php";
    }
}

async function passwordLogin(){
    let email = document.getElementById("passEmail").value;
    let password = document.getElementById("passPassword").value;

    let r = await fetch("login.php", {
        method:"POST",
        body:new URLSearchParams({ email, password })
    });
    let t = await r.text();
    document.getElementById("status").innerText = t;

    let j = null;
    try { j = JSON.parse(t); } catch{}
    if(j && j.status==="success"){
        window.location.href = "../job.php";
    }
}
</script>

</body>
</html>
