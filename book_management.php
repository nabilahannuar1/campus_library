<?php
include('connect.php');
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

// Fetch borrowing records
$query = "
    SELECT 
        bm.management_id,
        b.title AS book_title,
        s.student_name,
        st.staff_name,
        bm.management_date,
        bm.management_time
    FROM book_management bm
    LEFT JOIN book b ON bm.book_id = b.book_id
    LEFT JOIN student s ON bm.student_id = s.student_id
    LEFT JOIN staff st ON bm.staff_id = st.staff_id
    ORDER BY bm.management_date DESC, bm.management_time DESC
";

$result = mysqli_query($conn, $query);
if (!$result) {
    die("<b>SQL ERROR:</b> " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Campus Library | Book Management</title>

<style>
:root {
  --orange: #f39a2f;
  --maroon: #7b2e2f;
  --bg-light: #fdf7f2;
  --radius: 8px;
}

body {
  font-family: "Poppins", sans-serif;
  background-color: var(--bg-light);
  margin: 0;
}

.container {
  background-color: white;
  width: 85%;
  margin: 40px auto;
  padding: 25px;
  border-radius: var(--radius);
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

h2 {
  color: var(--maroon);
  text-align: center;
  margin-top: 10px;
}

.add-btn {
  background-color: var(--orange);
  color: white;
  padding: 10px 20px;
  border-radius: var(--radius);
  float: right;
  margin-bottom: 15px;
  text-decoration: none;
  font-weight: bold;
}

.add-btn:hover { background-color: var(--maroon); }

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

th, td {
  padding: 12px;
  border: 1px solid #ddd;
}

th {
  background-color: var(--orange);
  color: white;
}

button {
  background-color: var(--maroon);
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: var(--radius);
  cursor: pointer;
}

button:hover { background-color: var(--orange); }
</style>
</head>
<body>

<?php include('navbar.php'); ?>  <!-- ONLY NAVBAR -->

<div class="container">
  <h2>Book Borrowing Records</h2>

  <a href="add_management.php" class="add-btn">Add New Record</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Book Title</th>
      <th>Borrower</th>
      <th>Staff In-Charge</th>
      <th>Date</th>
      <th>Time</th>
      <th>Actions</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "
            <tr>
                <td>{$row['management_id']}</td>
                <td>{$row['book_title']}</td>
                <td>{$row['student_name']}</td>
                <td>{$row['staff_name']}</td>
                <td>{$row['management_date']}</td>
                <td>{$row['management_time']}</td>

                <td>
                    <a href='edit_management.php?id={$row['management_id']}'>
                        <button>Edit</button>
                    </a>

                    <a href='delete_management.php?id={$row['management_id']}'
                       onclick=\"return confirm('Are you sure you want to delete this record?');\">
                        <button>Delete</button>
                    </a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7' style='text-align:center;'>No records found.</td></tr>";
    }
    ?>
  </table>
</div>

</body>
</html>