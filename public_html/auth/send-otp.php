<?php
require __DIR__ . '/../admin/config.php';
header("Content-Type: application/json");

$email = trim($_POST['email'] ?? '');

if (!$email) {
    echo json_encode(["status" => "error", "message" => "Email required"]);
    exit;
}

$otp = rand(100000, 999999);
$expires = date("Y-m-d H:i:s", time() + 300);

$stmt = $conn->prepare("INSERT INTO otp_codes (email, otp, expires_at) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $email, $otp, $expires);
$stmt->execute();

$subject = "Your Hawk Aerosystem OTP";
$message = "Your login OTP is: $otp\n\nIt expires in 5 minutes.";
$headers = "From: no-reply@hawkaerosystem.co.uk";

mail($email, $subject, $message, $headers);

echo json_encode(["status" => "success", "message" => "OTP sent to your email"]);
?>
