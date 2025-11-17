<?php
include('connect.php');
session_start();

// Only staff (admin) can edit staff records
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<script>alert('Access denied! Staff only.'); window.location='login.html';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id     = $_POST['staff_id'];
    $name   = $_POST['staff_name'];
    $email  = $_POST['staff_email'];
    $phone  = $_POST['staff_phone'];

    $sql = "UPDATE staff SET 
                staff_name='$name',
                staff_email='$email',
                staff_phone='$phone'
            WHERE staff_id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Staff record updated!'); window.location='staff.php';</script>";
    } else {
        echo "<script>alert('Error: " . addslashes(mysqli_error($conn)) . "'); window.history.back();</script>";
    }
}
?>