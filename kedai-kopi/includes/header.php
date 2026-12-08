<?php
// set $base (path ke root) & $title sebelum include file ini
$base  = $base ?? '';
$title = $title ?? 'Kedai Kopi Senja';
$user  = $_SESSION['user'] ?? null;
$role  = $user['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> - Kedai Kopi Senja</title>
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<nav class="no-print">
  <strong>Kedai Kopi Senja</strong>
  <?php if ($user): ?>
    <?php if (in_array($role, ['owner', 'admin'])): ?><a href="<?= $base ?>menu/index.php">Menu</a><?php endif; ?>
    <?php if ($role === 'kasir'): ?><a href="<?= $base ?>transaksi/index.php">Kasir</a><?php endif; ?>
    <?php if (in_array($role, ['owner', 'kasir'])): ?><a href="<?= $base ?>transaksi/riwayat.php">Riwayat</a><?php endif; ?>
    <?php if ($role === 'owner'): ?>
      <a href="<?= $base ?>transaksi/laporan.php">Laporan</a>
      <a href="<?= $base ?>users/index.php">Pengguna</a>
    <?php endif; ?>
    <span class="kanan"><?= e($user['nama']) ?> (<?= e($role) ?>) · <a href="<?= $base ?>logout.php">Logout</a></span>
  <?php endif; ?>
</nav>
<main>
<h2><?= e($title) ?></h2>
