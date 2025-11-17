<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>

<style>
/* ====== GLOBAL NAVBAR STYLE (Works on all pages) ====== */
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
}
</style>

<nav class="navbar">
    <div class="logo">Campus Library</div>

    <ul class="nav-links">
        <?php if ($role === 'staff'): ?>

            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="book_management.php">Book Management</a></li>
            <li><a href="student.php">Students</a></li>
            <li><a href="staff.php">Staff</a></li>
            <li><a href="books.php">Books</a></li>

        <?php else: ?>

            <li><a href="index.php">Home</a></li>
            <li><a href="student_register.php">Registration Form</a></li>
            <li><a href="books.php">Books</a></li>

        <?php endif; ?>

        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>