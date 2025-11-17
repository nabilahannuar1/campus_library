<?php
include('connect.php');
session_start();

$id = $_POST['id'];
$student = $_POST['student_id'];
$book = $_POST['book_id'];
$staff = $_POST['staff_id'];
$date = $_POST['management_date'];
$time = $_POST['management_time'];

$q = "UPDATE book_management SET 
        student_id='$student',
        book_id='$book',
        staff_id='$staff',
        management_date='$date',
        management_time='$time'
      WHERE management_id='$id'";

mysqli_query($conn, $q);

echo "<script>
alert('Record updated successfully');
window.location.href='book_management.php';
</script>";
?>