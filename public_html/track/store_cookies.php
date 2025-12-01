<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Read JSON input safely (shared hosting compatible)
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// If JSON empty → try POST fallback
if (!$data) {
    $data = $_POST;
}

if (!$data || count($data) == 0) {
    echo "NO_DATA";
    exit;
}

require "../db_config.php";

// ------------------ HEATMAP ------------------
if (isset($data['heatmap_event'])) {

    $stmt = $conn->prepare("
        INSERT INTO heatmap_logs 
        (visitor_id, session_id, page_url, click_x, click_y, scroll_depth, screen_width, screen_height)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssiiii",
        $data['visitor_id'],
        $data['session_id'],
        $data['page_url'],
        $data['click_x'],
        $data['click_y'],
        $data['scroll_depth'],
        $data['screen_width'],
        $data['screen_height']
    );

    $stmt->execute();
    echo "HEATMAP_SAVED";
    exit;
}


// ------------------ COOKIE LOG ------------------
$ip = $_SERVER['REMOTE_ADDR'];

$stmt = $conn->prepare("
INSERT INTO cookie_logs 
(visitor_id, session_id, page_url, referrer, user_agent, language, screen_size, visits, ip,
 country, city, isp, latitude, longitude, timezone, device_type, os, browser, battery, network_speed)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sssssssissssssssssss",
    $data['visitor_id'],
    $data['session_id'],
    $data['page_url'],
    $data['referrer'],
    $data['user_agent'],
    $data['language'],
    $data['screen'],
    $data['visits'],
    $ip,
    $data['country'],
    $data['city'],
    $data['isp'],
    $data['latitude'],
    $data['longitude'],
    $data['timezone'],
    $data['device_type'],
    $data['os'],
    $data['browser'],
    $data['battery'],
    $data['network_speed']
);

$stmt->execute();
echo "SAVED";
?>
