<?php
include '../includes/db.php';

if(isset($_POST['add'])){

    $question = $_POST['question'];
    $op1 = $_POST['op1'];
    $op2 = $_POST['op2'];
    $op3 = $_POST['op3'];
    $op4 = $_POST['op4'];
    $answer = $_POST['answer'];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO questions(question, option1, option2, option3, option4, answer)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $question,
        $op1,
        $op2,
        $op3,
        $op4,
        $answer
    );

    if(mysqli_stmt_execute($stmt)){
        echo "Question Added Successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}
?>

<form method="POST">
    <input type="text" name="question" placeholder="Question" required><br><br>
    <input type="text" name="op1" placeholder="Option 1" required><br><br>
    <input type="text" name="op2" placeholder="Option 2" required><br><br>
    <input type="text" name="op3" placeholder="Option 3" required><br><br>
    <input type="text" name="op4" placeholder="Option 4" required><br><br>
    <input type="text" name="answer" placeholder="Correct Option Name" required><br><br>
    <button type="submit" name="add">Add Question</button>
</form>