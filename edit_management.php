<?php
include('connect.php');
session_start();

// Must be logged in as staff
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.html");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: book_management.php");
    exit();
}

$id = $_GET['id'];

$q = "
SELECT bm.*, b.title AS book_title, s.student_name, st.staff_name
FROM book_management bm
LEFT JOIN book b ON bm.book_id = b.book_id
LEFT JOIN student s ON bm.student_id = s.student_id
LEFT JOIN staff st ON bm.staff_id = st.staff_id
WHERE bm.management_id = '$id'
";

$res = mysqli_query($conn, $q);
$data = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Borrow Record</title>
<style>
body{background:#fdf7f2;font-family:Poppins;margin:0;padding:30px;}
.form-box{
  width:480px;margin:auto;background:#fff;padding:25px;
  border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.1)
}
label{display:block;margin-top:12px;font-weight:600;color:#7b2e2f}
input,button{width:100%;padding:10px;margin-top:6px;border-radius:6px;border:1px solid #ccc}
button{background:#7b2e2f;color:#fff;font-weight:bold;border:none}
button:hover{background:#f39a2f}
</style>
</head>
<body>

<div class="form-box">
<h2>Edit Borrow Record</h2>

<form action="edit_management_process.php" method="post">
    <input type="hidden" name="id" value="<?= $data['management_id'] ?>">

    <label>Student ID:</label>
    <input type="text" name="student_id" value="<?= $data['student_id'] ?>">

    <label>Book ID:</label>
    <input type="text" name="book_id" value="<?= $data['book_id'] ?>">

    <label>Staff ID:</label>
    <input type="text" name="staff_id" value="<?= $data['staff_id'] ?>">

    <label>Date:</label>
    <input type="date" name="management_date" value="<?= $data['management_date'] ?>">

    <label>Time:</label>
    <input type="time" name="management_time" value="<?= $data['management_time'] ?>">

    <button type="submit">Save Changes</button>
</form>

<button onclick="location.href='book_management.php'" 
style="background:#ccc;color:#000;margin-top:10px;">
Back
</button>

</div>

</body>
</html>