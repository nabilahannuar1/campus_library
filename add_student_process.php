<?php
include('connect.php');
session_start();

// Only staff can add new students
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<script>
            alert('Access denied! Staff only.');
            window.location.href='login.html';
          </script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id       = $_POST['student_id'];
    $name     = $_POST['student_name'];
    $email    = $_POST['student_email'];
    $program  = $_POST['student_program'];
    $semester = $_POST['semester'];
    $phone    = $_POST['student_phone'];
    $address  = $_POST['address'];

    // Default password for new students (same as ID)
    $default_password = $id;

    $sql = "INSERT INTO student 
            (student_id, student_name, student_email, student_program, semester, student_phone, address, student_password, role)
            VALUES 
            ('$id', '$name', '$email', '$program', '$semester', '$phone', '$address', '$default_password', 'student')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('New student added successfully!');
                window.location.href='student.php';
              </script>";
    } else {
        echo "<script>
                alert('Database Error: " . addslashes(mysqli_error($conn)) . "');
                window.history.back();
              </script>";
    }
}
?>