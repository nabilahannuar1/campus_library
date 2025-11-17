<?php
include('connect.php');
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

// Fetch books from DB
$sql = "SELECT * FROM book ORDER BY title ASC";
$res = mysqli_query($conn, $sql);
$books = [];
if ($res) {
    while ($r = mysqli_fetch_assoc($res)) $books[] = $r;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Books | Campus Library</title>
  <style>
    
    :root{--orange:#f39a2f;--maroon:#7b2e2f;--text-dark:#333;--light-bg:#fdf7f2;--radius:8px}
    *{box-sizing:border-box} body{margin:0;font-family:Poppins,Arial;background:var(--light-bg);color:var(--text-dark)}
    header{background:var(--maroon);color:#fff;padding:14px 20px;text-align:center}
    nav{background:var(--orange);display:flex;justify-content:center;gap:14px;padding:10px 8px;flex-wrap:wrap}
    nav a{color:#fff;text-decoration:none;font-weight:600;padding:8px 14px;border-radius:6px}
    .container{width:94%;max-width:1100px;margin:26px auto;background:#fff;padding:18px;border-radius:var(--radius);box-shadow:0 4px 14px rgba(0,0,0,.06)}
    .top-row{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
    .add-book button{background:var(--orange);color:#fff;border:none;padding:10px 14px;border-radius:8px;font-weight:700;cursor:pointer}
    .controls{margin-top:14px;display:flex;gap:10px;align-items:center;flex-wrap:wrap}
    .controls input[type="search"], .controls select{padding:8px 10px;border-radius:6px;border:1px solid #ccc;font-size:14px}
    .book-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:18px;margin-top:20px}
    .book-card{background:#fff;border:1px solid #e6e6e6;border-radius:10px;padding:10px;display:flex;flex-direction:column;min-height:360px}
    .book-card img{width:100%;height:200px;object-fit:cover;border-radius:8px}
    .no-image{width:100%;height:200px;display:flex;align-items:center;justify-content:center;background:#f5f5f5;color:#999;border-radius:8px}
    .book-info{padding:12px 6px 0 6px;flex:1;display:flex;flex-direction:column;justify-content:space-between}
    .book-info h3{margin:0 0 6px 0;color:var(--maroon);font-size:16px}
    .book-info p{margin:2px 0;font-size:14px}
    .status{margin-top:8px;font-weight:700}
    .available{color:green}.unavailable{color:red}
    .card-actions{margin-top:12px;display:flex;gap:8px;justify-content:flex-end}
    .card-actions a{padding:8px 10px;border-radius:6px;text-decoration:none;font-weight:600;color:#fff;}
    .edit-btn{background:var(--maroon)} .del-btn{background:#999}
    .edit-btn:hover{background:var(--orange)} .del-btn:hover{background:#b44}
	  
	 /* Clean Navbar */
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
  </style>
</head>
<body>
	<?php include('navbar.php'); ?>
  <header><h2>Campus Library System</h2></header>
  <?php
// make sure session was started earlier in this file
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>


  <main class="container">
    <div class="top-row">
      <h1>Books Collection</h1>
     <?php if ($role == 'staff') { ?>
<div class="add-book">
  <a href="add_book.php"><button>+ Add New Book</button></a>
</div>
<?php } ?>
    </div>

    <div class="controls">
      <input type="search" id="search" placeholder="Search by title or author..." oninput="filterBooks()" />
      <select id="filterCat" onchange="filterBooks()">
        <option value="">All categories</option>
        <?php
        // build unique categories list
        $cats = [];
        foreach($books as $b) if(!empty($b['category'])) $cats[$b['category']] = true;
        foreach(array_keys($cats) as $c) echo "<option>" . htmlspecialchars($c) . "</option>";
        ?>
      </select>
    </div>

    <section class="book-list" id="bookList">
      <?php foreach($books as $b): 
          $imgPath = !empty($b['image']) && file_exists(__DIR__.'/uploads/books/'.$b['image']) ? 'uploads/books/'.htmlspecialchars($b['image']) : 'images/default_book.png';
          $statusClass = (strtolower($b['status']) === 'available') ? 'available' : 'unavailable';
      ?>
      <article class="book-card" data-title="<?=htmlspecialchars(strtolower($b['title']))?>" data-author="<?=htmlspecialchars(strtolower($b['author']))?>" data-category="<?=htmlspecialchars(strtolower($b['category']))?>">
        <?php if(file_exists(__DIR__.'/uploads/books/'.$b['image'])): ?>
          <img src="<?= $imgPath ?>" alt="<?= htmlspecialchars($b['title']) ?>">
        <?php else: ?>
          <img src="<?= $imgPath ?>" alt="<?= htmlspecialchars($b['title']) ?>" onerror="this.style.display='none';">
        <?php endif; ?>

        <div class="book-info">
          <div>
            <h3><?= htmlspecialchars($b['title']) ?></h3>
            <p><strong>Author:</strong> <?= htmlspecialchars($b['author']) ?></p>
            <p><strong>Category:</strong> <?= htmlspecialchars($b['category']) ?></p>
          </div>

          <div>
            <p class="status <?= $statusClass ?>"><?= htmlspecialchars($b['status']) ?></p>
            <?php if ($role == 'staff') { ?>
<div class="card-actions">
  <a class="edit-btn" href="edit_book.php?id=<?= urlencode($b['book_id']) ?>">Edit</a>
  <a class="del-btn" href="delete_book.php?id=<?= urlencode($b['book_id']) ?>" onclick="return confirm('Delete this book?')">Delete</a>
</div>
<?php } ?>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </section>
  </main>

  <script>
    function filterBooks(){
      const q = document.getElementById('search').value.toLowerCase();
      const cat = document.getElementById('filterCat').value.toLowerCase();
      const cards = document.querySelectorAll('.book-card');
      cards.forEach(card=>{
        const title = card.dataset.title || '';
        const author = card.dataset.author || '';
        const category = card.dataset.category || '';
        const matches = (title.includes(q) || author.includes(q)) && ( !cat || category.includes(cat) );
        card.style.display = matches ? '' : 'none';
      });
    }
  </script>
</body>
</html>