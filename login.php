<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $student_id = trim($_POST['student_id'] ?? '');
  $name = trim($_POST['name'] ?? '');

  $stmt = $conn->prepare("SELECT id, student_id, name FROM students WHERE student_id = ? AND name = ? LIMIT 1");
  if (!$stmt) { die("Prepare failed: " . $conn->error); }
  $stmt->bind_param("ss", $student_id, $name);
  $stmt->execute();
  $res = $stmt->get_result();

  if ($res && $res->num_rows === 1) {
    $_SESSION['student_id'] = $student_id;
    $_SESSION['name'] = $name;
    header("Location: exam.php");
    exit();
  } else {
    echo "<div class='results-wrap'><div class='results-box' style='margin-top:120px'>";
    echo "<h2>Login Failed</h2>";
    echo "<p>Invalid Student ID or Name.</p>";
    echo "<div class='results-actions'>";
    echo "<a class='btn' href='index.html'>Back to Login</a>";
    echo "<a class='btn btn-ghost' href='register.html'>Register</a>";
    echo "</div></div></div>";
  }
  $stmt->close();
} else {
  header("Location: index.html");
  exit();
}
?>