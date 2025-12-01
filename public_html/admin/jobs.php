<?php
require '../auth.php';
require '../config.php';

// ADD JOB
if (isset($_POST['add_job'])) {
    $stmt = $conn->prepare("
        INSERT INTO job_posts (title, location, category, salary, job_type, description, responsibilities, requirements)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssssss",
        $_POST['title'], $_POST['location'], $_POST['category'], $_POST['salary'],
        $_POST['job_type'], $_POST['description'], $_POST['responsibilities'], $_POST['requirements']
    );

    $stmt->execute();
    header("Location: jobs.php");
    exit;
}

// EDIT JOB
if (isset($_POST['edit_job'])) {
    $stmt = $conn->prepare("
        UPDATE job_posts SET title=?, location=?, category=?, salary=?, job_type=?, description=?, responsibilities=?, requirements=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssssssi",
        $_POST['title'], $_POST['location'], $_POST['category'], $_POST['salary'],
        $_POST['job_type'], $_POST['description'], $_POST['responsibilities'], $_POST['requirements'],
        $_POST['job_id']
    );

    $stmt->execute();
    header("Location: jobs.php");
    exit;
}

// DELETE JOB
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM job_posts WHERE id=$id");
    header("Location: jobs.php");
    exit;
}

$res = $conn->query("SELECT * FROM job_posts ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Job Postings</title>
<link rel="stylesheet" href="../admin.css">
<style>
.page-title{font-size:24px;font-weight:700;}
.table-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
.btn-add{background:#2563eb;color:white;padding:10px 15px;border-radius:6px;cursor:pointer;}
.table-search{padding:10px;border:1px solid #ccc;border-radius:6px;width:250px;}
.table-container{overflow-x:auto;border-radius:8px;margin-top:20px;}
.modal{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);display:none;justify-content:center;align-items:center;}
.modal-content{background:white;padding:25px;border-radius:10px;width:500px;max-height:85vh;overflow-y:auto;}
input,textarea,select{width:100%;padding:10px;margin-top:10px;border-radius:6px;border:1px solid #ccc;}
button{padding:12px;background:#2563eb;border:0;border-radius:6px;color:white;width:100%;margin-top:15px;}
</style>

<script>
function openAdd(){ document.getElementById("addModal").style.display="flex"; }
function openEdit(job){
   document.getElementById("edit_id").value=job.id;
   document.getElementById("edit_title").value=job.title;
   document.getElementById("edit_location").value=job.location;
   document.getElementById("edit_category").value=job.category;
   document.getElementById("edit_salary").value=job.salary;
   document.getElementById("edit_type").value=job.job_type;
   document.getElementById("edit_description").value=job.description;
   document.getElementById("edit_resp").value=job.responsibilities;
   document.getElementById("edit_req").value=job.requirements;

   document.getElementById("editModal").style.display="flex";
}
function closeModals(){
   document.querySelectorAll(".modal").forEach(m => m.style.display="none");
}
</script>
</head>

<body>

<?php include '../sidebar.php'; ?>

<main class="main">
<div class="table-header">
    <h1 class="page-title">Job Postings</h1>
    <button class="btn-add" onclick="openAdd()">+ Add Job</button>
    <input type="text" class="table-search" placeholder="Search..." data-target="jobsTable">
</div>

<div class="table-container">
<table class="table" id="jobsTable">
<thead>
<tr>
<th>ID</th>
<th>Title</th>
<th>Location</th>
<th>Category</th>
<th>Salary</th>
<th>Type</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= htmlspecialchars($r['title']) ?></td>
<td><?= htmlspecialchars($r['location']) ?></td>
<td><?= htmlspecialchars($r['category']) ?></td>
<td><?= htmlspecialchars($r['salary']) ?></td>
<td><?= htmlspecialchars($r['job_type']) ?></td>
<td>
  <a href="#" onclick='openEdit(<?= json_encode($r) ?>)'>Edit</a> |
  <a href="jobs.php?delete=<?= $r['id'] ?>" onclick="return confirm('Delete job?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</main>

<!-- ADD JOB MODAL -->
<div class="modal" id="addModal">
<div class="modal-content">
<h2>Add Job</h2>
<form method="POST">
<input type="hidden" name="add_job" value="1">

<input type="text" name="title" placeholder="Job Title" required>
<input type="text" name="location" placeholder="Location" required>
<input type="text" name="category" placeholder="Category">
<input type="text" name="salary" placeholder="Salary">
<select name="job_type">
  <option>Full Time</option>
  <option>Part Time</option>
  <option>Contract</option>
</select>
<textarea name="description" placeholder="Job Description"></textarea>
<textarea name="responsibilities" placeholder="Responsibilities"></textarea>
<textarea name="requirements" placeholder="Requirements"></textarea>

<button>Add Job</button>
<button type="button" onclick="closeModals()" style="background:#777;margin-top:10px;">Cancel</button>
</form>
</div>
</div>

<!-- EDIT JOB MODAL -->
<div class="modal" id="editModal">
<div class="modal-content">
<h2>Edit Job</h2>
<form method="POST">
<input type="hidden" name="edit_job" value="1">
<input type="hidden" name="job_id" id="edit_id">

<input type="text" name="title" id="edit_title" required>
<input type="text" name="location" id="edit_location" required>
<input type="text" name="category" id="edit_category">
<input type="text" name="salary" id="edit_salary">
<select name="job_type" id="edit_type">
  <option>Full Time</option>
  <option>Part Time</option>
  <option>Contract</option>
</select>
<textarea name="description" id="edit_description"></textarea>
<textarea name="responsibilities" id="edit_resp"></textarea>
<textarea name="requirements" id="edit_req"></textarea>

<button>Save Changes</button>
<button type="button" onclick="closeModals()" style="background:#777;margin-top:10px;">Cancel</button>
</form>
</div>
</div>

<script src="../admin.js"></script>

</body>
</html>
