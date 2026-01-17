<?php
session_start();
include 'config/database.php';

/* =========================
   HITUNG JUMLAH CART
========================= */
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}

/* =========================
   SEARCH
========================= */
$keyword = $_GET['keyword'] ?? '';

/* =========================
   PAGINATION
========================= */
$limit = 6; // jumlah produk per halaman
$page  = $_GET['page'] ?? 1;
$start = ($page - 1) * $limit;

/* =========================
   QUERY DATA
========================= */
$data = mysqli_query($conn,
  "SELECT * FROM products 
   WHERE nama_produk LIKE '%$keyword%' 
   LIMIT $start, $limit"
);

/* =========================
   HITUNG TOTAL HALAMAN
========================= */
$total_data = mysqli_num_rows(
  mysqli_query($conn,
    "SELECT * FROM products 
     WHERE nama_produk LIKE '%$keyword%'"
  )
);
$total_page = ceil($total_data / $limit);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Shopee Clone</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .produk {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }
    .card {
      width: 200px;
      border: 1px solid #ddd;
      padding: 10px;
      border-radius: 6px;
    }
    .pagination a {
      padding: 6px 10px;
      margin: 3px;
      background: #ee4d2d;
      color: white;
      text-decoration: none;
      border-radius: 4px;
    }
  </style>
</head>

<body>

<header style="display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:#ee4d2d; color:white;">
  <h2>Shopee Clone</h2>

  <div style="display:flex; align-items:center; gap:20px;">

    <!-- ICON CART -->
    <a href="cart/cart.php" style="position:relative; color:white; text-decoration:none; font-size:20px;">
      🛒
      <?php if ($cart_count > 0): ?>
        <span class="cart-badge"><?= $cart_count ?></span>
      <?php endif; ?>
    </a>

    <!-- LOGIN / LOGOUT -->
    <?php if (isset($_SESSION['email'])): ?>
      <span><?= $_SESSION['email']; ?></span>
      <a href="auth/logout.php" style="color:white;">Logout</a>
    <?php else: ?>
      <a href="auth/login.php" style="color:white;">Login</a>
      <a href="auth/register.php" style="color:white;">Register</a>
    <?php endif; ?>

  </div>
</header>


<div class="search-box">
  <form method="GET">
    <input type="text" name="keyword" placeholder="Cari produk..." value="<?= $keyword ?>">
    <button type="submit">Cari</button>
  </form>
</div>

<hr>

<!-- =========================
     DAFTAR PRODUK
========================= -->
<div class="produk">
<?php while ($p = mysqli_fetch_assoc($data)) : ?>
  <div class="card">
    <img src="assets/img/<?= $p['gambar']; ?>" width="100%">
    <h4><?= $p['nama_produk']; ?></h4>
    <p>Rp<?= number_format($p['harga']); ?></p>

    <a href="detail.php?id=<?= $p['id']; ?>">Detail</a> |
    <a href="cart/cart.php?id=<?= $p['id']; ?>">+ Keranjang</a>
  </div>
<?php endwhile; ?>
</div>

<!-- =========================
     PAGINATION (LANGKAH 5)
========================= -->
<div class="pagination">
<?php for ($i = 1; $i <= $total_page; $i++) : ?>
  <a href="?page=<?= $i ?>&keyword=<?= $keyword ?>">
    <?= $i ?>
  </a>
<?php endfor; ?>
</div>

</body>
</html>
