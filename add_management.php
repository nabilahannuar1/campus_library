<?php
include('connect.php');
session_start();

if (!isset($_SESSION['staff_id'])) {
    echo "<script>alert('You must login as staff to add records.'); 
          window.location.href='login.html';</script>";
    exit();
}

$staff_id = $_SESSION['staff_id']; // Auto-fill staff ID
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Borrowing Record</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #fff7f0;
    padding: 30px;
}
.form-box {
    width: 500px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px #ccc;
}
label { margin-top: 12px; font-weight: bold; display: block; }
input { width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; }
button {
    width: 100%;
    padding: 12px;
    background: #8B2E2E;
    color: white;
    border: none;
    border-radius: 8px;
    margin-top: 20px;
}
button:hover {
    background: #A53D3D;
}
</style>
</head>

<body>

<div class="form-box">
    <h2>Add Borrowing Record</h2>

    <form action="insert_management.php" method="POST">

        <label>Student ID (Borrower):</label>
        <input type="text" name="student_id" placeholder="Enter Student ID" required>

        <label>Book ID:</label>
        <input type="text" name="book_id" placeholder="Enter Book ID" required>

        <label>Staff ID:</label>
        <input type="text" value="<?php echo $staff_id; ?>" readonly>

        <input type="hidden" name="staff_id" value="<?php echo $staff_id; ?>">

        <label>Borrow Date:</label>
        <input type="date" name="management_date" required>

        <label>Borrow Time:</label>
        <input type="time" name="management_time" required>

        <button type="submit">Save Record</button>
		
		<button type="button" onclick="location.href='book_management.php'"
style="background:#ccc;color:#000;margin-top:10px;">
Back
</button>

    </form>
</div>

</body>
</html>