<?php
include('connect.php');
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'staff') { header("Location: login.html"); exit(); }

$orig_id = mysqli_real_escape_string($conn, $_POST['orig_book_id']);
$book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
$title   = mysqli_real_escape_string($conn, $_POST['title']);
$author  = mysqli_real_escape_string($conn, $_POST['author']);
$category= mysqli_real_escape_string($conn, $_POST['category']);
$year    = !empty($_POST['year']) ? intval($_POST['year']) : null;
$status  = mysqli_real_escape_string($conn, $_POST['status']);

// get existing image name
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM book WHERE book_id='$orig_id'"));
$oldImage = $row['image'] ?? null;

// handle upload if provided
$newImage = $oldImage;
if (!empty($_FILES['image']['name'])) {
    $file = $_FILES['image'];
    $allowed = ['image/jpeg','image/jpg','image/png'];
    if ($file['error'] === 0 && in_array($file['type'], $allowed) && $file['size'] <= 2*1024*1024) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $imageName = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
        $uploadDir = __DIR__ . '/uploads/books/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        move_uploaded_file($file['tmp_name'], $uploadDir . $imageName);
        $newImage = $imageName;
        // delete old
        if ($oldImage && file_exists($uploadDir . $oldImage)) unlink($uploadDir . $oldImage);
    } else {
        echo "<script>alert('Invalid image. Use JPG/PNG under 2MB.'); window.history.back();</script>";
        exit;
    }
}

// update
$stmt = mysqli_prepare($conn, "UPDATE book SET book_id=?, title=?, author=?, category=?, year=?, status=?, image=? WHERE book_id=?");
mysqli_stmt_bind_param($stmt, 'ssssisss', $book_id, $title, $author, $category, $year, $status, $newImage, $orig_id);
$ok = mysqli_stmt_execute($stmt);
if ($ok) {
    echo "<script>alert('Book updated successfully'); window.location='books.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}