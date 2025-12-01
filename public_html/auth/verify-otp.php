<?php
require __DIR__ . '/../admin/config.php';
session_start();
header("Content-Type: application/json");

$email = trim($_POST['email'] ?? '');
$otp   = trim($_POST['otp'] ?? '');

if (!$email || !$otp) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT * FROM otp_codes
    WHERE email = ? AND otp = ? AND expires_at > NOW()
    ORDER BY id DESC LIMIT 1
");
$stmt->bind_param("ss", $email, $otp);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    echo json_encode(["status" => "error", "message" => "Invalid or expired OTP"]);
    exit;
}

$conn->query("INSERT IGNORE INTO users (email) VALUES ('$email')");
$_SESSION['user_email'] = $email;

echo json_encode(["status" => "success", "message" => "Login successful"]);
?>
