<?php
require 'auth.php';
require 'config.php';

// FETCH ALL JOBS
$jobs = $conn->query("SELECT * FROM jobs ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin – Job Management</title>
<link rel="stylesheet" href="admin.css">

<style>
.page-title {
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 25px;
}

.card {
    background: var(--card-bg);
    padding: 20px;
    border-radius: 12px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    margin-bottom: 20px;
}

.job-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.job-table th, .job-table td {
    padding: 12px 10px;
    border-bottom: 1px solid rgba(0,0,0,0.1);
}

.btn {
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    color: white;
}

.btn-add { background: #2563eb; }
.btn-edit { background: #0891b2; }
.btn-delete { background: #dc2626; }

.form-popup-bg {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.55);
    display: none;
    justify-content: center;
    align-items: flex-start;
    padding-top: 120px;
    z-index: 9999;
}

.form-popup {
    background: white;
    width: 600px;
    padding: 30px;
    border-radius: 14px;
}
.form-popup h2 {
    margin-top: 0;
}
.form-popup input, .form-popup textarea, .form-popup select {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #bbb;
    margin-bottom: 14px;
}
.btn-save {
    background: #111;
    color: white;
    padding: 12px;
    width: 100%;
    border-radius: 10px;
    border: none;
    cursor: pointer;
}
</style>

</head>
<body>

<?php include 'sidebar.php'; ?>

<main class="main">

<h1 class="page-title">Job Management</h1>

<div class="card">
    <a class="btn btn-add" onclick="openAddJob()">+ Add New Job</a>

    <table class="job-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Job Title</th>
                <th>Location</th>
                <th>Type</th>
                <th>Salary</th>
                <th style="width:160px">Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php while($j = $jobs->fetch_assoc()): ?>
            <tr>
                <td><?= $j['id'] ?></td>
                <td><?= htmlspecialchars($j['title']) ?></td>
                <td><?= htmlspecialchars($j['location']) ?></td>
                <td><?= htmlspecialchars($j['type']) ?></td>
                <td><?= htmlspecialchars($j['salary']) ?></td>

                <td>
                    <a class="btn btn-edit"
                       onclick='editJob(<?= json_encode($j) ?>)'>
                       Edit
                    </a>

                    <a class="btn btn-delete"
                       href="job-delete.php?id=<?= $j['id'] ?>"
                       onclick="return confirm('Delete this job?')">
                       Delete
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>

    </table>
</div>

</main>


<!-- ==================== POPUP FORM ==================== -->
<div class="form-popup-bg" id="jobForm">
    <div class="form-popup">
        <h2 id="formTitle">Add Job</h2>

        <form method="POST" action="job-save.php">
            <input type="hidden" name="id" id="jobId">

            <input type="text" name="title" id="jobTitle" placeholder="Job Title" required>
            <input type="text" name="location" id="jobLocation" placeholder="Location (e.g. London)" required>
            
            <select name="type" id="jobType" required>
                <option value="">Select Job Type</option>
                <option>Full-Time</option>
                <option>Part-Time</option>
                <option>Contract</option>
            </select>

            <input type="text" name="salary" id="jobSalary" placeholder="Salary (optional)">

            <textarea name="overview" id="jobOverview" placeholder="Overview" rows="3" required></textarea>
            <textarea name="responsibilities" id="jobResp" placeholder="Responsibilities (one per line)" rows="4" required></textarea>
            <textarea name="requirements" id="jobReq" placeholder="Requirements (one per line)" rows="4" required></textarea>

            <button class="btn-save">Save Job</button>
        </form>
    </div>
</div>


<script>
// Open Add Job Form
function openAddJob() {
    document.getElementById("formTitle").innerText = "Add Job Posting";
    document.getElementById("jobId").value = "";
    document.getElementById("jobTitle").value = "";
    document.getElementById("jobLocation").value = "";
    document.getElementById("jobType").value = "";
    document.getElementById("jobSalary").value = "";
    document.getElementById("jobOverview").value = "";
    document.getElementById("jobResp").value = "";
    document.getElementById("jobReq").value = "";

    document.getElementById("jobForm").style.display = "flex";
}

// Open Edit Job Form
function editJob(data) {
    document.getElementById("formTitle").innerText = "Edit Job Posting";

    document.getElementById("jobId").value = data.id;
    document.getElementById("jobTitle").value = data.title;
    document.getElementById("jobLocation").value = data.location;
    document.getElementById("jobType").value = data.type;
    document.getElementById("jobSalary").value = data.salary;
    document.getElementById("jobOverview").value = data.overview;
    document.getElementById("jobResp").value = data.responsibilities;
    document.getElementById("jobReq").value = data.requirements;

    document.getElementById("jobForm").style.display = "flex";
}

// CLOSE POPUP WHEN CLICK OUTSIDE
document.getElementById("jobForm").addEventListener("click", function(e){
    if (e.target === this) this.style.display = "none";
});
</script>

</body>
</html>
