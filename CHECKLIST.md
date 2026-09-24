# CHECKLIST PERBAIKAN SESUAI TUTORIAL

## 1. DATABASE
- [ ] Jalankan perbaikan.sql di phpMyAdmin
- [ ] Pastikan tabel buku_tamu ada kolom `gambar`
- [ ] Pastikan users password plain text (admin123, operator123)

## 2. ROLE AKSES (Tutorial Part VI hal 41)
**YANG BENAR:**
- Admin → Boleh akses BUKU TAMU
- Operator → Boleh akses USER

**Cek di code:**
- buku-tamu.php: `if($_SESSION['role'] != 'admin')` ✓
- users.php: `if($_SESSION['role'] != 'operator')` ✓

## 3. FILE PHP
- [x] index.php
- [x] koneksi.php
- [x] function.php (6 function)
- [x] buku-tamu.php (CRUD + Upload)
- [x] edit-tamu.php (Upload)
- [x] hapus-tamu.php
- [x] users.php (CRUD + Ganti Password)
- [x] edit-user.php
- [x] hapus-user.php
- [x] laporan.php (Filter tanggal)
- [x] login.php (Plain text password)
- [x] logout.php

## 4. FUNCTION di function.php
- [x] query($sql)
- [x] uploadGambar()
- [x] tambah($data)
- [x] ubah($data)
- [x] tambah_user($data)
- [x] ubah_user($data)
- [x] ganti_password($data)

## 5. TEST LOGIN
Username: admin
Password: admin123
Role: admin (akses Buku Tamu + Laporan)

Username: operator
Password: operator123
Role: operator (akses User + Laporan)

## 6. FITUR LENGKAP
- [x] Session Login (session_start di login.php dan header.php)
- [x] MultiUser Role (admin/operator)
- [x] Upload Gambar (buku-tamu.php & edit-tamu.php)
- [x] Ganti Password (modal di users.php)
- [x] Laporan Filter Tanggal
