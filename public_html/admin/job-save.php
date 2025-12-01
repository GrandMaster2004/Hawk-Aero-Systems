<?php
require 'auth.php';
require 'config.php';

$id = $_POST['id'] ?? null;

$title = $_POST['title'];
$location = $_POST['location'];
$type = $_POST['type'];
$salary = $_POST['salary'];
$overview = $_POST['overview'];
$responsibilities = $_POST['responsibilities'];
$requirements = $_POST['requirements'];

if ($id) {
    // update
    $stmt = $conn->prepare("
        UPDATE jobs SET title=?, location=?, type=?, salary=?, overview=?, responsibilities=?, requirements=? 
        WHERE id=?
    ");
    $stmt->bind_param("sssssssi", $title, $location, $type, $salary, $overview, $responsibilities, $requirements, $id);
} else {
    // insert
    $stmt = $conn->prepare("
        INSERT INTO jobs (title, location, type, salary, overview, responsibilities, requirements)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssssss", $title, $location, $type, $salary, $overview, $responsibilities, $requirements);
}

$stmt->execute();
header("Location: admin-jobs.php");
exit;
