<?php
session_start();
include 'includes/db.php';
$score = 0;
$questions = mysqli_query($conn,"SELECT * FROM questions");
while($q=mysqli_fetch_assoc($questions)){
$qid = $q['id'];
if(isset($_POST['q'.$qid])){
if($_POST['q'.$qid] == $q['answer']){
$score++;
}
}
}
$percentage = ($score/20)*100;
$email = $_SESSION['email'];
$sql = "INSERT INTO results(student_email,score,percentage)
VALUES('$email','$score','$percentage')";
mysqli_query($conn,$sql);
header("Location: student/result.php?score=$score&percentage=$percentage");
?>