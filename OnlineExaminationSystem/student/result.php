<?php
include '../includes/auth.php';
$score = $_GET['score'];
$percentage = $_GET['percentage'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Result</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="result-box">
<h1>Exam Result</h1>
<h2>Your Score: <?php echo $score; ?>/20</h2>
<h2>Percentage: <?php echo $percentage; ?>%</h2>
<?php
if($percentage>=40){
echo "<h2 class='pass'>PASS</h2>";
}else{
echo "<h2 class='fail'>FAIL</h2>";
}
?>
<a href="dashboard.php" class="btn">Back</a>
</div>
</body>
</html>