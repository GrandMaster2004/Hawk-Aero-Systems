<?php
$host='sdb-68.hosting.stackcp.net';
$user='contact-353034398160';
$pass='2go02fumzy';
$db='contact-353034398160';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('DB connection failed: ' . $conn->connect_error);
}

session_start();
?>