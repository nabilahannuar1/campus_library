<?php
session_start();

// If user is not logged in, send them to login page
if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}
?>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Library</title>
  <style>
  /* ======= COLORS ======= */
  :root {
    --orange: #f39a2f;
    --maroon: #7b2e2f;
    --text-dark: #333;
    --text-light: #fff;
    --bg-light: #fdf7f2;
    --radius: 8px;
  }

  /* ======= GLOBAL ======= */
  body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    background-color: var(--bg-light);
    color: var(--text-dark);
  }

  a {
    text-decoration: none;
    color: inherit;
  }

  /* ======= NAVBAR ======= */
  header {
    background-color: var(--maroon);
    color: var(--text-light);
    padding: 15px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
	  position: relative;
z-index: 10;

  }

  header h1 {
    font-size: 24px;
    letter-spacing: 1px;
  }

  nav ul {
    list-style: none; /* removes bullets */
    margin: 0;
    padding: 0;
    display: flex;
    gap: 20px;
  }

  nav ul li {
    position: relative;
  }

  nav ul li a {
    color: var(--text-light);
    font-weight: 500;
    padding: 8px 10px;
    border-radius: 4px;
    transition: 0.3s;
  }

  nav ul li a:hover {
    background-color: var(--orange);
  }

  /* ======= DROPDOWN MENU FIX ======= */
nav ul li {
  position: relative;
}

nav ul li ul {
  position: absolute;
  top: 100%;
  left: 0;
  background-color: var(--maroon);
  border-radius: var(--radius);
  display: none;
  flex-direction: column;
  padding: 8px 0;
  min-width: 160px;
  z-index: 9999;
}

nav ul li:hover > ul {
  display: flex;
}

nav ul li ul li {
  width: 100%;
}

nav ul li ul li a {
  display: block;
  padding: 10px 16px;
  color: var(--text-light);
  white-space: nowrap;
}

nav ul li ul li a:hover {
  background-color: var(--orange);
  color: var(--text-light);
}


  /* ======= LOGOUT BUTTON IN NAVBAR ======= */
nav ul li a.logout-link {
  background-color: var(--orange);
  color: #fff;
  border-radius: 6px;
  padding: 6px 12px;
  transition: 0.3s;
}

nav ul li a.logout-link:hover {
  background-color: #fff;
  color: var(--maroon);
}


  /* ======= HERO SECTION ======= */
  .hero {
    background: linear-gradient(to right, var(--orange), var(--maroon));
    color: white;
    text-align: center;
    padding: 80px 20px;
  }

  .hero h2 {
    font-size: 36px;
    margin-bottom: 10px;
  }

  .hero p {
    font-size: 18px;
    margin-bottom: 20px;
  }

  .hero button {
    background-color: white;
    color: var(--maroon);
    border: none;
    padding: 12px 25px;
    border-radius: var(--radius);
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
  }

  .hero button:hover {
    background-color: var(--orange);
    color: white;
  }

  /* ======= FOOTER ======= */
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
</div>

  <header>
    <h1>📚 Campus Library</h1>
  </header>
	
	<!-- Library Image Section -->
<div style="text-align:center; margin-top:30px;">
    <img src="images/library.jpg" 
         alt="Library Photo" 
         style="width:80%; max-width:900px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.3);">
</div>

  <section class="hero">
    <h2>Welcome to Campus Library</h2>
    <p>Your one-stop system to manage, search, and borrow books easily.</p>
  </section>

  <footer>
    © 2025 Campus Library System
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

