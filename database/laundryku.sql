-- LaundryKu: skema sesuai Tahap 3.2 (Data dan Database)
CREATE DATABASE IF NOT EXISTS laundryku CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE laundryku;

CREATE TABLE pengguna (
  id_pengguna VARCHAR(10) PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  peran VARCHAR(10) NOT NULL            -- Pemilik atau Karyawan
) ENGINE=InnoDB;

CREATE TABLE pelanggan (
  id_pelanggan VARCHAR(10) PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20),                    -- nomor WhatsApp
  alamat VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE layanan (
  id_layanan VARCHAR(10) PRIMARY KEY,
  kategori VARCHAR(30) NOT NULL,        -- Kiloan, Bed Cover, Sprei, Sepatu
  nama_layanan VARCHAR(50) NOT NULL,
  paket_ukuran VARCHAR(30) NOT NULL,
  harga_min INT NOT NULL,
  harga_max INT NOT NULL,
  lama_pengerjaan INT NOT NULL          -- dalam hari
) ENGINE=InnoDB;

CREATE TABLE `order` (
  no_order VARCHAR(20) PRIMARY KEY,
  id_pelanggan VARCHAR(10) NOT NULL,
  id_pengguna VARCHAR(10) NOT NULL,
  tgl_terima DATE NOT NULL,
  tgl_estimasi DATE NOT NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'Diterima',
  total INT NOT NULL DEFAULT 0,
  token_tracking VARCHAR(32) NOT NULL UNIQUE,
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;

CREATE TABLE detail_order (
  id_detail VARCHAR(10) PRIMARY KEY,
  no_order VARCHAR(20) NOT NULL,
  id_layanan VARCHAR(10) NOT NULL,
  jumlah DECIMAL(8,2) NOT NULL,
  harga_satuan INT NOT NULL,
  subtotal INT NOT NULL,
  keterangan VARCHAR(255),
  FOREIGN KEY (no_order) REFERENCES `order`(no_order),
  FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan)
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
  id_bayar VARCHAR(10) PRIMARY KEY,
  no_order VARCHAR(20) NOT NULL,
  id_pengguna VARCHAR(10) NOT NULL,
  tgl_bayar DATE NOT NULL,
  metode VARCHAR(10) NOT NULL,          -- Cash atau Transfer
  nominal INT NOT NULL,
  bukti_transfer VARCHAR(100),
  FOREIGN KEY (no_order) REFERENCES `order`(no_order),
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;

CREATE TABLE antar_jemput (
  id_aj VARCHAR(10) PRIMARY KEY,
  no_order VARCHAR(20) NOT NULL,
  id_pengguna VARCHAR(10) NOT NULL,             -- karyawan yang bertugas
  alamat VARCHAR(255) NOT NULL,
  jadwal_jemput DATETIME NULL,          -- minimal salah satu jadwal terisi
  jadwal_antar DATETIME NULL,
  FOREIGN KEY (no_order) REFERENCES `order`(no_order),
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;

-- Data awal. Password: pemilik123 dan karyawan123 (ganti setelah login pertama)
INSERT INTO pengguna (id_pengguna, nama, username, password, peran) VALUES
('US001', 'Pemilik', 'pemilik', '$2y$10$Qek3mQsTmof8JhMYnon/0O0XwAi1EhGGSO7JobbA.MRL76KIhXECG', 'Pemilik'),
('US002', 'Karyawan 1', 'karyawan1', '$2y$10$LO3LrZ1KmpvaCUlpJD4hkeLkDEo5VOHXu8GNHElELXsjFMF5eKHcm', 'Karyawan');

-- Tarif dari laporan wawancara. Lama Express belum diketahui, diisi 1 hari (ubah lewat menu Layanan).
INSERT INTO layanan (id_layanan, kategori, nama_layanan, paket_ukuran, harga_min, harga_max, lama_pengerjaan) VALUES
('KL001','Kiloan','Cuci Setrika','3 hari',7000,7000,3),
('KL002','Kiloan','Cuci Setrika','2 hari',8000,8000,2),
('KL003','Kiloan','Cuci Setrika','1 hari',9000,9000,1),
('KL004','Kiloan','Cuci Setrika','Express',15000,15000,1),
('KL005','Kiloan','Cuci Lipat','3 hari',6000,6000,3),
('KL006','Kiloan','Cuci Lipat','1 hari',7000,7000,1),
('KL007','Kiloan','Cuci Lipat','Express',10000,10000,1),
('KL008','Kiloan','Setrika Saja','3 hari',5000,5000,3),
('KL009','Kiloan','Setrika Saja','1 hari',6000,6000,1),
('KL010','Kiloan','Setrika Saja','Express',7000,7000,1),
('KL011','Bed Cover','Bed Cover','Jumbo',40000,40000,5),
('KL012','Bed Cover','Bed Cover','Sedang',35000,35000,5),
('KL013','Bed Cover','Bed Cover','Kecil',30000,30000,5),
('KL014','Sprei','Sprei','Rumbai',20000,20000,5),
('KL015','Sprei','Sprei','Ukuran 180',15000,15000,5),
('KL016','Sprei','Sprei','Single',12000,12000,5),
('KL017','Sepatu','Cuci Sepatu','Per pasang',35000,40000,5);
