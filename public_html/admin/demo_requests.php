<?php
require 'auth.php';
require 'config.php';

$res = $conn->query("SELECT * FROM demo_requests ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Demo Requests</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<?php include 'sidebar.php'; ?>

<main class="main">

    <div class="table-header">
        <h1 class="page-title">Demo Requests</h1>
        <input type="text" class="table-search" data-target="demoTable" placeholder="Search demo requests...">
    </div>

    <table class="table" id="demoTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Country</th>
                <th>City</th>
                <th>Product</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
        <?php if ($res): ?>
            <?php while ($r = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= $r['id']; ?></td>
                    <td><?= htmlspecialchars(($r['firstName'] ?? '') . ' ' . ($r['lastName'] ?? '')); ?></td>
                    <td><?= htmlspecialchars($r['phone'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($r['email'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($r['country'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($r['city'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($r['product'] ?? ''); ?></td>

                    <td class="wrap">
                        <?= nl2br(htmlspecialchars($r['message'] ?? '')); ?>
                    </td>

                    <td><?= $r['created_at'] ?? ''; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>

</main>

<script src="admin.js"></script>

</body>
</html>
