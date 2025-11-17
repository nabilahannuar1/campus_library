<?php
include('connect.php');
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'staff') { header("Location: login.html"); exit(); }
if (!isset($_GET['id'])) { header("Location: books.php"); exit(); }

$id = mysqli_real_escape_string($conn, $_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM book WHERE book_id='$id'");
if (!$res || mysqli_num_rows($res) == 0) { echo "Book not found"; exit(); }
$b = mysqli_fetch_assoc($res);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit Book</title>
<style>
 /* same form styles as add_book.php */
 body{background:#fdf7f2;font-family:Poppins,Arial;margin:0}
 .form-wrapper{width:520px;margin:40px auto;background:#fff;padding:26px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,.06)}
 h1{color:#7b2e2f;text-align:center}
 label{display:block;margin-top:12px;color:#7b2e2f;font-weight:600}
 input[type=text], input[type=number], input[type=file], select {width:100%;padding:10px;border-radius:8px;border:1px solid #ccc;margin-top:6px}
 button{width:100%;padding:12px;margin-top:18px;border:none;border-radius:8px;background:#8B2E2E;color:#fff;font-size:16px;cursor:pointer}
 button:hover{background:#f39a2f}
 .back-btn{background:#ccc;color:#000;margin-top:8px}
 .img-preview{width:160px;height:200px;object-fit:cover;border-radius:6px;border:1px solid #ddd}
</style>
</head><body>
	<?php include('navbar.php'); ?>
<div class="form-wrapper">
  <h1>Edit Book</h1>
  <form action="edit_book_process.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="orig_book_id" value="<?=htmlspecialchars($b['book_id'])?>">

    <label>Book ID:</label>
    <input type="text" name="book_id" value="<?=htmlspecialchars($b['book_id'])?>" required>

    <label>Title:</label>
    <input type="text" name="title" value="<?=htmlspecialchars($b['title'])?>" required>

    <label>Author:</label>
    <input type="text" name="author" value="<?=htmlspecialchars($b['author'])?>">

    <label>Category:</label>
    <input type="text" name="category" value="<?=htmlspecialchars($b['category'])?>">

    <label>Year:</label>
    <input type="number" name="year" value="<?=htmlspecialchars($b['year'])?>">

    <label>Status:</label>
    <select name="status">
      <option value="Available" <?=($b['status']=='Available')?'selected':''?>>Available</option>
      <option value="Borrowed" <?=($b['status']=='Borrowed')?'selected':''?>>Borrowed</option>
    </select>

    <label>Current cover:</label>

<?php if(!empty($b['image']) && file_exists(__DIR__.'/images/books/'.$b['image'])): ?>
    <img src="images/books/<?=htmlspecialchars($b['image'])?>" 
         class="img-preview" id="currentImage" alt="cover">
<?php else: ?>
    <div class="img-preview" id="currentImageBox"
         style="display:flex;align-items:center;justify-content:center;color:#999">
         No image
    </div>
<?php endif; ?>

<!-- New Preview Before Upload -->
<img id="previewImage" class="img-preview" style="display:none; margin-top:10px;">

<label>Replace cover (jpg/png, max 2MB):</label>
<input type="file" name="image" accept="image/*" onchange="previewImage(event)">

    <button type="submit">Save Changes</button>
  </form>

  <button class="back-btn" onclick="location.href='books.php'">Back</button>
</div>
	<script>
function previewImage(event) {
    let preview = document.getElementById("previewImage");
    let currentImage = document.getElementById("currentImage");
    let currentBox = document.getElementById("currentImageBox");

    // Set preview image
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = "block";

    // Hide current image or placeholder
    if (currentImage) currentImage.style.display = "none";
    if (currentBox) currentBox.style.display = "none";
}
</script>
</body></html>