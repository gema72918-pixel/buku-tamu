-- PERBAIKAN DATABASE SESUAI TUTORIAL

-- 1. Tambah kolom gambar di tabel buku_tamu
ALTER TABLE buku_tamu ADD COLUMN gambar varchar(255) DEFAULT NULL AFTER kepentingan;

-- 2. Cek struktur tabel buku_tamu (pastikan ada kolom gambar)
DESCRIBE buku_tamu;

-- 3. Cek data users (pastikan password plain text)
SELECT * FROM users;
