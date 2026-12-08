<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= BASEURL ?>/css/style.css">
</head>
<body>
<header class="nav">
  <a class="brand" href="<?= BASEURL ?>/"><?= APP_NAME ?></a>
  <nav>
    <?php if (!empty($_SESSION['user'])): $u = $_SESSION['user']; ?>
      <a href="<?= BASEURL ?>/<?= e(Auth::homeFor($u['role'])) ?>">Dashboard</a>
      <?php if ($u['role'] === 'pelanggan'): ?><a href="<?= BASEURL ?>/customer/order">Pesan Laundry</a><?php endif; ?>
      <span class="muted">Halo, <?= e($u['nama']) ?></span>
      <a href="<?= BASEURL ?>/auth/logout">Keluar</a>
    <?php else: ?>
      <a href="<?= BASEURL ?>/auth/login">Masuk</a>
      <a class="btn" href="<?= BASEURL ?>/auth/register">Daftar</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert <?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
<?php endif; ?>
