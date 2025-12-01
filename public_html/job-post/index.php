<?php require "../config.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Job Openings</title>
<link rel="stylesheet" href="../header.css">
<link rel="stylesheet" href="../career/career.css">
<style>
.job-card{padding:25px;border:1px solid #ddd;border-radius:12px;margin:20px 0;background:white;}
.job-card h3{margin-bottom:8px;}
.btn{padding:10px 18px;background:#2563eb;color:white;border-radius:8px;text-decoration:none;}
</style>
</head>

<body>

<div id="header-placeholder"></div>

<section class="section">
<h2 class="section-title">Current Job Openings</h2>

<?php
$res = $conn->query("SELECT * FROM job_posts ORDER BY created_at DESC");
while($r=$res->fetch_assoc()):
?>
<div class="job-card reveal">
  <h3><?= htmlspecialchars($r['title']) ?></h3>
  <p><strong>Location:</strong> <?= $r['location'] ?></p>
  <p><strong>Category:</strong> <?= $r['category'] ?></p>
  <p><strong>Salary:</strong> <?= $r['salary'] ?></p>
  <a class="btn" href="job.php?id=<?= $r['id'] ?>">View Details</a>
</div>
<?php endwhile; ?>

</section>

<script src="/script.js"></script>

</body>
</html>
