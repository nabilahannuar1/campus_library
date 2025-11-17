<?php
include('connect.php');
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.html"); exit();
}

// sanitize
$book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
$title   = mysqli_real_escape_string($conn, $_POST['title']);
$author  = mysqli_real_escape_string($conn, $_POST['author']);
$category= mysqli_real_escape_string($conn, $_POST['category']);
$year    = !empty($_POST['year']) ? intval($_POST['year']) : null;
$status  = mysqli_real_escape_string($conn, $_POST['status']);

// handle file upload
$imageName = null;
if (!empty($_FILES['image']['name'])) {
    $file = $_FILES['image'];
    $allowed = ['image/jpeg','image/jpg','image/png'];
    if ($file['error'] === 0 && in_array($file['type'], $allowed) && $file['size'] <= 2*1024*1024) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $imageName = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
        $uploadDir = __DIR__ . '/uploads/books/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        move_uploaded_file($file['tmp_name'], $uploadDir . $imageName);
    } else {
        echo "<script>alert('Invalid image. Use JPG/PNG under 2MB.'); window.history.back();</script>";
        exit;
    }
}

// insert
$stmt = mysqli_prepare($conn, "INSERT INTO book (book_id, title, author, category, year, status, image) VALUES (?,?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, 'sssssds', $book_id, $title, $author, $category, $year, $status, $imageName);
$ok = mysqli_stmt_execute($stmt);
if ($ok) {
    echo "<script>alert('Book added successfully'); window.location='books.php';</script>";
} else {
    $err = mysqli_error($conn);
    echo "<script>alert('Error: " . addslashes($err) . "'); window.history.back();</script>";
}