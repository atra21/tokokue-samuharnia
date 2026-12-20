<?php
// Konfigurasi koneksi database. Sesuaikan jika perlu.
$DB = ['host'=>'localhost','name'=>'samuharnia','user'=>'root','pass'=>''];

session_start();
try {
  $pdo = new PDO("mysql:host={$DB['host']};dbname={$DB['name']};charset=utf8mb4", $DB['user'], $DB['pass'],
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
} catch (PDOException $ex) {
  die('Database belum siap. Import database/samuharnia.sql lebih dulu, lalu cek config.php.');
}

$STATUS = [
  'menunggu_pembayaran'=>['Menunggu Pembayaran','secondary'],
  'menunggu_verifikasi'=>['Menunggu Verifikasi','warning'],
  'diproses'=>['Diproses','primary'],
  'selesai'=>['Selesai','success'],
  'dibatalkan'=>['Dibatalkan','danger'],
];

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n){ return 'Rp'.number_format((int)$n, 0, ',', '.'); }
function setting($k){ global $pdo; $s=$pdo->prepare('SELECT v FROM settings WHERE k=?'); $s->execute([$k]); return $s->fetchColumn(); }
function is_admin(){ return !empty($_SESSION['admin']); }
function need_admin(){ if(!is_admin()){ header('Location: login.php'); exit; } }
function pic($p, $pre=''){
  if(!empty($p['image'])) return '<img src="'.$pre.'uploads/products/'.e($p['image']).'" class="card-img-top pic-img" alt="'.e($p['name']).'">';
  return '<div class="pic">'.e($p['emoji']).'</div>';
}
function save_img($f, $dir){
  if(!isset($f['error']) || $f['error']!==UPLOAD_ERR_OK || $f['size']>3*1024*1024) return null;
  $m=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$m] ?? null;
  if(!$ext) return null;
  if(!is_dir($dir)) mkdir($dir,0777,true);
  $n=bin2hex(random_bytes(8)).'.'.$ext;
  return move_uploaded_file($f['tmp_name'],$dir.'/'.$n) ? $n : null;
}
function get_order($code){ global $pdo; $s=$pdo->prepare('SELECT * FROM orders WHERE code=?'); $s->execute([$code]); return $s->fetch(); }
