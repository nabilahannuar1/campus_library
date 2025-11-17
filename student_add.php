<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<script>alert('Access denied! Staff only.'); window.location='login.html';</script>";
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Add New Student</title>

<style>
body { background:#fff8f0; font-family:Arial, sans-serif; }
.container { 
    width:720px; 
    margin:40px auto; 
    padding:20px; 
    background:white; 
    border:1px solid #ccc; 
}
h2 { text-align:center; margin-bottom:20px; }
table { width:100%; }
td.label { width:180px; padding:10px; font-weight:bold; }
td.input { padding:10px; }
input, textarea, select {
    width:100%; padding:8px;
    border:1px solid #aaa; border-radius:4px;
}
textarea { min-height:80px; }
.btn {
    background:#8B2E2E; 
    color:white; 
    padding:10px 18px; 
    border:none; 
    border-radius:6px;
    cursor:pointer;
}
.cancel {
    margin-left:10px;
    color:#8B2E2E;
    text-decoration:none;
}
</style>

</head>
<body>

<div class="container">
<h2>Add New Student</h2>

<form method="POST" action="add_student_process.php">
<table>

<tr>
<td class="label">ID No. :</td>
<td class="input">
<input type="text" name="student_id" required placeholder="e.g. AM2412018258">
</td>
</tr>

<tr>
<td class="label">Full Name :</td>
<td class="input">
<input type="text" name="student_name" required>
</td>
</tr>

<tr>
<td class="label">Email (optional) :</td>
<td class="input">
<input type="email" name="student_email">
</td>
</tr>

<tr>
<td class="label">Program :</td>
<td class="input">
<select name="student_program" required>
<option value="">-- Select Program --</option>
<option>Diploma in Computer Science</option>
<option>Diploma in Information Technology</option>
<option>Bachelor in Computer Science</option>
<option>Bachelor in Information Technology</option>
</select>
</td>
</tr>

<tr>
<td class="label">Semester :</td>
<td class="input">
<select name="semester" required>
<?php for ($i=1; $i<=9; $i++) echo "<option>Semester $i</option>"; ?>
</select>
</td>
</tr>

<tr>
<td class="label">Phone :</td>
<td class="input">
<input type="text" name="student_phone">
</td>
</tr>

<tr>
<td class="label">Address :</td>
<td class="input">
<textarea name="address"></textarea>
</td>
</tr>

<tr>
<td></td>
<td>
<button class="btn" type="submit">Add Student</button>
<a href="student.php" class="cancel">Cancel</a>
</td>
</tr>

</table>
</form>

</div>
</body>
</html>