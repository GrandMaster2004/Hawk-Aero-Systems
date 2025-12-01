<?php
require 'auth.php';
require 'config.php';

$id = $_GET['id'];
$conn->query("DELETE FROM jobs WHERE id=$id");

header("Location: admin-jobs.php");
exit;
