<?php
include('connect.php');
session_start();

// Only staff can insert new staff
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<script>alert('Access denied! Staff only.'); window.location='login.html';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id     = $_POST['staff_id'];
    $name   = $_POST['staff_name'];
    $email  = $_POST['staff_email'];
    $phone  = $_POST['staff_phone'];
    $role   = "staff";

    $sql = "INSERT INTO staff (staff_id, staff_name, staff_email, staff_phone, role)
            VALUES ('$id', '$name', '$email', '$phone', '$role')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Staff added successfully!'); window.location='staff.php';</script>";
    } else {
        echo "<script>alert('Error: " . addslashes(mysqli_error($conn)) . "'); window.history.back();</script>";
    }
}
?>