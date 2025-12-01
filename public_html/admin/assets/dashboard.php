<?php
require 'auth.php';
require 'config.php';

// summary counts
$totalCookies = $conn->query("SELECT COUNT(*) AS c FROM cookie_logs")->fetch_assoc()['c'] ?? 0;
$totalVisitors = $conn->query("SELECT COUNT(DISTINCT visitor_id) AS c FROM cookie_logs")->fetch_assoc()['c'] ?? 0;
$totalSessions = $conn->query("SELECT COUNT(DISTINCT session_id) AS c FROM cookie_logs")->fetch_assoc()['c'] ?? 0;
$totalContacts = $conn->query("SELECT COUNT(*) AS c FROM contact_messages")->fetch_assoc()['c'] ?? 0;
$totalDemo = $conn->query("SELECT COUNT(*) AS c FROM demo_requests")->fetch_assoc()['c'] ?? 0;
$totalDistributor = $conn->query("SELECT COUNT(*) AS c FROM distributor_applications")->fetch_assoc()['c'] ?? 0;

// traffic data (last 7 days)
$trafficLabels = [];
$trafficCounts = [];
$trafficRes = $conn->query("SELECT DATE(timestamp) as d, COUNT(*) as c FROM cookie_logs GROUP BY DATE(timestamp) ORDER BY d ASC LIMIT 7");
if ($trafficRes) {
    while($row = $trafficRes->fetch_assoc()) {
        $trafficLabels[] = $row['d'];
        $trafficCounts[] = (int)$row['c'];
    }
}

// device breakdown from latest 500 logs
$deviceCounts = ['Desktop' => 0, 'Mobile' => 0, 'Other' => 0];
$devRes = $conn->query("SELECT user_agent FROM cookie_logs ORDER BY id DESC LIMIT 500");
if ($devRes) {
    while($row = $devRes->fetch_assoc()) {
        $ua = strtolower($row['user_agent'] ?? '');
        if (strpos($ua, 'mobile') !== false || strpos($ua, 'android') !== false || strpos($ua, 'iphone') !== false) {
            $deviceCounts['Mobile']++;
        } elseif ($ua) {
            $deviceCounts['Desktop']++;
        } else {
            $deviceCounts['Other']++;
        }
    }
}

// last 10 visitors
$recent = $conn->query("SELECT * FROM cookie_logs ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
    <h1 class="page-title">Dashboard</h1>

    <section class="card-grid">
        <div class="card">
            <div class="card-label">Total Logs</div>
            <div class="card-value"><?php echo number_format($totalCookies); ?></div>
        </div>
        <div class="card">
            <div class="card-label">Unique Visitors</div>
            <div class="card-value"><?php echo number_format($totalVisitors); ?></div>
        </div>
        <div class="card">
            <div class="card-label">Sessions</div>
            <div class="card-value"><?php echo number_format($totalSessions); ?></div>
        </div>
        <div class="card">
            <div class="card-label">Contacts</div>
            <div class="card-value"><?php echo number_format($totalContacts); ?></div>
        </div>
        <div class="card">
            <div class="card-label">Demo Requests</div>
            <div class="card-value"><?php echo number_format($totalDemo); ?></div>
        </div>
        <div class="card">
            <div class="card-label">Distributors</div>
            <div class="card-value"><?php echo number_format($totalDistributor); ?></div>
        </div>
    </section>

    <section class="charts-row">
        <div class="chart-card">
            <h2 class="section-title">Traffic (Last 7 Days)</h2>
            <canvas id="trafficChart"></canvas>
        </div>
        <div class="chart-card">
            <h2 class="section-title">Device Breakdown</h2>
            <canvas id="deviceChart"></canvas>
        </div>
    </section>

    <section class="table-section">
        <div class="table-header">
            <h2 class="section-title">Recent Visitors</h2>
            <input type="text" class="table-search" data-target="recentTable" placeholder="Search visitors...">
        </div>
        <table class="table" id="recentTable">
            <thead>
            <tr>
                <th>ID</th>
                <th>Visitor</th>
                <th>Session</th>
                <th>Page</th>
                <th>IP</th>
                <th>Time</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($recent): ?>
                <?php while($r = $recent->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $r['id']; ?></td>
                    <td><?php echo htmlspecialchars($r['visitor_id']); ?></td>
                    <td><?php echo htmlspecialchars($r['session_id']); ?></td>
                    <td><?php echo htmlspecialchars($r['page_url']); ?></td>
                    <td><?php echo htmlspecialchars($r['ip']); ?></td>
                    <td><?php echo $r['timestamp']; ?></td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

<script>
    // data for charts from PHP
    const trafficLabels = <?php echo json_encode($trafficLabels); ?>;
    const trafficData = <?php echo json_encode($trafficCounts); ?>;
    const deviceLabels = <?php echo json_encode(array_keys($deviceCounts)); ?>;
    const deviceData = <?php echo json_encode(array_values($deviceCounts)); ?>;
</script>
<script src="admin.js"></script>
</body>
</html>
