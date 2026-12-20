<?php require_once 'config.php';
$o = get_order($_GET['code'] ?? '');
if(!$o){ header('Location: index.php'); exit; }
if($o['proof']){ header('Location: success.php?code='.$o['code']); exit; }
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $f = save_img($_FILES['proof'] ?? [], __DIR__.'/uploads/proofs');
  if(!$f) $err='Bukti pembayaran wajib diunggah (JPG, PNG, atau WEBP, maksimal 3 MB).';
  else {
    $m = in_array($_POST['method'] ?? '', ['Transfer Bank','E-Wallet']) ? $_POST['method'] : 'Transfer Bank';
    $pdo->prepare("UPDATE orders SET proof=?, payment_method=?, status='menunggu_verifikasi' WHERE id=?")->execute([$f,$m,$o['id']]);
    header('Location: success.php?code='.$o['code']); exit;
  }
}
$title='Pembayaran'; include 'includes/header.php'; ?>
<h2 class="mb-3">Pembayaran</h2>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<div class="row g-4">
<div class="col-md-6"><div class="card card-body">
  <p class="mb-1 text-muted">Kode pesanan</p><h4><?= e($o['code']) ?></h4>
  <p class="mb-1 text-muted">Total bayar</p><h3 class="price"><?= rp($o['total']) ?></h3><hr>
  <p class="mb-1">Transfer ke:</p>
  <h5><?= e(setting('bank')) ?> <?= e(setting('rekening')) ?></h5>
  <p>a.n. <?= e(setting('atas_nama')) ?></p>
</div></div>
<div class="col-md-6"><form method="post" enctype="multipart/form-data" class="card card-body">
  <label class="form-label">Metode pembayaran</label>
  <select name="method" class="form-select mb-3"><option>Transfer Bank</option><option>E-Wallet</option></select>
  <label class="form-label">Upload bukti pembayaran</label>
  <input type="file" name="proof" accept="image/*" class="form-control mb-3" required>
  <button class="btn btn-primary">Saya Sudah Bayar</button>
</form></div></div>
<?php include 'includes/footer.php'; ?>
