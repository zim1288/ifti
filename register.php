<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $student_id = trim($_POST['student_id'] ?? '');
  $name = trim($_POST['name'] ?? '');

  if ($student_id === '' || $name === '') {
    exit("Both Student ID and Name are required. <br><br><a class='inline' href='register.html'>Back to Register</a>");
  }

  $stmt = $conn->prepare("INSERT INTO students (student_id, name) VALUES (?, ?)");
  if (!$stmt) { die("Prepare failed: " . $conn->error); }
  $stmt->bind_param("ss", $student_id, $name);

  if ($stmt->execute()) {
    // This is the corrected section
    echo "<div class='results-wrap'><div class='results-box' style='margin-top:120px'>";
    echo "<h2>Registration Successful</h2>";
    echo "<p>Welcome, <b>" . htmlspecialchars($name) . "</b> (ID: " . htmlspecialchars($student_id) . ")</p>";
    echo "<div class='results-actions'>";
    echo "<a class='btn' href='index.html'>Go to Login</a>";
    echo "</div></div></div>";
  } else {
    if ($conn->errno == 1062) {
      echo "<div class='results-wrap'><div class='results-box' style='margin-top:120px'>";
      echo "<h2>Already Registered</h2>";
      echo "<p>This Student ID already exists. Use a different one or login.</p>";
      echo "<div class='results-actions'>";
      echo "<a class='btn' href='index.html'>Go to Login</a>";
      echo "<a class='btn btn-ghost' href='register.html'>Back to Register</a>";
      echo "</div></div></div>";
    } else {
      echo "Error: " . $conn->error;
    }
  }
  $stmt->close();
} else {
  header("Location: register.html");
  exit();
}
?>