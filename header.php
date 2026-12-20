<?php require_once __DIR__.'/../config.php'; $cnt = array_sum($_SESSION['cart'] ?? []); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Samuharnia') ?> – Toko Kue Samuharnia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link rel="icon" href="assets/img/logo.svg">
</head>
<body>
<nav class="navbar navbar-expand-md bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><img src="assets/img/logo.svg" width="44" alt="Logo Samuharnia"><b class="brand">SAMUHARNIA</b></a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#n"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="n">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="menu.php">Menu Kue</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Keranjang <span class="badge text-bg-danger"><?= $cnt ?></span></a></li>
        <li class="nav-item"><a class="nav-link" href="admin/login.php">Penjual</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
