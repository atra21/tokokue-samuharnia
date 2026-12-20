<?php require_once 'config.php'; $title='Menu Kue';
$list = $pdo->query('SELECT * FROM products WHERE is_active=1 ORDER BY id')->fetchAll();
include 'includes/header.php'; ?>
<h2 class="mb-3">Menu Kue</h2>
<?php if(isset($_GET['added'])): ?><div class="alert alert-success">Kue ditambahkan ke keranjang. <a href="cart.php">Lihat keranjang</a></div><?php endif; ?>
<div class="row g-3">
<?php foreach($list as $p): ?>
  <div class="col-6 col-md-4 col-lg-3"><div class="card h-100"><?= pic($p) ?><div class="card-body d-flex flex-column">
    <h6><?= e($p['name']) ?></h6><p class="text-muted small flex-grow-1"><?= e($p['description']) ?></p>
    <div class="d-flex justify-content-between align-items-center"><span class="price"><?= rp($p['price']) ?></span>
    <form method="post" action="cart.php"><input type="hidden" name="a" value="add"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-primary btn-sm">+ Keranjang</button></form></div>
  </div></div></div>
<?php endforeach; if(!$list) echo '<p>Belum ada kue.</p>'; ?>
</div>
<?php include 'includes/footer.php'; ?>
