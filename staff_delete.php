<?php
include('connect.php');
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM staff WHERE staff_id='$id'");

echo "<script>alert('Staff deleted!'); window.location='staff.php';</script>";
?>