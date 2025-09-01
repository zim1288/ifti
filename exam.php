<?php
session_start();
if (!isset($_SESSION['student_id'])) {
  header("Location: index.html");
  exit();
}
$name = htmlspecialchars($_SESSION['name']);
$sid  = htmlspecialchars($_SESSION['student_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Exam — Web Application Online Exam</title>
  <link rel="stylesheet" href="styles.css">
  <script>
  function validateAndSubmit(e){
    const questions = ["q1","q2","q3","q4","q5"];
    let ok = true;
    // remove previous warnings
    document.querySelectorAll(".warning").forEach(n=>n.remove());
    for (let i=0;i<questions.length;i++){
      const name = questions[i];
      const checked = document.querySelector('input[name=\"'+name+'\"]:checked');
      if(!checked){
        // show warning inside the question block
        const block = document.querySelector('[data-q=\"'+name+'\"]');
        const w = document.createElement('div');
        w.className = 'warning';
        w.textContent = '⚠ You need to answer this question first!';
        block.prepend(w);
        ok = false;
      }
    }
    if(!ok){
      e.preventDefault();
      return false;
    }
    return true;
  }
  </script>
</head>
<body>
  <div class="header">Web Application Online Exam</div>
  <div class="container">
    <div class="center" style="margin-bottom:10px;">
      <strong>Student:</strong> <?php echo $name; ?> &nbsp; | &nbsp; <strong>ID:</strong> <?php echo $sid; ?>
    </div>
    <form id="examForm" action="submit.php" method="POST" onsubmit="return validateAndSubmit(event)">
      <input type="hidden" name="student_id" value="<?php echo $sid; ?>">
      <input type="hidden" name="name" value="<?php echo $name; ?>">

      <div class="question" data-q="q1">
        <p>1. What does HTML stand for?</p>
        <label><input type="radio" name="q1" value="correct"> HyperText Markup Language</label><br>
        <label><input type="radio" name="q1" value="wrong"> HighText Machine Language</label><br>
        <label><input type="radio" name="q1" value="wrong"> Hyperlink and Text Markup Language</label>
      </div>

      <div class="question" data-q="q2">
        <p>2. Which tag is used to include JavaScript in HTML?</p>
        <label><input type="radio" name="q2" value="correct">&lt;script&gt;</label><br>
        <label><input type="radio" name="q2" value="wrong">&lt;javascript&gt;</label><br>
        <label><input type="radio" name="q2" value="wrong">&lt;js&gt;</label>
      </div>

      <div class="question" data-q="q3">
        <p>3. Which HTTP method is commonly used for form submission?</p>
        <label><input type="radio" name="q3" value="wrong"> PUT</label><br>
        <label><input type="radio" name="q3" value="correct"> POST</label><br>
        <label><input type="radio" name="q3" value="wrong"> DELETE</label>
      </div>

      <div class="question" data-q="q4">
        <p>4. Which database is commonly used with PHP?</p>
        <label><input type="radio" name="q4" value="correct"> MySQL</label><br>
        <label><input type="radio" name="q4" value="wrong"> MongoDB</label><br>
        <label><input type="radio" name="q4" value="wrong"> Firebase</label>
      </div>

      <div class="question" data-q="q5">
        <p>5. Which of the following is a CSS framework?</p>
        <label><input type="radio" name="q5" value="wrong"> Django</label><br>
        <label><input type="radio" name="q5" value="wrong"> Laravel</label><br>
        <label><input type="radio" name="q5" value="correct"> Bootstrap</label>
      </div>

      <div class="actions">
        <button class="btn" type="submit">Submit Exam</button>
        <a class="btn btn-ghost" href="index.html">Back to Login</a>
      </div>
    </form>
  </div>
</body>
</html>