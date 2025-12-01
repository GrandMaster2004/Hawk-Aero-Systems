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

<style>
/* ===== GENERAL ===== */
.page-title {
    font-size: 24px;
    font-weight: 700;
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    flex-wrap: wrap;
    gap: 10px;
}

.table-search {
    padding: 10px 12px;
    width: 260px;
    max-width: 100%;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

/* ===== TABLE ===== */
.table-container {
    overflow-x: auto;
    border-radius: 8px;
}

/* All columns in one line */
td, th {
    white-space: nowrap;
}

/* Long columns */
td.url,
td.ref,
td.ua {
    max-width: 250px;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
    cursor: pointer;
}

/* Hover to show full content */
td.url:hover,
td.ref:hover,
td.ua:hover {
    white-space: normal;
    background: #eef6ff;
    border-radius: 4px;
    position: relative;
    z-index: 10;
}

/* Small text for user agent */
td.ua {
    font-size: 13px;
    opacity: 0.9;
}

table thead th {
    position: sticky;
    top: 0;
    background: var(--card-bg);
    cursor: pointer;
    z-index: 10;
}

table tbody tr:hover {
    background: rgba(0, 0, 0, 0.05);
}

td.time-col {
    font-size: 13px;
    opacity: 0.8;
    white-space: nowrap;
}

</style>

</head>
<body>

<?php include 'sidebar.php'; ?>

<main class="main">

    <div class="table-header">
        <h1 class="page-title">Cookie Logs</h1>
        <input type="text" class="table-search" data-target="cookieTable" placeholder="Search logs...">
    </div>

    <div class="table-container">
        <table class="table" id="cookieTable">
            <thead>
            <tr>
                <th data-sort="0">ID ⬍</th>
                <th data-sort="1">Visitor ID ⬍</th>
                <th>Session ID</th>
                <th data-sort="3">Page URL ⬍</th>
                <th>Referrer</th>
                <th>User Agent</th>
                <th>Language</th>
                <th>Screen</th>
                <th>Visits</th>
                <th>IP</th>
                <th>Country</th>
                <th>City</th>
                <th>ISP</th>
                <th>Lat</th>
                <th>Long</th>
                <th>Timezone</th>
                <th>Device</th>
                <th>OS</th>
                <th>Browser</th>
                <th>Battery</th>
                <th>Net Speed</th>
                <th data-sort="21">Timestamp ⬍</th>
            </tr>
            </thead>

            <tbody>
            <?php if ($res): ?>
                <?php while($r = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= $r['id'] ?></td>
                    <td><?= htmlspecialchars($r['visitor_id']) ?></td>
                    <td><?= htmlspecialchars($r['session_id']) ?></td>
                    <td class="url"><?= htmlspecialchars($r['page_url']) ?></td>
                    <td class="ref"><?= htmlspecialchars($r['referrer']) ?></td>
                    <td class="ua"><?= htmlspecialchars($r['user_agent']) ?></td>
                    <td><?= htmlspecialchars($r['language']) ?></td>
                    <td><?= htmlspecialchars($r['screen_size']) ?></td>
                    <td><?= htmlspecialchars($r['visits']) ?></td>
                    <td><?= htmlspecialchars($r['ip']) ?></td>
                    <td><?= htmlspecialchars($r['country']) ?></td>
                    <td><?= htmlspecialchars($r['city']) ?></td>
                    <td><?= htmlspecialchars($r['isp']) ?></td>
                    <td><?= htmlspecialchars($r['latitude']) ?></td>
                    <td><?= htmlspecialchars($r['longitude']) ?></td>
                    <td><?= htmlspecialchars($r['timezone']) ?></td>
                    <td><?= htmlspecialchars($r['device_type']) ?></td>
                    <td><?= htmlspecialchars($r['os']) ?></td>
                    <td><?= htmlspecialchars($r['browser']) ?></td>
                    <td><?= htmlspecialchars($r['battery']) ?></td>
                    <td><?= htmlspecialchars($r['network_speed']) ?></td>
                    <td class="time-col"><?= $r['timestamp'] ?></td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>

        </table>
    </div>

</main>

<script src="admin.js"></script>

<script>
// ========== COLUMN SORTING ==========
document.querySelectorAll("th[data-sort]").forEach(th => {
    th.addEventListener("click", () => {
        const table = th.closest("table");
        const tbody = table.querySelector("tbody");
        const index = th.getAttribute("data-sort");

        const rows = Array.from(tbody.querySelectorAll("tr"));
        const asc = th.classList.contains("asc");

        rows.sort((a, b) => {
            let x = a.children[index].innerText.trim().toLowerCase();
            let y = b.children[index].innerText.trim().toLowerCase();

            if (!isNaN(x) && !isNaN(y)) return asc ? x - y : y - x;

            return asc ? x.localeCompare(y) : y.localeCompare(x);
        });

        th.classList.toggle("asc", !asc);
        th.classList.toggle("desc", asc);

        rows.forEach(r => tbody.appendChild(r));
    });
});
</script>

</body>
</html>
