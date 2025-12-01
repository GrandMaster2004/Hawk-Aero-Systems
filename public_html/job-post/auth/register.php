<?php
session_start();
if (isset($_SESSION['user_email'])) {
    header("Location: ../job.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register – Hawk Aerospace</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body{font-family:Inter, sans-serif;background:#f5f5f7;margin:0}
.container{
  max-width:420px;margin:60px auto;background:#fff;
  padding:26px;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.08)
}
h2{text-align:center}
input,button{
  width:100%;padding:12px;margin-bottom:12px;
  border-radius:8px;border:1px solid #ccc
}
button{
  background:#111;color:#fff;font-weight:600;border:none;cursor:pointer
}
</style>
</head>
<body>

<div class="container">
<h2>Create Account</h2>

<input id="name" type="text" placeholder="Full Name">
<input id="email" type="email" placeholder="Email Address">
<input id="password" type="password" placeholder="Choose Password">

<button onclick="sendRegOtp()">Register</button>

<div id="otpBox" style="display:none; margin-top:14px;">
    <input id="regOtp" type="text" maxlength="6" placeholder="Enter OTP">
    <button onclick="verifyReg()">Verify & Complete</button>
</div>

<p style="text-align:center;margin-top:16px;">
    Already have an account? <a href="login.php">Login</a>
</p>

<div id="status"></div>
</div>


<script>
async function sendRegOtp(){
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    let r = await fetch("send-otp.php", {
        method:"POST",
        body:new URLSearchParams({ name, email, password, action:"register" })
    });

    let t = await r.text();
    document.getElementById("status").innerText = t;

    let j = null;
    try{ j = JSON.parse(t); }catch{}

    if(j && j.status === "success"){
        document.getElementById("otpBox").style.display = "block";
    }
}

async function verifyReg(){
    let email = document.getElementById("email").value;
    let otp = document.getElementById("regOtp").value;

    let r = await fetch("verify-otp.php", {
        method:"POST",
        body:new URLSearchParams({ email, otp, action:"register" })
    });

    let t = await r.text();
    document.getElementById("status").innerText = t;

    let j = null;
    try{ j = JSON.parse(t); }catch{}

    if(j && j.status === "success"){
        window.location.href = "../job.php";
    }
}
</script>

</body>
</html>
