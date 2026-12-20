<?php require_once 'config.php'; $title='Beranda';
$fav = $pdo->query('SELECT * FROM products WHERE is_active=1 ORDER BY id LIMIT 3')->fetchAll();
include 'includes/header.php'; ?>
<div class="hero">
  <div class="big">🎂</div>
  <h1 class="display-5 fw-bold">Kue Segar, Manis, dan Penuh Cinta</h1>
  <p class="text-muted mx-auto" style="max-width:540px">Samuharnia membuat kue pesanan dan kue harian dengan bahan pilihan. Pilih kue favoritmu, bayar, lalu konfirmasi lewat WhatsApp.</p>
  <a class="btn btn-primary btn-lg" href="menu.php">Lihat Menu</a>
</div>
<h4 class="mb-3">Favorit Pelanggan</h4>
<div class="row g-3">
<?php foreach($fav as $p): ?>
  <div class="col-12 col-md-4"><div class="card h-100"><?= pic($p) ?><div class="card-body">
    <h5><?= e($p['name']) ?></h5><p class="text-muted small"><?= e($p['description']) ?></p>
    <span class="price"><?= rp($p['price']) ?></span></div></div></div>
<?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
