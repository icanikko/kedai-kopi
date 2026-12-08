CREATE DATABASE IF NOT EXISTS db_kedai_kopi;
USE db_kedai_kopi;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('owner','admin','kasir') NOT NULL
);

CREATE TABLE IF NOT EXISTS menus (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_menu VARCHAR(100) NOT NULL,
  kategori ENUM('Kopi','Non-Kopi','Makanan') NOT NULL,
  harga INT NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  gambar VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_transaksi VARCHAR(20) NOT NULL UNIQUE,
  nama_pelanggan VARCHAR(100) NOT NULL,
  user_id INT NOT NULL,
  total_bayar INT NOT NULL DEFAULT 0,
  tanggal_transaksi DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS detail_transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  transaksi_id INT NOT NULL,
  menu_id INT NOT NULL,
  harga_satuan INT NOT NULL,
  jumlah INT NOT NULL,
  subtotal INT NOT NULL,
  FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_id) REFERENCES menus(id)
);

-- password default: owner123 / admin123 / kasir123 (segera ganti setelah login)
INSERT INTO users (nama, username, password, role) VALUES
('Pak Owner',  'owner', '$2y$10$6yqJtJZj3Gk.Lqk6QZhkye429CRR0ZvG/4ZVWdzzuae1MKU.oWdH.', 'owner'),
('Admin Toko', 'admin', '$2y$10$WjwMfEtfa/jkhpgotUJUeemqulnYe2X463O0Lg7HA3LBKSEti99Lu', 'admin'),
('Kasir Satu', 'kasir', '$2y$10$Xy8xfQdn/nxZ0ri.EbpXPu1lJFBes5.Zcvwux38.XVHj7izd7HVWC', 'kasir');

INSERT INTO menus (nama_menu, kategori, harga, stok) VALUES
('Kopi Susu Senja', 'Kopi', 18000, 50),
('Americano', 'Kopi', 15000, 40),
('Matcha Latte', 'Non-Kopi', 20000, 30),
('Roti Bakar Coklat', 'Makanan', 12000, 25);
