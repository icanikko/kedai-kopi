<?php
// Satu file untuk tambah & edit menu (khusus admin)
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['admin'], '../');

$folder = __DIR__ . '/../assets/uploads/';

function simpan_gambar($file, $lama, $folder) {
    if ($file['error'] === UPLOAD_ERR_NO_FILE) return $lama;
    if ($file['error'] !== UPLOAD_ERR_OK) throw new Exception('Upload gambar gagal');
    if ($file['size'] > 2 * 1024 * 1024) throw new Exception('Ukuran gambar maksimal 2MB');

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || !getimagesize($file['tmp_name'])) {
        throw new Exception('File harus gambar JPG/PNG/WEBP');
    }
    $nama = uniqid('menu_') . '.' . $ext;
    move_uploaded_file($file['tmp_name'], $folder . $nama);
    if ($lama && file_exists($folder . $lama)) unlink($folder . $lama);
    return $nama;
}

$id = (int)($_GET['id'] ?? 0);
$m  = ['nama_menu' => '', 'kategori' => 'Kopi', 'harga' => '', 'stok' => '', 'gambar' => null];

if ($id) {
    $stmt = $conn->prepare('SELECT * FROM menus WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $m = $stmt->get_result()->fetch_assoc();
    if (!$m) { header('Location: index.php'); exit; }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama_menu']);
    $kategori = $_POST['kategori'];
    $harga    = (int)$_POST['harga'];
    $stok     = (int)$_POST['stok'];

    try {
        $gambar = simpan_gambar($_FILES['gambar'], $m['gambar'], $folder);

        if ($id) {
            $stmt = $conn->prepare('UPDATE menus SET nama_menu=?, kategori=?, harga=?, stok=?, gambar=? WHERE id=?');
            $stmt->bind_param('ssiisi', $nama, $kategori, $harga, $stok, $gambar, $id);
            $pesan = 'Menu berhasil diubah';
        } else {
            $stmt = $conn->prepare('INSERT INTO menus (nama_menu, kategori, harga, stok, gambar) VALUES (?,?,?,?,?)');
            $stmt->bind_param('ssiis', $nama, $kategori, $harga, $stok, $gambar);
            $pesan = 'Menu berhasil ditambah';
        }
        $stmt->execute();
        header('Location: index.php?pesan=' . urlencode($pesan));
        exit;
    } catch (Exception $ex) {
        $error = $ex->getMessage();
        $m = ['nama_menu' => $nama, 'kategori' => $kategori, 'harga' => $harga, 'stok' => $stok, 'gambar' => $m['gambar']];
    }
}

$base = '../';
$title = $id ? 'Edit Menu' : 'Tambah Menu';
include '../includes/header.php';
?>
<?php if ($error): ?><p class="alert error"><?= e($error) ?></p><?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label>Nama Menu</label>
  <input type="text" name="nama_menu" maxlength="100" value="<?= e($m['nama_menu']) ?>" required>

  <label>Kategori</label>
  <select name="kategori">
    <?php foreach (['Kopi', 'Non-Kopi', 'Makanan'] as $k): ?>
      <option <?= $m['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
    <?php endforeach; ?>
  </select>

  <label>Harga</label>
  <input type="number" name="harga" min="0" value="<?= e($m['harga']) ?>" required>

  <label>Stok</label>
  <input type="number" name="stok" min="0" value="<?= e($m['stok']) ?>" required>

  <label>Gambar (JPG/PNG/WEBP, maks 2MB)</label>
  <?php if ($m['gambar']): ?><img class="thumb" src="../assets/uploads/<?= e($m['gambar']) ?>" alt=""><?php endif; ?>
  <input type="file" name="gambar" accept="image/*">

  <p><button class="btn" type="submit">Simpan</button> <a href="index.php">Batal</a></p>
</form>
<?php include '../includes/footer.php'; ?>
