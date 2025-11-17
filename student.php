<?php
include('connect.php');
session_start();

// ONLY staff can access student records
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'staff') {
    echo "<script>
            alert('Access denied. Staff only.');
            window.location.href='dashboard.php';
          </script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Records</title>

<style>
/* ======= GENERAL ======= */
body { 
    font-family: Arial; 
    background:#fff8f0; 
    margin:0;
    padding:0;
}

/* ======= HEADER ======= */
header {
    background:#7b2e2f;
    padding:15px 0;
    text-align:center;
    color:white;
    font-size:22px;
}

/* ======= NAVIGATION BAR ======= */
nav {
    background-color: #f39a2f;
    padding: 12px 0;
    text-align: center;
}

nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: inline-flex;
    gap: 25px;
}

nav ul li a {
    color: #fff;
    font-weight: 600;
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 5px;
    transition: 0.3s;
}

nav ul li a:hover {
    background-color: #fff;
    color: #7b2e2f;
}

nav ul li a.active {
    background-color: #7b2e2f;
    color: #fff;
}

nav ul li a.logout-link {
    background-color: #7b2e2f;
}

nav ul li a.logout-link:hover {
    background-color: #fff;
    color:#7b2e2f;
}

/* ======= CONTAINER ======= */
.container { 
    width: 900px; 
    margin:30px auto; 
    background:white; 
    padding:20px; 
    border-radius:10px; 
}

h2 { 
    color:#7b2e2f; 
    text-align:center; 
}

/* ======= TABLE ======= */
table { 
    width:100%; 
    border-collapse:collapse; 
    margin-top:20px; 
}

table, th, td { 
    border:1px solid #ccc; 
}

th { 
    background:#f39a2f; 
    color:white; 
    padding:10px; 
}

td { 
    padding:8px; 
    text-align:center; 
}

/* ======= BUTTONS ======= */
button { 
    padding:6px 10px; 
    border:none; 
    background:#7b2e2f; 
    color:white; 
    border-radius:5px; 
    cursor:pointer; 
}

button:hover { 
    background:#f39a2f; 
}

.add-btn { 
    float:right; 
    background:#f39a2f; 
    margin-bottom:15px; 
}
</style>

</head>
<body>
	<?php include('navbar.php'); ?>

<!-- HEADER -->
<header>
    <h2>Campus Library System</h2>
</header>

<!-- MAIN CONTENT -->
<div class="container">
<h2>Student Records</h2>

<!-- ADD NEW STUDENT BUTTON -->
<button class="add-btn" onclick="window.location.href='student_add.php'">Add New Student</button>

<!-- TABLE -->
<table>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Program</th>
  <th>Phone</th>
  <th>Actions</th>
</tr>

<?php
$query = "SELECT * FROM student ORDER BY student_name ASC";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['student_id']}</td>
            <td>{$row['student_name']}</td>
            <td>{$row['student_program']}</td>
            <td>{$row['student_phone']}</td>
            <td>
                <button onclick=\"window.location.href='student_edit.php?id={$row['student_id']}'\">Edit</button>
                <button onclick=\"if(confirm('Delete this student?')) 
                    window.location.href='student_delete.php?id={$row['student_id']}'\">Delete</button>
            </td>
          </tr>";
}
?>
</table>

</div>

</body>
</html>