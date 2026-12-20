<?php require_once 'config.php';
$c = $_SESSION['cart'] ?? [];
if(!$c){ header('Location: cart.php'); exit; }
$in=implode(',',array_map('intval',array_keys($c)));
$items=$pdo->query("SELECT * FROM products WHERE is_active=1 AND id IN($in)")->fetchAll();
if(!$items){ header('Location: cart.php'); exit; }
$total=0; foreach($items as $p) $total+=$p['price']*$c[$p['id']];
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=trim($_POST['name'] ?? ''); $ph=trim($_POST['phone'] ?? ''); $ad=trim($_POST['address'] ?? '');
  if($n==='' || $ph==='' || $ad==='') $err='Semua kolom wajib diisi.';
  else {
    $code='SMH'.date('ymd').random_int(100,999);
    $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO orders (code,customer_name,phone,address,total) VALUES (?,?,?,?,?)')->execute([$code,$n,$ph,$ad,$total]);
    $oid=$pdo->lastInsertId();
    $ins=$pdo->prepare('INSERT INTO order_items (order_id,product_id,name,price,qty) VALUES (?,?,?,?,?)');
    foreach($items as $p) $ins->execute([$oid,$p['id'],$p['name'],$p['price'],$c[$p['id']]]);
    $pdo->commit();
    unset($_SESSION['cart']);
    header('Location: payment.php?code='.$code); exit;
  }
}
$title='Data Pemesan'; include 'includes/header.php'; ?>
<h2 class="mb-3">Data Pemesan</h2>
<div class="row g-4"><div class="col-md-7">
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="card card-body">
  <label class="form-label">Nama</label><input class="form-control mb-3" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
  <label class="form-label">No. WhatsApp</label><input class="form-control mb-3" name="phone" required value="<?= e($_POST['phone'] ?? '') ?>">
  <label class="form-label">Alamat / catatan</label><textarea class="form-control mb-3" name="address" rows="3" required><?= e($_POST['address'] ?? '') ?></textarea>
  <button class="btn btn-primary">Buat Pesanan dan Bayar</button>
</form></div>
<div class="col-md-5"><div class="card card-body"><h5>Ringkasan</h5>
<?php foreach($items as $p): ?><div class="d-flex justify-content-between small"><span><?= e($p['name']) ?> x<?= $c[$p['id']] ?></span><span><?= rp($p['price']*$c[$p['id']]) ?></span></div><?php endforeach; ?>
<hr><div class="d-flex justify-content-between fw-bold"><span>Total</span><span class="price"><?= rp($total) ?></span></div></div></div></div>
<?php include 'includes/footer.php'; ?>
