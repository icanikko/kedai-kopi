<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['owner'], '../');

$id = (int)($_GET['id'] ?? 0);
$u  = ['nama' => '', 'username' => '', 'role' => 'kasir'];

if ($id) {
    $stmt = $conn->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    if (!$u) { header('Location: index.php'); exit; }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $role     = $_POST['role'];
    $password = $_POST['password'];

    if (!in_array($role, ['owner', 'admin', 'kasir'])) $role = 'kasir';
    if ($id === (int)$_SESSION['user']['id']) $role = $u['role'];   // tidak boleh ubah role sendiri

    try {
        if ($id) {
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('UPDATE users SET nama=?, username=?, role=?, password=? WHERE id=?');
                $stmt->bind_param('ssssi', $nama, $username, $role, $hash, $id);
            } else {
                $stmt = $conn->prepare('UPDATE users SET nama=?, username=?, role=? WHERE id=?');
                $stmt->bind_param('sssi', $nama, $username, $role, $id);
            }
        } else {
            if ($password === '') throw new Exception('Password wajib diisi');
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (nama, username, password, role) VALUES (?,?,?,?)');
            $stmt->bind_param('ssss', $nama, $username, $hash, $role);
        }
        $stmt->execute();
        header('Location: index.php?pesan=' . urlencode('Pengguna berhasil disimpan'));
        exit;
    } catch (mysqli_sql_exception $ex) {
        $error = $ex->getCode() == 1062 ? 'Username sudah dipakai' : $ex->getMessage();
    } catch (Exception $ex) {
        $error = $ex->getMessage();
    }
    $u = ['nama' => $nama, 'username' => $username, 'role' => $role];
}

$base = '../';
$title = $id ? 'Edit Pengguna' : 'Tambah Pengguna';
include '../includes/header.php';
?>
<?php if ($error): ?><p class="alert error"><?= e($error) ?></p><?php endif; ?>

<form method="post">
  <label>Nama</label>
  <input type="text" name="nama" maxlength="100" value="<?= e($u['nama']) ?>" required>

  <label>Username</label>
  <input type="text" name="username" maxlength="50" value="<?= e($u['username']) ?>" required>

  <label>Role</label>
  <select name="role" <?= $id === (int)$_SESSION['user']['id'] ? 'disabled' : '' ?>>
    <?php foreach (['owner', 'admin', 'kasir'] as $r): ?>
      <option <?= $u['role'] === $r ? 'selected' : '' ?>><?= $r ?></option>
    <?php endforeach; ?>
  </select>

  <label>Password <?= $id ? '(kosongkan jika tidak diganti)' : '' ?></label>
  <input type="password" name="password" <?= $id ? '' : 'required' ?>>

  <p><button class="btn" type="submit">Simpan</button> <a href="index.php">Batal</a></p>
</form>
<?php include '../includes/footer.php'; ?>
