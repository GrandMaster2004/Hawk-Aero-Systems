<?php
header("Content-Type: application/json");
session_start();

// Default response
$response = [
    "logged" => false,
    "email"  => null,
    "name"   => null
];

// If no session, return default JSON
if (!isset($_SESSION['user_email'])) {
    echo json_encode($response);
    exit;
}

$email = $_SESSION['user_email'];

// Load DB
require __DIR__ . '/../../admin/config.php';

$stmt = $conn->prepare("SELECT name, email FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();

    $response["logged"] = true;
    $response["email"]  = $row["email"];
    $response["name"]   = $row["name"] ?? null; // may be NULL
}

echo json_encode($response);
exit;
?>
