<?php require_once 'config.php';
$o = get_order($_GET['code'] ?? '');
if(!$o){ header('Location: index.php'); exit; }
if(!$o['proof']){ header('Location: payment.php?code='.$o['code']); exit; }
$msg = "Halo Samuharnia, saya sudah membayar pesanan kode {$o['code']} atas nama {$o['customer_name']} (total ".rp($o['total'])."). Bukti pembayaran saya lampirkan di chat ini.";
$wa = 'https://wa.me/'.preg_replace('/\D/','',setting('wa')).'?text='.rawurlencode($msg);
$title='Pembayaran Berhasil'; include 'includes/header.php'; ?>
<div class="hero">
  <div class="big">✅</div>
  <h1 class="fw-bold">Pembayaran Berhasil Dikirim</h1>
  <p>Terima kasih, <?= e($o['customer_name']) ?>! Kode pesanan <b><?= e($o['code']) ?></b>, total <b><?= rp($o['total']) ?></b>.</p>
  <img class="proof mb-3" src="uploads/proofs/<?= e($o['proof']) ?>" alt="Bukti pembayaran">
  <p class="text-muted">Langkah terakhir: buka WhatsApp, lalu lampirkan foto bukti pembayaran di atas ke chat agar pesanan segera diproses.</p>
  <a class="btn btn-success btn-lg" href="<?= e($wa) ?>">Lanjut ke WhatsApp</a>
</div>
<?php include 'includes/footer.php'; ?>
