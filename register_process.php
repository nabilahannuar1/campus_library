<?php
include('connect.php');
session_start();

// Only allow students
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'student') {
    echo "<script>
            alert('You must login as a student.');
            window.location.href='login.html';
          </script>";
    exit();
}

// Process form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['student_name'];
    $id = $_POST['student_id'];
    $course = $_POST['student_program'];
    $semester = $_POST['semester'];
    $phone = $_POST['student_phone'];
    $address = $_POST['address'];
    $email = $_SESSION['email'];

    $sql = "UPDATE student SET 
                student_id='$id',
                student_name='$name',
                student_program='$course',
                semester='$semester',
                student_phone='$phone',
                address='$address'
            WHERE student_email='$email'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Registration completed!');
                window.location.href = 'student.php';
              </script>";
    } else {
        echo "<script>
                alert('Error: " . addslashes(mysqli_error($conn)) . "');
                window.history.back();
              </script>";
    }
}
?>