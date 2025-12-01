<?php
require 'auth.php';
require 'config.php';

$res = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages</title>
    <link rel="stylesheet" href="admin.css">

    <style>
        /* ===== Clean Professional UI Enhancements ===== */

        .page-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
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
            background: var(--card-bg);
            color: var(--text-color);
            font-size: 14px;
        }

        table thead th {
            position: sticky;
            top: 0;
            background: var(--card-bg);
            z-index: 10;
            cursor: pointer;
            padding: 12px;
            white-space: nowrap;
        }

        table tbody tr:hover {
            background: rgba(0,0,0,0.05);
        }

        td.wrap {
            white-space: normal;
            word-break: break-word;
            max-width: 280px;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        td.date-col {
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
        <h1 class="page-title">Contact Messages</h1>
        <input type="text" class="table-search" data-target="contactTable" placeholder="Search contacts...">
    </div>

    <div class="table-container">
        <table class="table" id="contactTable">
            <thead>
            <tr>
                <th data-sort="0">ID ⬍</th>
                <th data-sort="1">Name ⬍</th>
                <th data-sort="2">Company</th>
                <th data-sort="3">Email ⬍</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Country</th>
                <th>City</th>
                <th>Message</th>
                <th data-sort="9">Date ⬍</th>
            </tr>
            </thead>

            <tbody>
            <?php if ($res): ?>
                <?php while($r = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= $r['id']; ?></td>
                    <td><?= htmlspecialchars($r['name']); ?></td>
                    <td><?= htmlspecialchars($r['companyName']); ?></td>
                    <td><?= htmlspecialchars($r['email']); ?></td>
                    <td><?= htmlspecialchars($r['phone']); ?></td>
                    <td><?= htmlspecialchars($r['subject']); ?></td>
                    <td><?= htmlspecialchars($r['country']); ?></td>
                    <td><?= htmlspecialchars($r['city']); ?></td>
                    <td class="wrap"><?= nl2br(htmlspecialchars($r['message'])); ?></td>
                    <td class="date-col"><?= $r['created_at']; ?></td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>

        </table>
    </div>

</main>

<script src="admin.js"></script>

<script>
/* ===== Sorting System ===== */
document.querySelectorAll("th[data-sort]").forEach(th => {
    th.addEventListener("click", () => {
        const index = th.getAttribute("data-sort");
        const table = th.closest("table");
        const tbody = table.querySelector("tbody");
        const rows = Array.from(tbody.querySelectorAll("tr"));
        
        // Reset arrows on other columns
        document.querySelectorAll("th[data-sort]").forEach(h => {
            if (h !== th) h.classList.remove("asc", "desc");
        });

        const asc = th.classList.contains("asc");

        rows.sort((a, b) => {
            let x = a.children[index].innerText.trim().toLowerCase();
            let y = b.children[index].innerText.trim().toLowerCase();

            // if numeric
            if (!isNaN(x) && !isNaN(y)) {
                return asc ? x - y : y - x;
            }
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
