<?php
header("Content-Type: application/json");
require __DIR__ . '/../../admin/config.php';
require __DIR__ . '/../../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status'=>'error','message'=>'Invalid method']); exit;
}

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$action = $_POST['action'] ?? 'login'; // login or register
$password = $_POST['password'] ?? '';
$name = $_POST['name'] ?? '';

if (!$email) { echo json_encode(['status'=>'error','message'=>'Invalid email']); exit; }

$otp = str_pad(rand(0,999999),6,'0',STR_PAD_LEFT);
$expires = (new DateTime())->modify('+10 minutes')->format('Y-m-d H:i:s');
$temp_hash = null;
if ($action === 'register' && !empty($password)) {
    $temp_hash = password_hash($password, PASSWORD_DEFAULT);
}

// Save OTP (upsert)
$stmt = $conn->prepare("INSERT INTO otp_codes (email, otp, temp_password_hash, expires_at) VALUES (?, ?, ?, ?)
  ON DUPLICATE KEY UPDATE otp=VALUES(otp), temp_password_hash=VALUES(temp_password_hash), expires_at=VALUES(expires_at), created_at=CURRENT_TIMESTAMP");
if (!$stmt) { echo json_encode(['status'=>'error','message'=>'DB prepare failed: '.$conn->error]); exit; }
$stmt->bind_param('ssss', $email, $otp, $temp_hash, $expires);
if (!$stmt->execute()) { echo json_encode(['status'=>'error','message'=>'DB execute failed: '.$stmt->error]); exit; }
$stmt->close();

// send email (update SMTP settings)
try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.hawkaerosystem.co.uk'; // update if needed
    $mail->SMTPAuth = true;
    $mail->Username = 'form@hawkaerosystem.co.uk';
    $mail->Password = 'aeronautics123@#'; // move to secure config
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;

    $mail->setFrom('form@hawkaerosystem.co.uk', 'Hawk Careers');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = "Your Hawk Careers OTP";
    $mail->Body = "<h3>Your OTP is <strong>{$otp}</strong></h3><p>Valid for 10 minutes.</p>";

    $mail->send();
    echo json_encode(['status'=>'success','message'=>'OTP sent to email']);
} catch (Exception $e) {
    // still return success if you want OTP to be usable for testing; but here we return error
    echo json_encode(['status'=>'error','message'=>'Mailer error: '.$mail->ErrorInfo]);
}
