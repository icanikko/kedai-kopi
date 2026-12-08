<?php
session_start();

// Batasi halaman berdasarkan role. Contoh: wajib_role(['admin'], '../');
function wajib_role(array $roles, string $base = '') {
    if (empty($_SESSION['user'])) {
        header('Location: ' . $base . 'login.php');
        exit;
    }
    if (!in_array($_SESSION['user']['role'], $roles)) {
        http_response_code(403);
        exit('<p>Akses ditolak untuk peran Anda. <a href="' . $base . 'index.php">Kembali</a></p>');
    }
}

// Halaman awal tiap role setelah login
function halaman_awal($role) {
    $map = [
        'owner' => 'transaksi/laporan.php',
        'admin' => 'menu/index.php',
        'kasir' => 'transaksi/index.php',
    ];
    return $map[$role];
}
