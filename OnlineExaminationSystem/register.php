<?php
include 'includes/db.php';
if(isset($_POST['register'])){
$name = $_POST['name'];
$email = $_POST['email'];
$password = md5($_POST['password']);
$sql = "INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')";
mysqli_query($conn,$sql);
echo "Registration Successful";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="form-box">
<h2>Student Registration</h2>
</body>
</html>
<form method="POST">
<input type="text" name="name" placeholder="Enter Name" required>
<input type="email" name="email" placeholder="Enter Email" required>
<input type="password" name="password" placeholder="Enter Password" required>
<button name="register">Register</button>
</form>
<a href="login.php">Already have account?</a>
</div>