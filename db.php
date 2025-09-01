<?php
// Database connection (XAMPP defaults)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "exam_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Database Connection Failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>