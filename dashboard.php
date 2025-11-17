<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.html");
  exit();
}

// ONLY STAFF CAN ACCESS DASHBOARD
if ($_SESSION['role'] !== 'staff') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Library | Dashboard</title>
  <style>
    :root {
      --orange: #f39a2f;
      --maroon: #7b2e2f;
      --text-dark: #333;
      --text-light: #fff;
      --bg-light: #fdf7f2;
      --radius: 8px;
    }

    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
    }

    header {
      background-color: var(--maroon);
      color: var(--text-light);
      padding: 15px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    header h1 {
      font-size: 22px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
      margin: 0;
      padding: 0;
    }

    nav ul li {
      position: relative;
    }

    nav ul li a {
      color: var(--text-light);
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
      padding: 8px 10px;
      border-radius: 4px;
    }

    nav ul li a:hover {
      background-color: var(--orange);
    }

    /* DASHBOARD SECTION */
    .dashboard {
      padding: 40px 60px;
    }

    .dashboard h2 {
      color: var(--maroon);
      margin-bottom: 25px;
    }

    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 20px;
    }

    .card {
      background-color: var(--text-light);
      border-radius: var(--radius);
      padding: 25px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    .card h3 {
      color: var(--maroon);
      font-size: 22px;
      margin-bottom: 10px;
    }

    .card p {
      color: var(--orange);
      font-size: 28px;
      font-weight: bold;
      margin: 0;
    }

    footer {
      background-color: var(--maroon);
      color: white;
      text-align: center;
      padding: 15px;
      font-size: 14px;
      margin-top: 40px;
    }
  </style>
</head>
<body>
	
	<?php include('navbar.php'); ?>

  <header>
	
    <h1>📊 Campus Library Dashboard</h1>
  </header>

  <section class="dashboard">
    <h2>Welcome, Admin 👋</h2>
    <div class="stats-container">
      <div class="card">
        <h3>Total Students</h3>
        <p>120</p>
      </div>
      <div class="card">
        <h3>Total Staff</h3>
        <p>10</p>
      </div>
      <div class="card">
        <h3>Total Books</h3>
        <p>450</p>
      </div>
      <div class="card">
        <h3>Books Borrowed</h3>
        <p>85</p>
      </div>
    </div>
  </section>

  <footer>
    © 2025 Campus Library System | Dashboard Page
  </footer>
<!-- ABOUT US SECTION -->
<section style="background-color:#7b2e2f; color:white; padding:50px 20px; text-align:center;">
    <h2 style="font-size:28px; margin-bottom:10px;">About Campus Library System</h2>
    <p style="max-width:900px; margin:0 auto; font-size:18px; line-height:1.6;">
        The Campus Library System is designed to simplify book borrowing, student record management, 
        and staff operations. Our goal is to provide an efficient, user-friendly platform that improves 
        access to educational resources for all students and enhances administrative workflow for staff.
    </p>
</section>
</body>
</html>
