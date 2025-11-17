<?php
include('connect.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['student_email'];       // Login form uses student_email
    $password = $_POST['student_password']; // and student_password for BOTH

    // LOGIN AS STUDENT
    $query_student = "SELECT * FROM student WHERE student_email='$email' AND student_password='$password'";
    $result_student = mysqli_query($conn, $query_student);

    // LOGIN AS STAFF
    $query_staff = "SELECT * FROM staff WHERE staff_email='$email' AND staff_password='$password'";
    $result_staff = mysqli_query($conn, $query_staff);

    // STUDENT LOGIN SUCCESS
    if (mysqli_num_rows($result_student) == 1) {

        $row = mysqli_fetch_assoc($result_student);

        $_SESSION['email']      = $row['student_email'];
        $_SESSION['role']       = "student";
        $_SESSION['student_id'] = $row['student_id'];  // IMPORTANT!!

        echo "<script>
        alert('Welcome Student!');
        window.location.href = 'index.php';   // redirect to home page
      </script>";
        exit();
    }

    // STAFF LOGIN SUCCESS
    if (mysqli_num_rows($result_staff) == 1) {

        $row = mysqli_fetch_assoc($result_staff);

        $_SESSION['email']    = $row['staff_email'];
        $_SESSION['role']     = "staff";
        $_SESSION['staff_id'] = $row['staff_id']; // IMPORTANT!!

        echo "<script>
                alert('Welcome Staff/Admin!');
                window.location.href = 'dashboard.php';
              </script>";
        exit();
    }

    // LOGIN FAILED
    echo "<script>
            alert('❌ Invalid email or password.');
            window.location.href = 'login.html';
          </script>";
}
?>