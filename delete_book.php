<?php
include('connect.php');
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'staff') { header("Location: login.html"); exit(); }
if (!isset($_GET['id'])) { header("Location: books.php"); exit(); }

$id = mysqli_real_escape_string($conn, $_GET['id']);
// get image name
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM book WHERE book_id='$id'"));
if ($row && !empty($row['image'])) {
    $path = __DIR__.'/uploads/books/'.$row['image'];
    if (file_exists($path)) @unlink($path);
}
mysqli_query($conn, "DELETE FROM book WHERE book_id='$id'");
echo "<script>alert('Book deleted'); window.location='books.php';</script>";
