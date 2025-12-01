<?php
$host = "sdb-68.hosting.stackcp.net";
$user = "contact-353034398160";
$pass = "2go02fumzy";
$dbname = "contact-353034398160";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
  die("❌ Database Connection Failed: " . $conn->connect_error);
}
?>
