<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_role(['kasir'], '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$kasir_id = (int)$_SESSION['user']['id'];   // kasir yang bertanggung jawab
$nama     = trim($_POST['nama_pelanggan'] ?? '');
$menu_ids = $_POST['menu_id'] ?? [];
$jumlahs  = $_POST['jumlah'] ?? [];

// gabungkan item yang menunya sama
$items = [];
foreach ($menu_ids as $i => $mid) {
    $mid = (int)$mid;
    $qty = (int)($jumlahs[$i] ?? 0);
    if ($mid > 0 && $qty > 0) {
        $items[$mid] = ($items[$mid] ?? 0) + $qty;
    }
}

if ($nama === '' || !$items) {
    header('Location: index.php?error=' . urlencode('Nama pelanggan & minimal 1 item wajib diisi'));
    exit;
}

try {
    $conn->begin_transaction();

    // kode: TRX-YYYYMMDD-001
    $prefix = 'TRX-' . date('Ymd') . '-';
    $like   = $prefix . '%';
    $q = $conn->prepare('SELECT COUNT(*) FROM transaksi WHERE kode_transaksi LIKE ?');
    $q->bind_param('s', $like);
    $q->execute();
    $kode = $prefix . str_pad($q->get_result()->fetch_row()[0] + 1, 3, '0', STR_PAD_LEFT);

    $tgl = date('Y-m-d H:i:s');
    $stmt = $conn->prepare('INSERT INTO transaksi (kode_transaksi, nama_pelanggan, user_id, total_bayar, tanggal_transaksi) VALUES (?,?,?,0,?)');
    $stmt->bind_param('ssis', $kode, $nama, $kasir_id, $tgl);
    $stmt->execute();
    $trx_id = $conn->insert_id;

    $total = 0;
    $getMenu   = $conn->prepare('SELECT nama_menu, harga, stok FROM menus WHERE id = ? FOR UPDATE');
    $insDetail = $conn->prepare('INSERT INTO detail_transaksi (transaksi_id, menu_id, harga_satuan, jumlah, subtotal) VALUES (?,?,?,?,?)');
    $updStok   = $conn->prepare('UPDATE menus SET stok = stok - ? WHERE id = ?');

    foreach ($items as $mid => $qty) {
        $getMenu->bind_param('i', $mid);
        $getMenu->execute();
        $menu = $getMenu->get_result()->fetch_assoc();

        if (!$menu) throw new Exception('Menu tidak ditemukan');
        if ($menu['stok'] < $qty) throw new Exception('Stok ' . $menu['nama_menu'] . ' tidak cukup (sisa ' . $menu['stok'] . ')');

        // harga diambil dari database, bukan dari form
        $harga    = (int)$menu['harga'];
        $subtotal = $harga * $qty;
        $total   += $subtotal;

        $insDetail->bind_param('iiiii', $trx_id, $mid, $harga, $qty, $subtotal);
        $insDetail->execute();

        $updStok->bind_param('ii', $qty, $mid);
        $updStok->execute();
    }

    $upd = $conn->prepare('UPDATE transaksi SET total_bayar = ? WHERE id = ?');
    $upd->bind_param('ii', $total, $trx_id);
    $upd->execute();

    $conn->commit();
    header('Location: detail.php?id=' . $trx_id);
} catch (Exception $ex) {
    $conn->rollback();
    header('Location: index.php?error=' . urlencode($ex->getMessage()));
}
