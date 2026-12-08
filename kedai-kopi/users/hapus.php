<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['owner'], '../');

$id = (int)($_GET['id'] ?? 0);

if ($id === (int)$_SESSION['user']['id']) {
    $pesan = 'Tidak bisa menghapus akun sendiri';
} else {
    // pengguna yang sudah punya transaksi tidak boleh dihapus (FK)
    $cek = $conn->prepare('SELECT COUNT(*) FROM transaksi WHERE user_id = ?');
    $cek->bind_param('i', $id);
    $cek->execute();
    if ($cek->get_result()->fetch_row()[0] > 0) {
        $pesan = 'Pengguna tidak bisa dihapus karena sudah punya transaksi';
    } else {
        $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $pesan = 'Pengguna berhasil dihapus';
    }
}
header('Location: index.php?pesan=' . urlencode($pesan));
