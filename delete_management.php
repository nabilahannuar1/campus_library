<?php
include('connect.php');
session_start();

if (!isset($_GET['id'])) {
    header("Location: book_management.php");
    exit();
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM book_management WHERE management_id='$id'");

echo "<script>
alert('Record deleted successfully');
window.location.href='book_management.php';
</script>";
?>