<?php require_once __DIR__.'/../config.php';
// Buat akun admin awal jika belum ada (admin / admin123). Segera ganti di halaman Pengaturan.
if(!$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn()){
  $pdo->prepare('INSERT INTO admins (username,password) VALUES (?,?)')->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT)]);
}
if(is_admin()){ header('Location: index.php'); exit; }
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $s=$pdo->prepare('SELECT * FROM admins WHERE username=?'); $s->execute([trim($_POST['username'] ?? '')]); $u=$s->fetch();
  if($u && password_verify($_POST['password'] ?? '', $u['password'])){ session_regenerate_id(true); $_SESSION['admin']=$u['id']; header('Location: index.php'); exit; }
  $err='Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk Penjual – Samuharnia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet"></head>
<body class="d-flex align-items-center" style="min-height:100vh"><div class="container" style="max-width:400px">
<div class="text-center mb-3"><img src="../assets/img/logo.svg" width="80" alt="Logo"><h3 class="brand mt-2">SAMUHARNIA</h3><p class="text-muted">Masuk Penjual</p></div>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="card card-body">
  <label class="form-label">Username</label><input class="form-control mb-3" name="username" required>
  <label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required>
  <button class="btn btn-primary">Masuk</button>
</form>
<p class="text-center mt-3"><a href="../index.php">← Kembali ke toko</a></p>
</div></body></html>
