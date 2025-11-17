<?php
// student_register.php
include('connect.php');
session_start();

// REQUIRE login + student role
if (!isset($_SESSION['email'])) {
    echo "<script>alert('⚠️ Please log in first before accessing the registration form.'); window.location.href='login.html';</script>";
    exit();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    echo "<script>alert('⚠️ Only students can access this page.'); window.location.href='dashboard.php';</script>";
    exit();
}

$email = $_SESSION['email'];

// Fetch current student data (if any)
$data = array(
    'student_id' => '',
    'student_name' => '',
    'student_email' => $email,
    'student_phone' => '',
    'student_course' => '',
    'semester' => '',
    'address' => ''
);

$query = "SELECT * FROM student WHERE student_email = '" . mysqli_real_escape_string($conn, $email) . "' LIMIT 1";
$result = mysqli_query($conn, $query);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    foreach ($data as $k => $_) {
        if (isset($row[$k])) $data[$k] = $row[$k];
    }
}


$course = isset($data['student_course']) ? $data['student_course'] : '';
$semester = isset($data['semester']) ? $data['semester'] : '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Student Registration Form</title>
<style>
body { background:#fff8f0; font-family: Arial, sans-serif; }
.container { width:720px; margin:40px auto; padding:18px; border:1px solid #aac; background:#fff; }
h2 { text-align:center; color:#333; }
table { width:100%; border-collapse:collapse; }
td.label { width:160px; vertical-align:top; padding:8px; font-weight:bold; }
td.input { padding:8px; }
input[type="text"], input[type="email"], textarea, select {
  width:100%; padding:8px; border:1px solid #ccc; border-radius:3px;
}
textarea { min-height:80px; }
.btn { display:inline-block; background:#8B2E2E; color:#fff; padding:10px 18px; border-radius:6px; text-decoration:none; border:none; cursor:pointer;}
</style>
</head>
<body>
	<?php include('navbar.php'); ?>
<div class="container">
  <h2>Registration Form</h2>

  <form action="register_process.php" method="post">
  <table>
    <tr>
      <td class="label">Student's Name :</td>
      <td class="input">
        <input type="text" name="student_name" required
         value="<?php echo htmlspecialchars(isset($data['student_name']) ? $data['student_name'] : '', ENT_QUOTES); ?>">
      </td>
    </tr>

    <tr>
      <td class="label">ID No. :</td>
      <td class="input">
        <input type="text" name="student_id" required
         placeholder="e.g. AM2412018258"
         value="<?php echo htmlspecialchars(isset($data['student_id']) ? $data['student_id'] : '', ENT_QUOTES); ?>">
      </td>
    </tr>

    <tr>
      <td class="label">Program :</td>
      <td class="input">
        <select name="student_course" required>
          <option value="">-- Select Program --</option>
          <option value="Diploma in Computer Science" <?php if ($course === 'Diploma in Computer Science') echo 'selected'; ?>>Diploma in Computer Science</option>
          <option value="Diploma in Information Technology" <?php if ($course === 'Diploma in Information Technology') echo 'selected'; ?>>Diploma in Information Technology</option>
          <option value="Bachelor in Computer Science" <?php if ($course === 'Bachelor in Computer Science') echo 'selected'; ?>>Bachelor in Computer Science</option>
          <option value="Bachelor in Information Technology" <?php if ($course === 'Bachelor in Information Technology') echo 'selected'; ?>>Bachelor in Information Technology</option>
        </select>
      </td>
    </tr>

    <tr>
      <td class="label">Semester :</td>
<td class="input">
    <select name="semester" required>
        <option value="">-- Select Semester --</option>
        <?php 
        for ($i = 1; $i <= 9; $i++) {
            $value = "Semester $i";
            $selected = ($semester === $value) ? "selected" : "";
            echo "<option value='$value' $selected>$value</option>";
        }
        ?>
    </select>
</td>
    </tr>

    <tr>
      <td class="label">Phone No. :</td>
      <td class="input">
        <input type="text" name="student_phone" value="<?php echo htmlspecialchars(isset($data['student_phone']) ? $data['student_phone'] : '', ENT_QUOTES); ?>">
      </td>
    </tr>

    <tr>
      <td class="label">Address :</td>
      <td class="input">
        <textarea name="address"><?php echo htmlspecialchars(isset($data['address']) ? $data['address'] : '', ENT_QUOTES); ?></textarea>
      </td>
    </tr>

    <tr>
      <td class="label">Email :</td>
      <td class="input">
        <input type="email" name="student_email" readonly
         value="<?php echo htmlspecialchars(isset($data['student_email']) ? $data['student_email'] : '', ENT_QUOTES); ?>">
      </td>
    </tr>

    <tr>
      <td></td>
      <td style="padding-top:12px;">
        <button type="submit" class="btn">Register</button>
        &nbsp;
        <a href="student.php" style="text-decoration:none; color:#8B2E2E;">Cancel</a>
      </td>
    </tr>

  </table>
  </form>
</div>
</body>
</html>