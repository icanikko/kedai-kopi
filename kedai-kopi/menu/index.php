<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['owner', 'admin'], '../');   // owner hanya melihat, admin bisa kelola

$isAdmin = $_SESSION['user']['role'] === 'admin';
$base = '../';
$title = 'Daftar Menu';
include '../includes/header.php';

$data = $conn->query('SELECT * FROM menus ORDER BY kategori, nama_menu');
?>
<?php if (isset($_GET['pesan'])): ?>
  <p class="alert"><?= e($_GET['pesan']) ?></p>
<?php endif; ?>

<?php if ($isAdmin): ?><a class="btn" href="form.php">+ Tambah Menu</a><?php endif; ?>

<table>
  <tr><th>Gambar</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th>Stok</th><?php if ($isAdmin): ?><th>Aksi</th><?php endif; ?></tr>
  <?php while ($m = $data->fetch_assoc()): ?>
  <tr>
    <td><?php if ($m['gambar']): ?><img class="thumb" src="../assets/uploads/<?= e($m['gambar']) ?>" alt=""><?php else: ?>-<?php endif; ?></td>
    <td><?= e($m['nama_menu']) ?></td>
    <td><?= e($m['kategori']) ?></td>
    <td><?= rupiah($m['harga']) ?></td>
    <td><?= $m['stok'] ?></td>
    <?php if ($isAdmin): ?>
    <td>
      <a href="form.php?id=<?= $m['id'] ?>">Edit</a> |
      <a href="hapus.php?id=<?= $m['id'] ?>" onclick="return confirm('Hapus menu ini?')">Hapus</a>
    </td>
    <?php endif; ?>
  </tr>
  <?php endwhile; ?>
</table>
<?php include '../includes/footer.php'; ?>
