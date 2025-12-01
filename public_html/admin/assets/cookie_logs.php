<?php
require 'auth.php';
require 'config.php';

$res = $conn->query("SELECT * FROM cookie_logs ORDER BY id DESC LIMIT 500");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cookie Logs</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
    <div class="table-header">
        <h1 class="page-title">Cookie Logs</h1>
        <input type="text" class="table-search" data-target="cookieTable" placeholder="Search logs...">
    </div>

    <table class="table" id="cookieTable">
        <thead>
        <tr>
            <th>ID</th>
            <th>Visitor ID</th>
            <th>Session ID</th>
            <th>Page URL</th>
            <th>Referrer</th>
            <th>User Agent</th>
            <th>Language</th>
            <th>Screen</th>
            <th>Visits</th>
            <th>IP</th>
            <th>Timestamp</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($res): ?>
            <?php while($r = $res->fetch_assoc()): ?>
            <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['visitor_id']); ?></td>
                <td><?php echo htmlspecialchars($r['session_id']); ?></td>
                <td class="wrap"><?php echo htmlspecialchars($r['page_url']); ?></td>
                <td class="wrap"><?php echo htmlspecialchars($r['referrer']); ?></td>
                <td class="wrap small"><?php echo htmlspecialchars($r['user_agent']); ?></td>
                <td><?php echo htmlspecialchars($r['language']); ?></td>
                <td><?php echo htmlspecialchars($r['screen_size']); ?></td>
                <td><?php echo htmlspecialchars($r['visits']); ?></td>
                <td><?php echo htmlspecialchars($r['ip']); ?></td>
                <td><?php echo $r['timestamp']; ?></td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>
</main>

<script src="admin.js"></script>
</body>
</html>
