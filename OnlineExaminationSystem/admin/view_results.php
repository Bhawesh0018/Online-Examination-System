<?php
include '../includes/db.php';
$result = mysqli_query($conn,"SELECT * FROM results");
?>
<table border="1" cellpadding="10">
<tr>
<th>Email</th>
<th>Score</th>
<th>Percentage</th>
<th>Date</th>
</tr>
<?php
while($row=mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['student_email']; ?></td>
<td><?php echo $row['score']; ?></td>
<td><?php echo $row['percentage']; ?>%</td>
<td><?php echo $row['exam_date']; ?></td>
</tr>
<?php } ?>
</table>
