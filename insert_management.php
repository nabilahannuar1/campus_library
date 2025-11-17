<?php
include('connect.php');
session_start();

$student_id = $_POST['student_id'];
$book_id = $_POST['book_id'];
$staff_id = $_POST['staff_id'];
$date = $_POST['management_date'];
$time = $_POST['management_time'];

$query = "INSERT INTO book_management (staff_id, book_id, management_date, management_time, student_id)
          VALUES ('$staff_id', '$book_id', '$date', '$time', '$student_id')";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Record added successfully.');
          window.location.href='book_management.php';</script>";
} else {
    echo "SQL Error: " . mysqli_error($conn);
}
?>