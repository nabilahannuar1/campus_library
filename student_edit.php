<?php
include('connect.php');
session_start();

// Staff only
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<script>alert('Access denied. Staff only.'); window.location.href='dashboard.php';</script>";
    exit();
}

// Must receive student_id
if (!isset($_GET['id'])) {
    echo "<script>alert('Student ID missing.'); window.location.href='student.php';</script>";
    exit();
}

$student_id = $_GET['id'];

// Get student details
$sql = "SELECT * FROM student WHERE student_id='$student_id' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Student not found.'); window.location.href='student.php';</script>";
    exit();
}

$student = mysqli_fetch_assoc($result);

// Update form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['student_name'];
    $program = $_POST['student_program'];
    $semester = $_POST['semester'];
    $phone = $_POST['student_phone'];
    $address = $_POST['address'];
    $email = $_POST['student_email'];

    $update = "UPDATE student SET
                student_name='$name',
                student_program='$program',
                semester='$semester',
                student_phone='$phone',
                address='$address',
                student_email='$email'
                WHERE student_id='$student_id'";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Student updated successfully!'); window.location.href='student.php';</script>";
    } else {
        echo "<script>alert('Error: " . addslashes(mysqli_error($conn)) . "');</script>";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<style>
body { background:#fff8f0; font-family:Arial; }
.container { width:700px; margin:40px auto; background:white; padding:20px; border-radius:10px; }
label { font-weight:bold; margin-top:10px; display:block; }
input, textarea, select { width:100%; padding:8px; border-radius:5px; border:1px solid #ccc; }
button { background:#7b2e2f; color:white; padding:10px; margin-top:15px; border:none; border-radius:5px; cursor:pointer; }
button:hover { background:#f39a2f; }
</style>
</head>
<body>
	<?php include('navbar.php'); ?>

<div class="container">
<h2>Edit Student</h2>

<form method="post">

<label>Student ID (cannot change):</label>
<input type="text" value="<?php echo $student['student_id']; ?>" disabled>

<label>Full Name:</label>
<input type="text" name="student_name" value="<?php echo $student['student_name']; ?>" required>

<label>Email:</label>
<input type="email" name="student_email" value="<?php echo $student['student_email']; ?>">

<label>Program:</label>
<input type="text" name="student_program" value="<?php echo $student['student_program']; ?>">

<label>Semester:</label>
<select name="semester">
<?php
for ($i=1; $i<=9; $i++) {
    $sel = ($student['semester'] == "Semester $i") ? "selected" : "";
    echo "<option value='Semester $i' $sel>Semester $i</option>";
}
?>
</select>

<label>Phone:</label>
<input type="text" name="student_phone" value="<?php echo $student['student_phone']; ?>">

<label>Address:</label>
<textarea name="address"><?php echo $student['address']; ?></textarea>

<button type="submit">Update Student</button>

</form>
</div>

</body>
</html>