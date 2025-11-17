<?php
include('connect.php');
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.html"); exit();
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Add Book</title>
<style>
  body{background:#fdf7f2;font-family:Poppins,Arial;margin:0}
  .form-wrapper{width:520px;margin:40px auto;background:#fff;padding:26px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,.06)}
  h1{color:#7b2e2f;text-align:center}
  label{display:block;margin-top:12px;color:#7b2e2f;font-weight:600}
  input[type=text], input[type=number], input[type=file], select {width:100%;padding:10px;border-radius:8px;border:1px solid #ccc;margin-top:6px}
  button{width:100%;padding:12px;margin-top:18px;border:none;border-radius:8px;background:#8B2E2E;color:#fff;font-size:16px;cursor:pointer}
  button:hover{background:#f39a2f}
  .back-btn{background:#ccc;color:#000;margin-top:8px}
</style>
</head>
<body>
<div class="form-wrapper">
  <h1>Add New Book</h1>
  <form action="add_book_process.php" method="post" enctype="multipart/form-data">
    <label>Book ID:</label>
    <input type="text" name="book_id" placeholder="B001" required>

    <label>Title:</label>
    <input type="text" name="title" required>

    <label>Author:</label>
    <input type="text" name="author">

    <label>Category:</label>
    <input type="text" name="category">

    <label>Year (YYYY):</label>
    <input type="number" name="year" min="1900" max="<?=date('Y')?>">

    <label>Status:</label>
    <select name="status">
      <option value="Available">Available</option>
      <option value="Borrowed">Borrowed</option>
    </select>

    <label>Cover Image (jpg/png, max 2MB):</label>
    <input type="file" name="image" accept=".jpg,.jpeg,.png">

    <button type="submit">Save Book</button>
  </form>

  <button class="back-btn" onclick="location.href='books.php'">Back</button>
</div>
</body>
</html>