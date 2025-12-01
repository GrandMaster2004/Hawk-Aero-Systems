<?php
header("Content-Type: application/json");
require __DIR__ . '/admin/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status'=>'error','message'=>'Invalid method']); exit;
}

// basic required fields
$job_title = $_POST['job_title'] ?? '';
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$message = $_POST['message'] ?? '';

// check if logged or applicant_email provided
$applicant_email = $_SESSION['user_email'] ?? ($_POST['applicant_email'] ?? null);
if (!$applicant_email) {
    echo json_encode(['status'=>'error','message'=>'You must be logged in to apply']); exit;
}

// resume upload
$uploadDir = __DIR__ . "/uploads/resumes/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

if (!empty($_FILES['resume']['name'])) {
    $fname = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/','', basename($_FILES['resume']['name']));
    $target = $uploadDir . $fname;
    if (!move_uploaded_file($_FILES['resume']['tmp_name'], $target)) {
        echo json_encode(['status'=>'error','message'=>'Resume upload failed']); exit;
    }
} else {
    echo json_encode(['status'=>'error','message'=>'Resume missing']); exit;
}

// store
$stmt = $conn->prepare("INSERT INTO job_applications (job_title, full_name, email, phone, resume, message) VALUES (?,?,?,?,?,?)");
if (!$stmt) { echo json_encode(['status'=>'error','message'=>'DB prepare failed: '.$conn->error]); exit; }
$stmt->bind_param("ssssss", $job_title, $full_name, $applicant_email, $phone, $fname, $message);
if (!$stmt->execute()) {
    echo json_encode(['status'=>'error','message'=>'DB execute failed: '.$stmt->error]); exit;
}
$stmt->close();

// optionally notify admin using mail() or PHPMailer (omitted here). Return success:
echo json_encode(['status'=>'success','message'=>'Application saved']);
