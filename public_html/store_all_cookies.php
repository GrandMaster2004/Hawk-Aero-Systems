<?php
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

// DB Connection
$conn = new mysqli("localhost", "root", "", "analytics_db");

$stmt = $conn->prepare("
INSERT INTO cookie_logs (
    tracking_id, session_id, first_visit, last_visit, pages_viewed,
    referrer, history, utm_source, utm_medium, utm_campaign, utm_content,
    device, page_url, timestamp, ip, user_agent
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, FROM_UNIXTIME(?), ?, ?)
");

$stmt->bind_param(
    "sssisssssssssiss",
    $data["tracking_id"],
    $data["session_id"],
    $data["first_visit"],
    $data["last_visit"],
    $data["pages_viewed"],
    $data["referrer"],
    $data["history"],
    $data["utm_source"],
    $data["utm_medium"],
    $data["utm_campaign"],
    $data["utm_content"],
    $data["device"],
    $data["page_url"],
    $data["timestamp"] / 1000,
    $_SERVER['REMOTE_ADDR'],
    $_SERVER['HTTP_USER_AGENT']
);

$stmt->execute();

echo json_encode(["success" => true]);
?>
