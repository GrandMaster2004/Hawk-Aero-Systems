<?php
require 'auth.php';
require 'config.php';

$res = $conn->query("SELECT * FROM drone_applications ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Drone Applications</title>
    <link rel="stylesheet" href="admin.css">

<style>
.page-title {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 10px;
}

.duplicate-badge {
    background: #ff3b30;
    color: #fff;
    padding: 4px 8px;
    font-size: 11px;
    border-radius: 4px;
    font-weight: 600;
}

.original-badge {
    background: #28a745;
    color: #fff;
    padding: 4px 8px;
    font-size: 11px;
    border-radius: 4px;
    font-weight: 600;
}

.table-search {
    padding: 10px 12px;
    width: 260px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.table-container {
    overflow-x: auto;
    border-radius: 8px;
    border: 1px solid var(--border-color);
}
</style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<main class="main">

    <div class="table-header">
        <h1 class="page-title">Drone Pilot Applications</h1>
        <input type="text" class="table-search" data-target="applicationTable" placeholder="Search applications...">
    </div>

    <div class="table-container">
        <table class="table" id="applicationTable">
            <thead>
            <tr>
                <th>ID</th>
                <th>Status</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Country</th>
                <th>Residency</th>
                <th>License</th>
                <th>Experience</th>
                <th>Own Drone</th>
                <th>Visa Budget</th>
                <th>Experience Info</th>
                <th>Drone Info</th>
                <th>CV</th>
                <th>License File</th>
                <th>Date</th>
            </tr>
            </thead>

            <tbody>
            <?php if ($res): ?>
                <?php while($r = $res->fetch_assoc()): ?>
                <tr>

                    <td><?= $r['id']; ?></td>

                    <td>
                        <?php if ($r['isDuplicate'] == 1): ?>
                            <span class="duplicate-badge">DUPLICATE</span>
                        <?php else: ?>
                            <span class="original-badge">ORIGINAL</span>
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($r['fullName']); ?></td>
                    <td><?= htmlspecialchars($r['email']); ?></td>
                    <td><?= htmlspecialchars($r['phoneCode']) . " " . htmlspecialchars($r['phone']); ?></td>
                    <td><?= htmlspecialchars($r['country']); ?></td>
                    <td><?= htmlspecialchars($r['residency']); ?></td>
                    <td><?= htmlspecialchars($r['hasLicense']); ?></td>
                    <td><?= htmlspecialchars($r['hasExperience']); ?></td>
                    <td><?= htmlspecialchars($r['ownDrone']); ?></td>
                    <td><?= htmlspecialchars($r['visaInvestment']); ?></td>

                    <td class="wrap"><?= nl2br(htmlspecialchars($r['experienceInfo'])); ?></td>
                    <td class="wrap"><?= nl2br(htmlspecialchars($r['ownDroneInfo'])); ?></td>

                    <td class="file-link">
                        <?php if ($r['cvFile']): ?>
                            <a href="/career/<?= $r['cvFile']; ?>" target="_blank">View CV</a>
                        <?php else: ?> <span>No File</span> <?php endif; ?>
                    </td>

                    <td class="file-link">
                        <?php if ($r['licenseFile']): ?>
                            <a href="/career/<?= $r['licenseFile']; ?>" target="_blank">View License</a>
                        <?php else: ?> <span>No File</span> <?php endif; ?>
                    </td>

                    <td class="date-col"><?= $r['created_at']; ?></td>

                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>

        </table>
    </div>

</main>

</body>
</html>
