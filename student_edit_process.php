<?php
session_start();
include('connect.php');

// Only staff can update records
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<script>alert('Access denied!'); window.location.href='student.php';</script>";
    exit();
}

$id = $_POST['student_id'];
$name = $_POST['student_name'];
$program = $_POST['student_program'];
$semester = $_POST['semester'];
$phone = $_POST['student_phone'];
$address = $_POST['address'];
$email = $_POST['email'];

$sql = "UPDATE student SET 
            student_name='$name',
            student_program='$program',
            semester='$semester',
            student_phone='$phone',
            address='$address'
        WHERE student_id='$id'";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Student updated successfully!'); 
    window.location.href='student.php';</script>";
} else {
    echo "<script>alert('Error: ".mysqli_error($conn)."'); 
    window.history.back();</script>";
}
?>