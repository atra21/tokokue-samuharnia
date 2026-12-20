<?php include '_head.php';
$s=$pdo->prepare('SELECT * FROM orders WHERE id=?'); $s->execute([(int)($_GET['id'] ?? 0)]); $o=$s->fetch();
if(!$o){ header('Location: index.php'); exit; }
if($_SERVER['REQUEST_METHOD']==='POST' && isset($STATUS[$_POST['status'] ?? ''])){
  $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$_POST['status'],$o['id']]);
  header('Location: order.php?id='.$o['id'].'&ok=1'); exit;
}
$it=$pdo->prepare('SELECT * FROM order_items WHERE order_id=?'); $it->execute([$o['id']]); $items=$it->fetchAll();
?>
<a href="index.php">← Kembali</a>
<h3 class="mt-2">Pesanan <?= e($o['code']) ?></h3>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success">Status diperbarui.</div><?php endif; ?>
<div class="row g-4">
<div class="col-md-6"><div class="card card-body">
  <p><b>Pembeli:</b> <?= e($o['customer_name']) ?><br><b>WhatsApp:</b> <a href="https://wa.me/<?= e(preg_replace('/\D/','',$o['phone'])) ?>"><?= e($o['phone']) ?></a><br><b>Alamat:</b> <?= nl2br(e($o['address'])) ?><br><b>Metode:</b> <?= e($o['payment_method'] ?: '-') ?></p>
  <table class="table table-sm"><?php foreach($items as $i): ?><tr><td><?= e($i['name']) ?> x<?= $i['qty'] ?></td><td class="text-end"><?= rp($i['price']*$i['qty']) ?></td></tr><?php endforeach; ?>
  <tr><th>Total</th><th class="text-end price"><?= rp($o['total']) ?></th></tr></table>
  <form method="post" class="d-flex gap-2"><select name="status" class="form-select">
    <?php foreach($STATUS as $k=>$v): ?><option value="<?= $k ?>" <?= $o['status']===$k?'selected':'' ?>><?= $v[0] ?></option><?php endforeach; ?>
  </select><button class="btn btn-primary">Simpan</button></form>
</div></div>
<div class="col-md-6"><div class="card card-body"><h5>Bukti Pembayaran</h5>
  <?php if($o['proof']): ?><a href="../uploads/proofs/<?= e($o['proof']) ?>" target="_blank"><img class="proof w-100" src="../uploads/proofs/<?= e($o['proof']) ?>" alt="Bukti"></a>
  <?php else: ?><p class="text-muted">Pembeli belum mengunggah bukti.</p><?php endif; ?>
</div></div></div>
<?php include '_foot.php'; ?>
