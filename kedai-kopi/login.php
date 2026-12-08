<?php
require 'config/koneksi.php';
require 'config/auth.php';

if (!empty($_SESSION['user'])) {
    header('Location: ' . halaman_awal($_SESSION['user']['role']));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('SELECT id, nama, password, role FROM users WHERE username = ?');
    $stmt->bind_param('s', $_POST['username']);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();

    if ($u && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama'], 'role' => $u['role']];
        header('Location: ' . halaman_awal($u['role']));
        exit;
    }
    $error = 'Username atau password salah';
}

$base = '';
$title = 'Login';
include 'includes/header.php';
?>
<?php if ($error): ?><p class="alert error"><?= e($error) ?></p><?php endif; ?>

<form method="post" style="max-width:320px">
  <label>Username</label>
  <input type="text" name="username" required autofocus>
  <label>Password</label>
  <input type="password" name="password" required>
  <p><button class="btn" type="submit">Masuk</button></p>
</form>
<?php include 'includes/footer.php'; ?>
