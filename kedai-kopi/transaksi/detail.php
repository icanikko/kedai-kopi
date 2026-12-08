<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['owner', 'kasir'], '../');

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare('SELECT t.*, u.nama AS kasir FROM transaksi t JOIN users u ON u.id = t.user_id WHERE t.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$t = $stmt->get_result()->fetch_assoc();
if (!$t) { header('Location: riwayat.php'); exit; }

// kasir hanya boleh melihat transaksinya sendiri
if ($_SESSION['user']['role'] === 'kasir' && $t['user_id'] != $_SESSION['user']['id']) {
    http_response_code(403);
    exit('<p>Akses ditolak. <a href="riwayat.php">Kembali</a></p>');
}

$stmt = $conn->prepare('SELECT d.*, m.nama_menu FROM detail_transaksi d JOIN menus m ON m.id = d.menu_id WHERE d.transaksi_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$detail = $stmt->get_result();

$base = '../';
$title = 'Detail ' . $t['kode_transaksi'];
include '../includes/header.php';
?>
<p>Pelanggan: <strong><?= e($t['nama_pelanggan']) ?></strong><br>
Kasir: <?= e($t['kasir']) ?><br>
Tanggal: <?= e($t['tanggal_transaksi']) ?></p>

<table>
  <tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
  <?php while ($d = $detail->fetch_assoc()): ?>
  <tr>
    <td><?= e($d['nama_menu']) ?></td>
    <td><?= rupiah($d['harga_satuan']) ?></td>
    <td><?= $d['jumlah'] ?></td>
    <td><?= rupiah($d['subtotal']) ?></td>
  </tr>
  <?php endwhile; ?>
  <tr><th colspan="3">Total Bayar</th><th><?= rupiah($t['total_bayar']) ?></th></tr>
</table>

<p class="no-print">
  <button class="btn" onclick="window.print()">Cetak Struk</button>
  <a href="riwayat.php">Kembali</a>
</p>
<?php include '../includes/footer.php'; ?>
