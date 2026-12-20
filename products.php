<?php include '_head.php';
$dir = __DIR__.'/../uploads/products';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $a=$_POST['a'] ?? ''; $id=(int)($_POST['id'] ?? 0);
  if($a==='delete'){ $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]); }
  if($a==='save'){
    $n=trim($_POST['name'] ?? ''); $p=(int)($_POST['price'] ?? 0);
    if($n!=='' && $p>0){
      $d=trim($_POST['description'] ?? ''); $em=trim($_POST['emoji'] ?? '') ?: '🍰'; $act=isset($_POST['is_active'])?1:0;
      $img=save_img($_FILES['image'] ?? [], $dir);
      if($id){
        $pdo->prepare('UPDATE products SET name=?,description=?,price=?,emoji=?,is_active=? WHERE id=?')->execute([$n,$d,$p,$em,$act,$id]);
        if($img) $pdo->prepare('UPDATE products SET image=? WHERE id=?')->execute([$img,$id]);
      } else {
        $pdo->prepare('INSERT INTO products (name,description,price,emoji,image,is_active) VALUES (?,?,?,?,?,?)')->execute([$n,$d,$p,$em,$img,$act]);
      }
    }
  }
  header('Location: products.php'); exit;
}
$edit=null; if(isset($_GET['edit'])){ $s=$pdo->prepare('SELECT * FROM products WHERE id=?'); $s->execute([(int)$_GET['edit']]); $edit=$s->fetch(); }
$list=$pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
?>
<div class="row g-4">
<div class="col-md-4"><form method="post" enctype="multipart/form-data" class="card card-body">
  <h5><?= $edit?'Ubah Kue':'Tambah Kue' ?></h5>
  <input type="hidden" name="a" value="save"><input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
  <input class="form-control mb-2" name="name" placeholder="Nama kue" required value="<?= e($edit['name'] ?? '') ?>">
  <input class="form-control mb-2" name="description" placeholder="Deskripsi singkat" value="<?= e($edit['description'] ?? '') ?>">
  <input class="form-control mb-2" type="number" name="price" placeholder="Harga (angka)" required value="<?= e($edit['price'] ?? '') ?>">
  <input class="form-control mb-2" name="emoji" placeholder="Emoji, contoh 🍪" value="<?= e($edit['emoji'] ?? '') ?>">
  <label class="small text-muted">Foto (opsional, JPG/PNG/WEBP maks 3 MB)</label>
  <input class="form-control mb-2" type="file" name="image" accept="image/*">
  <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_active" id="ac" <?= (!$edit || $edit['is_active'])?'checked':'' ?>><label class="form-check-label" for="ac">Tampilkan di menu</label></div>
  <button class="btn btn-primary">Simpan</button>
  <?php if($edit): ?><a class="btn btn-link" href="products.php">Batal</a><?php endif; ?>
</form></div>
<div class="col-md-8"><div class="table-responsive"><table class="table bg-white align-middle">
<tr><th>Kue</th><th>Harga</th><th>Status</th><th></th></tr>
<?php foreach($list as $p): ?>
<tr><td><?= e($p['emoji']) ?> <?= e($p['name']) ?></td><td><?= rp($p['price']) ?></td>
<td><?= $p['is_active']?'<span class="badge text-bg-success">Tampil</span>':'<span class="badge text-bg-secondary">Sembunyi</span>' ?></td>
<td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?= $p['id'] ?>">Ubah</a>
<form method="post" class="d-inline" onsubmit="return confirm('Hapus kue ini?')"><input type="hidden" name="a" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
<?php endforeach; ?></table></div></div></div>
<?php include '_foot.php'; ?>
