<?php include '_head.php';
$ok='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $up=$pdo->prepare('REPLACE INTO settings (k,v) VALUES (?,?)');
  foreach(['wa','bank','rekening','atas_nama'] as $k) $up->execute([$k, trim($_POST[$k] ?? '')]);
  if(($_POST['new_password'] ?? '')!==''){
    if(strlen($_POST['new_password'])<6) $ok='Password minimal 6 karakter.';
    else { $pdo->prepare('UPDATE admins SET password=? WHERE id=?')->execute([password_hash($_POST['new_password'],PASSWORD_DEFAULT),$_SESSION['admin']]); $ok='Tersimpan. Password diganti.'; }
  }
  if($ok==='') $ok='Pengaturan tersimpan.';
}
?>
<h3 class="mb-3">Pengaturan</h3>
<?php if($ok): ?><div class="alert alert-info"><?= e($ok) ?></div><?php endif; ?>
<form method="post" class="card card-body" style="max-width:520px">
  <label class="form-label">Nomor WhatsApp penerima pesanan</label>
  <input class="form-control mb-1" name="wa" value="<?= e(setting('wa')) ?>"><div class="form-text mb-3">Format 62812xxxx tanpa + atau spasi.</div>
  <label class="form-label">Bank / e-wallet</label><input class="form-control mb-3" name="bank" value="<?= e(setting('bank')) ?>">
  <label class="form-label">Nomor rekening</label><input class="form-control mb-3" name="rekening" value="<?= e(setting('rekening')) ?>">
  <label class="form-label">Atas nama</label><input class="form-control mb-3" name="atas_nama" value="<?= e(setting('atas_nama')) ?>">
  <label class="form-label">Password baru (kosongkan jika tidak diganti)</label><input class="form-control mb-3" type="password" name="new_password">
  <button class="btn btn-primary">Simpan</button>
</form>
<?php include '_foot.php'; ?>
