<?php
include('connect.php');
session_start();

$staff_id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM staff WHERE staff_id='$staff_id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Staff</title>

<style>
body {
    background-color: #fdf7f2;
    font-family: "Poppins", sans-serif;
}

.form-wrapper {
    width: 450px;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    color: #7b2e2f;
    margin-bottom: 20px;
}

label {
    font-weight: bold;
    display: block;
    margin-top: 10px;
    color: #7b2e2f;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-top: 5px;
    margin-bottom: 10px;
    font-size: 15px;
}

button {
    width: 100%;
    padding: 12px;
    background-color: #8B2E2E;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 15px;
}

button:hover {
    background-color: #f39a2f;
}

.back-btn {
    background-color: #ccc;
    color: black;
    margin-top: 10px;
}

.back-btn:hover {
    background-color: #999;
}
</style>
</head>

<body>
<?php include('navbar.php'); ?>
<div class="form-wrapper">
    <h1>Edit Staff</h1>

    <form action="staff_edit_process.php" method="POST">

        <label>Staff ID:</label>
        <input type="text" name="staff_id" value="<?php echo $data['staff_id']; ?>" readonly>

        <label>Full Name:</label>
        <input type="text" name="staff_name" value="<?php echo $data['staff_name']; ?>" required>

        <label>Email:</label>
        <input type="email" name="staff_email" value="<?php echo $data['staff_email']; ?>" required>

        <label>Phone:</label>
        <input type="text" name="staff_phone" value="<?php echo $data['staff_phone']; ?>">

        <label>Password (leave blank to keep current):</label>
        <input type="password" name="staff_password">

        <button type="submit">Save Changes</button>
    </form>

    <button class="back-btn" onclick="window.location.href='staff.php'">Back</button>
</div>

</body>
</html>