<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['admin'], '../');

$id = (int)($_GET['id'] ?? 0);

// menu yang sudah pernah dipakai transaksi tidak boleh dihapus (FK)
$cek = $conn->prepare('SELECT COUNT(*) FROM detail_transaksi WHERE menu_id = ?');
$cek->bind_param('i', $id);
$cek->execute();
$dipakai = $cek->get_result()->fetch_row()[0];

if ($dipakai > 0) {
    $pesan = 'Menu tidak bisa dihapus karena sudah dipakai di transaksi';
} else {
    $g = $conn->prepare('SELECT gambar FROM menus WHERE id = ?');
    $g->bind_param('i', $id);
    $g->execute();
    $row = $g->get_result()->fetch_assoc();

    $stmt = $conn->prepare('DELETE FROM menus WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();

    if ($row && $row['gambar']) {
        $file = __DIR__ . '/../assets/uploads/' . $row['gambar'];
        if (file_exists($file)) unlink($file);
    }
    $pesan = 'Menu berhasil dihapus';
}
header('Location: index.php?pesan=' . urlencode($pesan));
