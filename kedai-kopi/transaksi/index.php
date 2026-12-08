<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['kasir'], '../');

$base = '../';
$title = 'Transaksi Kasir';
include '../includes/header.php';

$menus = $conn->query('SELECT id, nama_menu, harga, stok, gambar FROM menus ORDER BY nama_menu')->fetch_all(MYSQLI_ASSOC);
?>
<?php if (isset($_GET['error'])): ?>
  <p class="alert error"><?= e($_GET['error']) ?></p>
<?php endif; ?>

<form method="post" action="simpan.php">
  <label>Nama Pelanggan</label>
  <input type="text" name="nama_pelanggan" maxlength="100" required>

  <table>
    <thead>
      <tr><th></th><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
    </thead>
    <tbody id="items"></tbody>
    <tfoot>
      <tr><th colspan="4">Total Bayar</th><th id="total">Rp 0</th><th></th></tr>
    </tfoot>
  </table>

  <button type="button" class="btn" id="tambah">+ Tambah Item</button>
  <button type="submit" class="btn simpan">Simpan Transaksi</button>
</form>

<script>const MENUS = <?= json_encode($menus) ?>;</script>
<script src="../assets/js/kasir.js"></script>
<?php include '../includes/footer.php'; ?>
