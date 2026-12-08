# Kedai Kopi Senja - Sistem Kasir

Aplikasi kasir web sederhana (PHP + MySQL) dengan login 3 role.

## Fitur
- Login & hak akses: Owner, Admin, Kasir
- CRUD menu + upload gambar (Admin)
- Transaksi multi-item dengan hitung real-time (Kasir), stok otomatis berkurang
- Riwayat & detail transaksi, cetak struk
- Laporan penjualan per periode, per menu, per kasir (Owner)
- Kelola pengguna (Owner)

## Cara menjalankan
1. Import `database/database.sql` ke MySQL (phpMyAdmin).
2. Sesuaikan koneksi di `config/koneksi.php`.
3. Taruh folder di `htdocs`, buka `http://localhost/kedai-kopi`.

## Akun default
| Role  | Username | Password |
|-------|----------|----------|
| Owner | owner    | owner123 |
| Admin | admin    | admin123 |
| Kasir | kasir    | kasir123 |

Ganti password setelah login pertama.
