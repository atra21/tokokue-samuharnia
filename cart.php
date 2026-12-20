<?php require_once 'config.php';
if(!isset($_SESSION['cart'])) $_SESSION['cart']=[];
$c =& $_SESSION['cart'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $a=$_POST['a'] ?? '';
  if($a==='add'){ $id=(int)$_POST['id']; $c[$id]=($c[$id] ?? 0)+1; header('Location: menu.php?added=1'); exit; }
  if(isset($_POST['del'])) unset($c[(int)$_POST['del']]);
  elseif($a==='set'){ foreach(($_POST['q'] ?? []) as $pid=>$q){ $q=(int)$q; if($q>0) $c[(int)$pid]=$q; else unset($c[(int)$pid]); } }
  header('Location: cart.php'); exit;
}
$items=[]; $total=0;
if($c){ $in=implode(',',array_map('intval',array_keys($c))); $items=$pdo->query("SELECT * FROM products WHERE is_active=1 AND id IN($in)")->fetchAll(); }
$title='Keranjang'; include 'includes/header.php'; ?>
<h2 class="mb-3">Keranjang</h2>
<?php if(!$items): ?>
  <p>Keranjang masih kosong. <a href="menu.php">Pilih kue dulu</a>.</p>
<?php else: ?>
<form method="post"><input type="hidden" name="a" value="set">
<div class="table-responsive"><table class="table align-middle bg-white">
<tr><th>Kue</th><th>Harga</th><th style="width:110px">Jumlah</th><th>Subtotal</th><th></th></tr>
<?php foreach($items as $p): $q=$c[$p['id']]; $total+=$p['price']*$q; ?>
<tr><td><?= e($p['emoji']) ?> <?= e($p['name']) ?></td><td><?= rp($p['price']) ?></td>
<td><input type="number" min="0" class="form-control" name="q[<?= $p['id'] ?>]" value="<?= $q ?>"></td>
<td><?= rp($p['price']*$q) ?></td><td><button class="btn btn-sm btn-outline-danger" name="del" value="<?= $p['id'] ?>">Hapus</button></td></tr>
<?php endforeach; ?>
<tr><th colspan="3">Total</th><th colspan="2" class="price"><?= rp($total) ?></th></tr>
</table></div>
<button class="btn btn-outline-primary">Perbarui Jumlah</button>
<a class="btn btn-primary" href="checkout.php">Lanjut ke Pembayaran</a>
</form>
<?php endif; include 'includes/footer.php'; ?>
