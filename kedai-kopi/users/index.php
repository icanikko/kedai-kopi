<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['owner'], '../');

$base = '../';
$title = 'Pengguna';
include '../includes/header.php';

$data = $conn->query('SELECT * FROM users ORDER BY role, nama');
?>
<?php if (isset($_GET['pesan'])): ?><p class="alert"><?= e($_GET['pesan']) ?></p><?php endif; ?>

<a class="btn" href="form.php">+ Tambah Pengguna</a>

<table>
  <tr><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
  <?php while ($u = $data->fetch_assoc()): ?>
  <tr>
    <td><?= e($u['nama']) ?></td>
    <td><?= e($u['username']) ?></td>
    <td><?= e($u['role']) ?></td>
    <td>
      <a href="form.php?id=<?= $u['id'] ?>">Edit</a>
      <?php if ($u['id'] != $_SESSION['user']['id']): ?>
        | <a href="hapus.php?id=<?= $u['id'] ?>" onclick="return confirm('Hapus pengguna ini?')">Hapus</a>
      <?php endif; ?>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
<?php include '../includes/footer.php'; ?>
