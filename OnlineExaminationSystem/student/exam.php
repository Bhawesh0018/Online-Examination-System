<?php
include '../includes/auth.php';
include '../includes/db.php';
$questions = mysqli_query($conn,"SELECT * FROM questions LIMIT 20");
?>
<!DOCTYPE html>
<html>
<head>
<title>Online Exam</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div id="timer">30:00</div>
<div class="progress-container">
<div class="progress-bar" id="progressBar"></div>
</div>
<form action="../submit.php" method="POST" id="examForm">
<?php
$count=1;
while($q=mysqli_fetch_assoc($questions)){
?>
<div class="question-box">
<h3>Q<?php echo $count; ?>.
<?php echo $q['question']; ?>
</h3>
<label>
<input type="radio" name="q<?php echo $q['id']; ?>" value="option1">
<?php echo $q['option1']; ?>
</label>
<label>
<input type="radio" name="q<?php echo $q['id']; ?>" value="option2">
<?php echo $q['option2']; ?>
</label>
<label>
<input type="radio" name="q<?php echo $q['id']; ?>" value="option3">
<?php echo $q['option3']; ?>
</label>
<label>
<input type="radio" name="q<?php echo $q['id']; ?>" value="option4">
<?php echo $q['option4']; ?>
</label>
</div>
<?php
$count++;
}
?>
<button type="submit">Submit Exam</button>
7
</form>
<script src="../js/script.js"></script>
</body>
</html>