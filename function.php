<?php
require 'koneksi.php';
function query($sql) {
    global $koneksi;
    $result = mysqli_query($koneksi, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}
function uploadGambar() {
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];
    if($error === 4) {
        return '';
    }
    $ekstensiGambarValid = ['jpg','jpeg','png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if(!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }
    if($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;
    move_uploaded_file($tmpName, 'assets/upload_gambar/' . $namaFileBaru);
    return $namaFileBaru;
}
function tambah($data) {
    global $koneksi;
    $tanggal = $data['tanggal'];
    $nama_tamu = $data['nama_tamu'];
    $alamat = $data['alamat'];
    $no_hp = $data['no_hp'];
    $bertemu = $data['bertemu'];
    $kepentingan = $data['kepentingan'];
    $gambar = uploadGambar();
    if($gambar === false) {
        return false;
    }
    $query = "INSERT INTO buku_tamu VALUES ('', '$tanggal', '$nama_tamu', '$alamat', '$no_hp', '$bertemu', '$kepentingan', '$gambar')";
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}
function ubah($data) {
    global $koneksi;
    $id_tamu = $data['id_tamu'];
    $tanggal = $data['tanggal'];
    $nama_tamu = $data['nama_tamu'];
    $alamat = $data['alamat'];
    $no_hp = $data['no_hp'];
    $bertemu = $data['bertemu'];
    $kepentingan = $data['kepentingan'];
    $gambarLama = $data['gambarLama'];
    if($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
    }
    $query = "UPDATE buku_tamu SET tanggal = '$tanggal', nama_tamu = '$nama_tamu', alamat = '$alamat', no_hp = '$no_hp', bertemu = '$bertemu', kepentingan = '$kepentingan', gambar = '$gambar' WHERE id_tamu = $id_tamu";
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}
function hapus_tamu($id) {
    global $koneksi;
    $query = "DELETE FROM buku_tamu WHERE id_tamu = $id";
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}
function ubah_user($data) {
    global $koneksi;
    $id_user = $data['id_user'];
    $username = $data['username'];
    $nama_lengkap = $data['nama_lengkap'];
    $role = $data['role'];
    $query = "UPDATE users SET username = '$username', nama_lengkap = '$nama_lengkap', role = '$role' WHERE id_user = $id_user";
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}
function ganti_password($data) {
    global $koneksi;
    $id_user = $data['id_user'];
    $password = $data['password'];
    
    // Check password length
    if(strlen($password) < 8) {
        echo "<script>alert('Password minimal 8 karakter!');</script>";
        return false;
    }
    
    $query = "UPDATE users SET password = '$password' WHERE id_user = $id_user";
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}
function tambah_user($data) {
    global $koneksi;
    $username = $data['username'];
    $password = $data['password'];
    $nama_lengkap = $data['nama_lengkap'];
    $role = $data['role'];
    
    // Check duplicate username
    $check = mysqli_query($koneksi, "SELECT username FROM users WHERE username = '$username'");
    if(mysqli_num_rows($check) > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
        return false;
    }
    
    // Check password length
    if(strlen($password) < 8) {
        echo "<script>alert('Password minimal 8 karakter!');</script>";
        return false;
    }
    
    $query = "INSERT INTO users VALUES ('', '$username', '$password', '$nama_lengkap', '$role')";
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}
?>
