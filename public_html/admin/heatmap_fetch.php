<?php
require 'auth.php';
require 'config.php';

$page = $_GET['page'] ?? "";

if (!$page) {
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("
    SELECT 
        click_x, click_y, scroll_depth, screen_width, screen_height,
        COUNT(*) as intensity
    FROM heatmap_logs
    WHERE page_url = ?
    GROUP BY click_x, click_y, scroll_depth
");

$stmt->bind_param("s", $page);
$stmt->execute();
$res = $stmt->get_result();

$data = [];

while ($r = $res->fetch_assoc()) {
    $data[] = [
        "click_x" => intval($r['click_x']),
        "click_y" => intval($r['click_y']),
        "scroll_depth" => intval($r['scroll_depth']),
        "screen_width" => intval($r['screen_width']),
        "screen_height" => intval($r['screen_height']),
        "intensity" => intval($r['intensity'])
    ];
}

echo json_encode($data);
?>
