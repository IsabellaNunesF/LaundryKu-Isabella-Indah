-- Database lama: memisah jadwal menjadi jadwal jemput dan jadwal antar. Jalankan sekali, setelah backup.
-- Jadwal yang sudah tercatat dianggap jadwal antar. Jalan kedua ditolak MySQL tanpa mengubah apa pun.
ALTER TABLE antar_jemput
  CHANGE jadwal jadwal_antar DATETIME NULL,
  ADD COLUMN jadwal_jemput DATETIME NULL AFTER alamat;
