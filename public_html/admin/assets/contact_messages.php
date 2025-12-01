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
</head>
<body>
<?php include 'sidebar.php'; ?>

<main class="main">
    <div class="table-header">
        <h1 class="page-title">Contact Messages</h1>
        <input type="text" class="table-search" data-target="contactTable" placeholder="Search contacts...">
    </div>

    <table class="table" id="contactTable">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Company</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Subject</th>
            <th>Country</th>
            <th>City</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($res): ?>
            <?php while($r = $res->fetch_assoc()): ?>
            <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['name']); ?></td>
                <td><?php echo htmlspecialchars($r['companyName']); ?></td>
                <td><?php echo htmlspecialchars($r['email']); ?></td>
                <td><?php echo htmlspecialchars($r['phone']); ?></td>
                <td><?php echo htmlspecialchars($r['subject']); ?></td>
                <td><?php echo htmlspecialchars($r['country']); ?></td>
                <td><?php echo htmlspecialchars($r['city']); ?></td>
                <td class="wrap"><?php echo nl2br(htmlspecialchars($r['message'])); ?></td>
                <td><?php echo $r['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>
</main>

<script src="admin.js"></script>
</body>
</html>
