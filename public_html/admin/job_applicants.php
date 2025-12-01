<?php
require 'auth.php';
require 'config.php';

// Fetch applicants
$applicants = $conn->query("SELECT * FROM job_applications ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Job Applications – Admin</title>

<link rel="stylesheet" href="admin.css">

<style>
.page-title { font-size: 32px; font-weight: 800; margin-bottom: 25px; }

.table-section {
    margin-top: 30px;
    background: var(--card-bg);
    padding: 20px;
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border);
}

.table-section table {
    width: 100%;
    border-collapse: collapse;
}

.table-section th, .table-section td {
    padding: 12px;
    border-bottom: 1px solid var(--border);
}

.table-section th {
    text-align: left;
    font-weight: 600;
}

.btn-view, .btn-delete {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: .85rem;
    cursor: pointer;
    border: none;
}

.btn-view { background: #0077ff; color: white; }
.btn-view:hover { background: #005fd1; }

.btn-delete { background: #e00000; color: white; }
.btn-delete:hover { background: #b30000; }

/* POPUP */
.popup-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(8px);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 99999;
}
.popup {
    width: 580px;
    background: #fff;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 15px 45px rgba(0,0,0,0.25);
}
.popup h2 { margin-top: 0; }
.close-btn {
    float: right; margin-top: -10px;
    background: black; color: white;
    border: none; font-size: 20px;
    width: 34px; height: 34px;
    border-radius: 100px;
    cursor: pointer;
}
</style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<main class="main">

<h1 class="page-title">Job Applications</h1>

<section class="table-section">
<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Job Title</th>
<th>Email</th>
<th>Phone</th>
<th>Resume</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
<?php while($a = $applicants->fetch_assoc()): ?>
<tr>
<td><?=$a['id']?></td>
<td><?=$a['full_name']?></td>
<td><?=$a['job_title']?></td>
<td><?=$a['email']?></td>
<td><?=$a['phone']?></td>

<td>
<a href="../uploads/resumes/<?=$a['resume']?>" target="_blank" class="btn-view">View</a>
</td>

<td>
<button class="btn-view" onclick='viewApplicant(<?=json_encode($a)?>)'>Details</button>
<button class="btn-delete" onclick="deleteApplicant(<?=$a['id']?>)">Delete</button>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</section>

</main>

<!-- POPUP -->
<div class="popup-overlay" id="popupOverlay">
<div class="popup">
<button class="close-btn" onclick="closePopup()">×</button>
<h2 id="popupName"></h2>

<p><strong>Job Title:</strong> <span id="popupJob"></span></p>
<p><strong>Email:</strong> <span id="popupEmail"></span></p>
<p><strong>Phone:</strong> <span id="popupPhone"></span></p>
<p><strong>Message:</strong><br><span id="popupMessage"></span></p>

<br>

<a id="popupResumeBtn" class="btn-view" target="_blank">Open Resume</a>

</div>
</div>

<script>
function viewApplicant(a) {
    document.getElementById("popupName").innerText = a.full_name;
    document.getElementById("popupJob").innerText = a.job_title;
    document.getElementById("popupEmail").innerText = a.email;
    document.getElementById("popupPhone").innerText = a.phone;
    document.getElementById("popupMessage").innerText = a.message;

    document.getElementById("popupResumeBtn").href =
        "../uploads/resumes/" + a.resume;

    document.getElementById("popupOverlay").style.display = "flex";
}

function closePopup() {
    document.getElementById("popupOverlay").style.display = "none";
}

/* Delete */
function deleteApplicant(id) {
    if (!confirm("Delete this application?")) return;

    fetch("delete_application.php?id=" + id)
        .then(r => r.text())
        .then(res => {
            alert("Deleted!");
            location.reload();
        });
}
</script>

</body>
</html>
