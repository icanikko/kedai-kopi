<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['owner', 'kasir'], '../');

$role = $_SESSION['user']['role'];
$uid  = (int)$_SESSION['user']['id'];

// owner melihat semua, kasir hanya transaksinya sendiri
$sql = 'SELECT t.*, u.nama AS kasir FROM transaksi t JOIN users u ON u.id = t.user_id';
if ($role === 'kasir') $sql .= ' WHERE t.user_id = ?';
$sql .= ' ORDER BY t.id DESC';

$stmt = $conn->prepare($sql);
if ($role === 'kasir') $stmt->bind_param('i', $uid);
$stmt->execute();
$data = $stmt->get_result();

$base = '../';
$title = 'Riwayat Transaksi';
include '../includes/header.php';
?>
<table>
  <tr><th>Kode</th><th>Pelanggan</th><th>Kasir</th><th>Total</th><th>Tanggal</th><th>Aksi</th></tr>
  <?php while ($t = $data->fetch_assoc()): ?>
  <tr>
    <td><?= e($t['kode_transaksi']) ?></td>
    <td><?= e($t['nama_pelanggan']) ?></td>
    <td><?= e($t['kasir']) ?></td>
    <td><?= rupiah($t['total_bayar']) ?></td>
    <td><?= e($t['tanggal_transaksi']) ?></td>
    <td><a href="detail.php?id=<?= $t['id'] ?>">Lihat Detail</a></td>
  </tr>
  <?php endwhile; ?>
</table>
<?php include '../includes/footer.php'; ?>
