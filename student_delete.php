<?php
include('connect.php');
session_start();

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<script>alert('Access denied. Staff only.'); window.location.href='dashboard.php';</script>";
    exit();
}

if (!isset($_GET['id'])) {
    echo "<script>alert('Student ID missing.'); window.location.href='student.php';</script>";
    exit();
}

$student_id = $_GET['id'];

$sql = "DELETE FROM student WHERE student_id='$student_id'";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Student deleted successfully.'); window.location.href='student.php';</script>";
} else {
    echo "<script>alert('Error: " . addslashes(mysqli_error($conn)) . "'); window.location.href='student.php';</script>";
}
?>