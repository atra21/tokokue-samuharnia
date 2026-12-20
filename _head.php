<?php require_once __DIR__.'/../config.php'; need_admin(); ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Panel Penjual – Samuharnia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet"></head>
<body>
<nav class="navbar navbar-expand-md bg-white border-bottom"><div class="container">
  <a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><img src="../assets/img/logo.svg" width="40" alt="Logo"><b class="brand">SAMUHARNIA</b> <span class="badge text-bg-secondary">Penjual</span></a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#n"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="n"><ul class="navbar-nav ms-auto">
    <li class="nav-item"><a class="nav-link" href="index.php">Pesanan</a></li>
    <li class="nav-item"><a class="nav-link" href="products.php">Produk</a></li>
    <li class="nav-item"><a class="nav-link" href="settings.php">Pengaturan</a></li>
    <li class="nav-item"><a class="nav-link" href="../index.php">Lihat Toko</a></li>
    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Keluar</a></li>
  </ul></div></div></nav>
<main class="container py-4">
