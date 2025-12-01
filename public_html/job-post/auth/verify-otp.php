<?php
header("Content-Type: application/json");
require __DIR__ . '/../../admin/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status'=>'error','message'=>'Invalid method']); exit;
}

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$otp = trim($_POST['otp'] ?? '');
$action = $_POST['action'] ?? 'login';

if (!$email || !$otp) { echo json_encode(['status'=>'error','message'=>'Missing fields']); exit; }

$stmt = $conn->prepare("SELECT otp, temp_password_hash, expires_at FROM otp_codes WHERE email=? LIMIT 1");
if (!$stmt) { echo json_encode(['status'=>'error','message'=>'DB prepare failed: '.$conn->error]); exit; }
$stmt->bind_param("s",$email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { echo json_encode(['status'=>'error','message'=>'No OTP found']); exit; }
$row = $res->fetch_assoc();
$stmt->close();

$now = new DateTime();
$expires = new DateTime($row['expires_at']);
if ($now > $expires) { echo json_encode(['status'=>'error','message'=>'OTP expired']); exit; }
if ($row['otp'] !== $otp) { echo json_encode(['status'=>'error','message'=>'Invalid OTP']); exit; }

if ($action === 'register') {
    $temp_hash = $row['temp_password_hash'];
    if (empty($temp_hash)) { echo json_encode(['status'=>'error','message'=>'No password provided']); exit; }
    // create user
    $stmt2 = $conn->prepare("INSERT INTO users (provider, email, password_hash, name) VALUES ('email', ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name)");
    if (!$stmt2) { echo json_encode(['status'=>'error','message'=>'DB prepare failed: '.$conn->error]); exit; }
    $name = $_POST['name'] ?? null;
    $stmt2->bind_param("sss", $email, $temp_hash, $name);
    if (!$stmt2->execute()) { echo json_encode(['status'=>'error','message'=>'DB execute failed: '.$stmt2->error]); exit; }
    $stmt2->close();

    // remove otp
    $stmt3 = $conn->prepare("DELETE FROM otp_codes WHERE email=?");
    if ($stmt3) { $stmt3->bind_param("s",$email); $stmt3->execute(); $stmt3->close(); }

    $_SESSION['user_email'] = $email;
    echo json_encode(['status'=>'success','message'=>'Registration complete and logged in']);
    exit;
}

// action = login
// ensure user exists (create if not)
$stmt4 = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt4->bind_param("s",$email);
$stmt4->execute();
$res4 = $stmt4->get_result();
if ($res4->num_rows === 0) {
    $stmt5 = $conn->prepare("INSERT INTO users (provider,email) VALUES ('email',?)");
    $stmt5->bind_param("s",$email);
    $stmt5->execute();
    $stmt5->close();
}
$stmt4->close();

// delete otp row
$stmtDel = $conn->prepare("DELETE FROM otp_codes WHERE email=?");
if ($stmtDel) { $stmtDel->bind_param("s",$email); $stmtDel->execute(); $stmtDel->close(); }

// login via session
$_SESSION['user_email'] = $email;
echo json_encode(['status'=>'success','message'=>'OTP verified — logged in']);
