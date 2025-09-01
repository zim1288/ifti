<?php
session_start();
require "db.php";

if (!isset($_SESSION['student_id'])) {
  header("Location: index.html");
  exit();
}

$answers = [
  "q1" => "correct",
  "q2" => "correct",
  "q3" => "correct",
  "q4" => "correct",
  "q5" => "correct"
];

$score = 0; $total = count($answers);
$missing = [];

foreach ($answers as $q => $correct) {
  if (!isset($_POST[$q]) || $_POST[$q] === '') {
    $missing[] = $q;
  } elseif ($_POST[$q] === $correct) {
    $score++;
  }
}

if (!empty($missing)) {
  // If any unanswered, send back with message
  echo "<div class='results-wrap'><div class='results-box' style='margin-top:100px'>";
  echo "<h2>Please complete the exam</h2>";
  echo "<p>You need to answer all questions before submitting.</p>";
  echo "<div class='results-actions'><a class='btn' href='exam.php'>Back to Exam</a></div>";
  echo "</div></div>";
  exit();
}

$percent = round(($score / $total) * 100, 2);
$student_id = $_POST['student_id'] ?? $_SESSION['student_id'];
$name = $_POST['name'] ?? $_SESSION['name'];

// Save result
$stmt = $conn->prepare("INSERT INTO results (student_id, name, score, total, percent) VALUES (?, ?, ?, ?, ?)");
if ($stmt) {
  $stmt->bind_param("ssiid", $student_id, $name, $score, $total, $percent);
  $stmt->execute();
  $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Results — Web Application Online Exam</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="results-wrap">
    <div class="results-box">
      <h2>Exam Results</h2>
      <p>You got <?php echo $score; ?> out of <?php echo $total; ?> correct.</p>
      <p>Your Score: <?php echo $percent; ?>%</p>
      <div class="results-actions">
        <a class="btn btn-success" href="exam.php">Try Again</a>
        <a class="btn" href="index.html">Back to Login</a>
      </div>
      <div class="small">Student: <?php echo htmlspecialchars($name); ?> (ID: <?php echo htmlspecialchars($student_id); ?>)</div>
    </div>
  </div>
</body>
</html>