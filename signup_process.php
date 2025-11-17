<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('connect.php');
session_start();

// Generate new Student ID (AM + number)
function generateStudentID($conn) {
    $result = mysqli_query($conn, "SELECT student_id FROM student ORDER BY student_id DESC LIMIT 1");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $last = intval(substr($row['student_id'], 2));
        $new = $last + 1;
        return "AM" . str_pad($new, 8, "0", STR_PAD_LEFT);
    } else {
        return "AM00000001";
    }
}

// Generate new Staff ID (ST + number)
function generateStaffID($conn) {
    $result = mysqli_query($conn, "SELECT staff_id FROM staff ORDER BY staff_id DESC LIMIT 1");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $last = intval(substr($row['staff_id'], 2));
        $new = $last + 1;
        return "ST" . str_pad($new, 3, "0", STR_PAD_LEFT);
    } else {
        return "ST001";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['student_name'];
    $email = $_POST['student_email'];
    $password = $_POST['student_password'];
    $role = $_POST['role'];   // student OR staff

    // Check duplicate email
    $check_student = mysqli_query($conn, "SELECT * FROM student WHERE student_email='$email'");
    $check_staff   = mysqli_query($conn, "SELECT * FROM staff WHERE staff_email='$email'");

    if (mysqli_num_rows($check_student) > 0 || mysqli_num_rows($check_staff) > 0) {
        echo "<script>
                alert('⚠️ This email is already registered.');
                window.history.back();
              </script>";
        exit();
    }

    // Insert based on role
    if ($role == "student") {

        $newID = generateStudentID($conn);

        $sql = "INSERT INTO student (student_id, student_name, student_email, student_password, role)
                VALUES ('$newID', '$name', '$email', '$password', 'student')";
    } 
    else if ($role == "staff") {

        $newStaffID = generateStaffID($conn);

        $sql = "INSERT INTO staff (staff_id, staff_name, staff_email, staff_password, role)
                VALUES ('$newStaffID', '$name', '$email', '$password', 'staff')";
    } 
    else {
        echo "<script>alert('❌ Invalid role selected.');</script>";
        exit();
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('✅ Signup successful! You can now log in.');
                window.location.href = 'login.html';
              </script>";
    } else {
        $error = mysqli_error($conn);
        echo "<script>
                alert('❌ Error: $error');
                window.history.back();
              </script>";
    }
}
?>
