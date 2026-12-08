<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['owner'], '../');   // omzet hanya untuk owner

// default: bulan ini
$dari   = $_GET['dari']   ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

$stmt = $conn->prepare('SELECT COUNT(*), COALESCE(SUM(total_bayar),0) FROM transaksi WHERE DATE(tanggal_transaksi) BETWEEN ? AND ?');
$stmt->bind_param('ss', $dari, $sampai);
$stmt->execute();
[$jumlah_trx, $pendapatan] = $stmt->get_result()->fetch_row();

$stmt = $conn->prepare('SELECT m.nama_menu, SUM(d.jumlah) AS qty, SUM(d.subtotal) AS omzet
    FROM detail_transaksi d
    JOIN transaksi t ON t.id = d.transaksi_id
    JOIN menus m ON m.id = d.menu_id
    WHERE DATE(t.tanggal_transaksi) BETWEEN ? AND ?
    GROUP BY m.id, m.nama_menu ORDER BY qty DESC');
$stmt->bind_param('ss', $dari, $sampai);
$stmt->execute();
$per_menu = $stmt->get_result();

$stmt = $conn->prepare('SELECT u.nama, COUNT(*) AS jml, SUM(t.total_bayar) AS omzet
    FROM transaksi t JOIN users u ON u.id = t.user_id
    WHERE DATE(t.tanggal_transaksi) BETWEEN ? AND ?
    GROUP BY u.id, u.nama ORDER BY omzet DESC');
$stmt->bind_param('ss', $dari, $sampai);
$stmt->execute();
$per_kasir = $stmt->get_result();

$base = '../';
$title = 'Laporan Penjualan';
include '../includes/header.php';
?>
<form method="get" class="inline no-print">
  Dari <input type="date" name="dari" value="<?= e($dari) ?>">
  Sampai <input type="date" name="sampai" value="<?= e($sampai) ?>">
  <button class="btn" type="submit">Tampilkan</button>
  <button class="btn" type="button" onclick="window.print()">Cetak</button>
</form>

<p>Periode: <?= e($dari) ?> s/d <?= e($sampai) ?></p>
<p>Jumlah transaksi: <strong><?= $jumlah_trx ?></strong><br>
Total pendapatan: <strong><?= rupiah($pendapatan) ?></strong></p>

<table>
  <tr><th>Menu Terjual</th><th>Jumlah</th><th>Pendapatan</th></tr>
  <?php while ($r = $per_menu->fetch_assoc()): ?>
  <tr><td><?= e($r['nama_menu']) ?></td><td><?= $r['qty'] ?></td><td><?= rupiah($r['omzet']) ?></td></tr>
  <?php endwhile; ?>
</table>

<table>
  <tr><th>Kasir</th><th>Jumlah Transaksi</th><th>Pendapatan</th></tr>
  <?php while ($r = $per_kasir->fetch_assoc()): ?>
  <tr><td><?= e($r['nama']) ?></td><td><?= $r['jml'] ?></td><td><?= rupiah($r['omzet']) ?></td></tr>
  <?php endwhile; ?>
</table>
<?php include '../includes/footer.php'; ?>
