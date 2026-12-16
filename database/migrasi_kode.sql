-- Mengubah database lama ke kode US, PLG, KL, ODR, DODR, BYR, AJ. Jalankan SEKALI saja, setelah backup.
-- Pasang baru tidak memerlukan file ini.
-- Penjaga: berhenti di sini kalau database sudah memakai kode. Pesannya muncul sebagai nama kolom di error.
SET @cek = IF((SELECT DATA_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pengguna' AND COLUMN_NAME = 'id_pengguna') = 'varchar',
  'SELECT `migrasi sudah pernah dijalankan, tidak ada yang diubah`', 'DO 0');
PREPARE penjaga FROM @cek;
EXECUTE penjaga;
DEALLOCATE PREPARE penjaga;
ALTER TABLE `order` DROP FOREIGN KEY order_ibfk_1;
ALTER TABLE `order` DROP FOREIGN KEY order_ibfk_2;
ALTER TABLE `detail_order` DROP FOREIGN KEY detail_order_ibfk_1;
ALTER TABLE `detail_order` DROP FOREIGN KEY detail_order_ibfk_2;
ALTER TABLE `pembayaran` DROP FOREIGN KEY pembayaran_ibfk_1;
ALTER TABLE `pembayaran` DROP FOREIGN KEY pembayaran_ibfk_2;
ALTER TABLE `antar_jemput` DROP FOREIGN KEY antar_jemput_ibfk_1;
ALTER TABLE `antar_jemput` DROP FOREIGN KEY antar_jemput_ibfk_2;
ALTER TABLE `pengguna` MODIFY id_pengguna VARCHAR(10) NOT NULL;
ALTER TABLE `pelanggan` MODIFY id_pelanggan VARCHAR(10) NOT NULL;
ALTER TABLE `layanan` MODIFY id_layanan VARCHAR(10) NOT NULL;
ALTER TABLE `order` MODIFY id_pelanggan VARCHAR(10) NOT NULL;
ALTER TABLE `order` MODIFY id_pengguna VARCHAR(10) NOT NULL;
ALTER TABLE `detail_order` MODIFY id_detail VARCHAR(10) NOT NULL;
ALTER TABLE `detail_order` MODIFY id_layanan VARCHAR(10) NOT NULL;
ALTER TABLE `pembayaran` MODIFY id_bayar VARCHAR(10) NOT NULL;
ALTER TABLE `pembayaran` MODIFY id_pengguna VARCHAR(10) NOT NULL;
ALTER TABLE `antar_jemput` MODIFY id_aj VARCHAR(10) NOT NULL;
ALTER TABLE `antar_jemput` MODIFY id_pengguna VARCHAR(10) NOT NULL;
UPDATE `pengguna` SET id_pengguna = CONCAT('US', IF(CHAR_LENGTH(id_pengguna) < 3, LPAD(id_pengguna, 3, '0'), id_pengguna)) WHERE id_pengguna REGEXP '^[0-9]+$';
UPDATE `pelanggan` SET id_pelanggan = CONCAT('PLG', IF(CHAR_LENGTH(id_pelanggan) < 3, LPAD(id_pelanggan, 3, '0'), id_pelanggan)) WHERE id_pelanggan REGEXP '^[0-9]+$';
UPDATE `layanan` SET id_layanan = CONCAT('KL', IF(CHAR_LENGTH(id_layanan) < 3, LPAD(id_layanan, 3, '0'), id_layanan)) WHERE id_layanan REGEXP '^[0-9]+$';
UPDATE `order` SET id_pelanggan = CONCAT('PLG', IF(CHAR_LENGTH(id_pelanggan) < 3, LPAD(id_pelanggan, 3, '0'), id_pelanggan)) WHERE id_pelanggan REGEXP '^[0-9]+$';
UPDATE `order` SET id_pengguna = CONCAT('US', IF(CHAR_LENGTH(id_pengguna) < 3, LPAD(id_pengguna, 3, '0'), id_pengguna)) WHERE id_pengguna REGEXP '^[0-9]+$';
UPDATE `detail_order` SET id_detail = CONCAT('DODR', IF(CHAR_LENGTH(id_detail) < 3, LPAD(id_detail, 3, '0'), id_detail)) WHERE id_detail REGEXP '^[0-9]+$';
UPDATE `detail_order` SET id_layanan = CONCAT('KL', IF(CHAR_LENGTH(id_layanan) < 3, LPAD(id_layanan, 3, '0'), id_layanan)) WHERE id_layanan REGEXP '^[0-9]+$';
UPDATE `pembayaran` SET id_bayar = CONCAT('BYR', IF(CHAR_LENGTH(id_bayar) < 3, LPAD(id_bayar, 3, '0'), id_bayar)) WHERE id_bayar REGEXP '^[0-9]+$';
UPDATE `pembayaran` SET id_pengguna = CONCAT('US', IF(CHAR_LENGTH(id_pengguna) < 3, LPAD(id_pengguna, 3, '0'), id_pengguna)) WHERE id_pengguna REGEXP '^[0-9]+$';
UPDATE `antar_jemput` SET id_aj = CONCAT('AJ', IF(CHAR_LENGTH(id_aj) < 3, LPAD(id_aj, 3, '0'), id_aj)) WHERE id_aj REGEXP '^[0-9]+$';
UPDATE `antar_jemput` SET id_pengguna = CONCAT('US', IF(CHAR_LENGTH(id_pengguna) < 3, LPAD(id_pengguna, 3, '0'), id_pengguna)) WHERE id_pengguna REGEXP '^[0-9]+$';
-- Hanya order LK- yang dinomori ulang, melanjutkan nomor ODR terbesar. Order ODR tidak disentuh.
SET @dasar = (SELECT COALESCE(MAX(CAST(SUBSTRING(no_order, 4) AS UNSIGNED)), 0) FROM `order` WHERE no_order LIKE 'ODR%');
CREATE TEMPORARY TABLE peta AS SELECT no_order lama, CAST(@dasar + ROW_NUMBER() OVER (ORDER BY tgl_terima, no_order) AS UNSIGNED) n FROM `order` WHERE no_order LIKE 'LK-%';
UPDATE `order` x JOIN peta p ON p.lama = x.no_order SET x.no_order = CONCAT('ODR', IF(p.n < 1000, LPAD(p.n, 3, '0'), p.n));
UPDATE `detail_order` x JOIN peta p ON p.lama = x.no_order SET x.no_order = CONCAT('ODR', IF(p.n < 1000, LPAD(p.n, 3, '0'), p.n));
UPDATE `pembayaran` x JOIN peta p ON p.lama = x.no_order SET x.no_order = CONCAT('ODR', IF(p.n < 1000, LPAD(p.n, 3, '0'), p.n));
UPDATE `antar_jemput` x JOIN peta p ON p.lama = x.no_order SET x.no_order = CONCAT('ODR', IF(p.n < 1000, LPAD(p.n, 3, '0'), p.n));
DROP TEMPORARY TABLE peta;
ALTER TABLE `order` ADD CONSTRAINT order_ibfk_1 FOREIGN KEY (id_pelanggan) REFERENCES `pelanggan`(id_pelanggan);
ALTER TABLE `order` ADD CONSTRAINT order_ibfk_2 FOREIGN KEY (id_pengguna) REFERENCES `pengguna`(id_pengguna);
ALTER TABLE `detail_order` ADD CONSTRAINT detail_order_ibfk_1 FOREIGN KEY (no_order) REFERENCES `order`(no_order);
ALTER TABLE `detail_order` ADD CONSTRAINT detail_order_ibfk_2 FOREIGN KEY (id_layanan) REFERENCES `layanan`(id_layanan);
ALTER TABLE `pembayaran` ADD CONSTRAINT pembayaran_ibfk_1 FOREIGN KEY (no_order) REFERENCES `order`(no_order);
ALTER TABLE `pembayaran` ADD CONSTRAINT pembayaran_ibfk_2 FOREIGN KEY (id_pengguna) REFERENCES `pengguna`(id_pengguna);
ALTER TABLE `antar_jemput` ADD CONSTRAINT antar_jemput_ibfk_1 FOREIGN KEY (no_order) REFERENCES `order`(no_order);
ALTER TABLE `antar_jemput` ADD CONSTRAINT antar_jemput_ibfk_2 FOREIGN KEY (id_pengguna) REFERENCES `pengguna`(id_pengguna);
