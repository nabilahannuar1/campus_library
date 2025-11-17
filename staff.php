<?php
include('connect.php');
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

// Fetch staff records
$query = "SELECT * FROM staff ORDER BY staff_id ASC";
$result = mysqli_query($conn, $query);

$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff | Campus Library</title>

<style>
  :root {
    --orange: #f39a2f;
    --maroon: #7b2e2f;
    --light-bg: #fdf7f2;
    --radius: 8px;
  }
  body {
    font-family: "Poppins", sans-serif;
    background-color: var(--light-bg);
    margin: 0;
  }

  /* CLEAN NAVBAR */
  .navbar {
      background-color: #7b2e2f;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
  }

  .navbar .logo {
      color: white;
      font-size: 22px;
      font-weight: 700;
  }

  .navbar .nav-links {
      list-style: none;
      display: flex;
      gap: 25px;
      padding: 0;
      margin: 0;
  }

  .navbar .nav-links li a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      padding: 8px 15px;
      border-radius: 6px;
      transition: 0.3s ease;
  }

  .navbar .nav-links li a:hover {
      background-color: #f39a2f;
      color: white;
  }

  /* PAGE HEADER */
  header {
    background-color: var(--maroon);
    color: white;
    padding: 15px 0;
    text-align: center;
  }

  /* CONTAINER & TABLE */
  .container {
    width: 90%;
    max-width: 1000px;
    margin: 30px auto;
    background: white;
    padding: 25px;
    border-radius: var(--radius);
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
  }
  th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
  }
  th {
    background-color: var(--orange);
    color: white;
  }

  /* BUTTONS */
  .add-btn {
    background-color: var(--orange);
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: var(--radius);
    cursor: pointer;
    float: right;
    font-weight: bold;
  }
  .add-btn:hover {
    background-color: var(--maroon);
  }
  .action-btn {
    background-color: var(--maroon);
    color: white;
    border: none;
    padding: 6px 10px;
    border-radius: var(--radius);
    cursor: pointer;
  }
  .action-btn:hover {
    background-color: var(--orange);
  }
  .delete-btn {
    background-color: #b91c1c;
  }
  .delete-btn:hover {
    background-color: #ef4444;
  }
</style>
</head>

<body>
	<?php include('navbar.php'); ?>

<header>
  <h2>Campus Library System</h2>
</header>

<div class="container">
  <h1>Staff Records</h1>

  <a href="staff_add.php"><button class="add-btn">Add New Staff</button></a>

  <table>
    <thead>
      <tr>
        <th>Staff ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) : ?>
      <tr>
        <td><?= $row['staff_id'] ?></td>
        <td><?= $row['staff_name'] ?></td>
        <td><?= $row['staff_email'] ?></td>
        <td><?= $row['staff_phone'] ?></td>

        <td>
          <a href="staff_edit.php?id=<?= $row['staff_id'] ?>">
            <button class="action-btn">Edit</button>
          </a>

          <a href="staff_delete.php?id=<?= $row['staff_id'] ?>" 
             onclick="return confirm('Are you sure to delete this staff?');">
            <button class="action-btn delete-btn">Delete</button>
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>

  </table>
</div>

</body>
</html>