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

// traffic past 7 days
$trafficLabels = [];
$trafficCounts = [];
$trafficRes = $conn->query("
    SELECT DATE(timestamp) as d, COUNT(*) as c 
    FROM cookie_logs 
    GROUP BY DATE(timestamp) 
    ORDER BY d ASC 
    LIMIT 7
");
while ($row = $trafficRes->fetch_assoc()) {
    $trafficLabels[] = $row['d'];
    $trafficCounts[] = (int)$row['c'];
}

// device breakdown
$deviceCounts = ['Desktop' => 0, 'Mobile' => 0, 'Other' => 0];
$devRes = $conn->query("SELECT user_agent FROM cookie_logs ORDER BY id DESC LIMIT 500");
while($row = $devRes->fetch_assoc()) {
    $ua = strtolower($row['user_agent']);
    if (strpos($ua, 'mobile') !== false || strpos($ua, 'android') !== false || strpos($ua, 'iphone') !== false) {
        $deviceCounts['Mobile']++;
    } elseif ($ua) {
        $deviceCounts['Desktop']++;
    } else {
        $deviceCounts['Other']++;
    }
}

// recent 10
$recent = $conn->query("SELECT * FROM cookie_logs ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* ================================
   EXTRA UI UPGRADES FOR DASHBOARD
   ================================ */

.page-title {
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 25px;
}

.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: var(--card-bg);
    padding: 22px;
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    transition: 0.2s ease;
    border: 1px solid var(--border);
}
.card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}

.card-label {
    font-size: 14px;
    opacity: .7;
}
.card-value {
    font-size: 30px;
    font-weight: 700;
    margin-top: 6px;
}

.charts-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-bottom: 40px;
}
.chart-card {
    background: var(--card-bg);
    padding: 20px;
    border-radius: 12px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
}
.section-title {
    font-size: 20px;
    margin-bottom: 14px;
    font-weight: 600;
}

.table-section {
    margin-top: 20px;
}
.table-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    align-items: center;
}

.table-search {
    padding: 9px 12px;
    width: 240px;
    border-radius: 6px;
    border: 1px solid var(--border);
    background: var(--card-bg);
}

@media (max-width: 900px) {
    .charts-row {
        grid-template-columns: 1fr;
    }
}

</style>

</head>
<body>

<?php include 'sidebar.php'; ?>

<main class="main">

    <h1 class="page-title">Dashboard Overview</h1>

    <!-- SUMMARY CARDS -->
    <section class="card-grid">
        <div class="card"><div class="card-label">Total Logs</div><div class="card-value"><?=number_format($totalCookies)?></div></div>
        <div class="card"><div class="card-label">Unique Visitors</div><div class="card-value"><?=number_format($totalVisitors)?></div></div>
        <div class="card"><div class="card-label">Sessions</div><div class="card-value"><?=number_format($totalSessions)?></div></div>
        <div class="card"><div class="card-label">Contacts</div><div class="card-value"><?=number_format($totalContacts)?></div></div>
        <div class="card"><div class="card-label">Demo Requests</div><div class="card-value"><?=number_format($totalDemo)?></div></div>
        <div class="card"><div class="card-label">Distributors</div><div class="card-value"><?=number_format($totalDistributor)?></div></div>
    </section>

    <!-- CHARTS -->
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

    <!-- RECENT VISITORS -->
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
            <?php while($r=$recent->fetch_assoc()): ?>
                <tr>
                    <td><?=$r['id']?></td>
                    <td><?=htmlspecialchars($r['visitor_id'])?></td>
                    <td><?=htmlspecialchars($r['session_id'])?></td>
                    <td><?=htmlspecialchars($r['page_url'])?></td>
                    <td><?=htmlspecialchars($r['ip'])?></td>
                    <td><?=$r['timestamp']?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </section>

</main>

<script>
/* =====================
   CHART JS RENDERING
   ===================== */

const trafficLabels = <?=json_encode($trafficLabels)?>;
const trafficData = <?=json_encode($trafficCounts)?>;
const deviceLabels = <?=json_encode(array_keys($deviceCounts))?>;
const deviceData = <?=json_encode(array_values($deviceCounts))?>;

new Chart(document.getElementById("trafficChart"), {
    type: "line",
    data: {
        labels: trafficLabels,
        datasets: [{
            label: "Visits",
            data: trafficData,
            borderWidth: 3,
            tension: .3,
        }]
    }
});

new Chart(document.getElementById("deviceChart"), {
    type: "doughnut",
    data: {
        labels: deviceLabels,
        datasets: [{
            data: deviceData,
        }]
    }
});
</script>

<script src="admin.js"></script>
</body>
</html>
