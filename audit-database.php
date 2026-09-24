<?php
require 'koneksi.php';
echo "<h2>AUDIT DATABASE app_bukutamu</h2>";
echo "<hr>";
echo "<h3>1. CEK KONEKSI DATABASE</h3>";
if($koneksi) {
    echo "<p style='color:green;'>✓ Koneksi ke database BERHASIL</p>";
} else {
    echo "<p style='color:red;'>✗ Koneksi GAGAL: " . mysqli_connect_error() . "</p>";
    exit;
}
echo "<h3>2. DAFTAR TABEL</h3>";
$tables = mysqli_query($koneksi, "SHOW TABLES");
if(mysqli_num_rows($tables) > 0) {
    echo "<ul>";
    while($table = mysqli_fetch_array($tables)) {
        echo "<li><strong>" . $table[0] . "</strong></li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color:red;'>Tidak ada tabel!</p>";
}
echo "<h3>3. STRUKTUR TABEL buku_tamu</h3>";
$check_tamu = mysqli_query($koneksi, "SHOW TABLES LIKE 'buku_tamu'");
if(mysqli_num_rows($check_tamu) > 0) {
    echo "<p style='color:green;'>✓ Tabel buku_tamu ADA</p>";
    $cols = mysqli_query($koneksi, "DESCRIBE buku_tamu");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while($col = mysqli_fetch_assoc($cols)) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "<td>" . $col['Default'] . "</td>";
        echo "<td>" . $col['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    $count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku_tamu");
    $total = mysqli_fetch_assoc($count);
    echo "<p>Jumlah data: <strong>" . $total['total'] . "</strong> record</p>";
} else {
    echo "<p style='color:red;'>✗ Tabel buku_tamu TIDAK ADA</p>";
    echo "<pre>CREATE TABLE buku_tamu (
  id_tamu int(11) NOT NULL AUTO_INCREMENT,
  tanggal date NOT NULL,
  nama_tamu varchar(100) NOT NULL,
  alamat varchar(255) NOT NULL,
  no_hp varchar(20) NOT NULL,
  bertemu varchar(100) NOT NULL,
  kepentingan varchar(255) NOT NULL,
  gambar varchar(255) DEFAULT NULL,
  PRIMARY KEY (id_tamu)
);</pre>";
}
echo "<h3>4. STRUKTUR TABEL users</h3>";
$check_users = mysqli_query($koneksi, "SHOW TABLES LIKE 'users'");
if(mysqli_num_rows($check_users) > 0) {
    echo "<p style='color:green;'>✓ Tabel users ADA</p>";
    $cols = mysqli_query($koneksi, "DESCRIBE users");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while($col = mysqli_fetch_assoc($cols)) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "<td>" . $col['Default'] . "</td>";
        echo "<td>" . $col['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<h4>Data Users:</h4>";
    $users = mysqli_query($koneksi, "SELECT * FROM users");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Username</th><th>Password (MD5)</th><th>Nama Lengkap</th><th>Role</th></tr>";
    while($u = mysqli_fetch_assoc($users)) {
        echo "<tr>";
        echo "<td>" . $u['id_user'] . "</td>";
        echo "<td>" . $u['username'] . "</td>";
        echo "<td>" . $u['password'] . "</td>";
        echo "<td>" . $u['nama_lengkap'] . "</td>";
        echo "<td>" . $u['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<h4>Test Login:</h4>";
    echo "<ul>";
    echo "<li>Username: <strong>admin</strong> | Password: <strong>admin123</strong> | MD5: <strong>0192023a7bbd73250516f069df18b500</strong></li>";
    echo "<li>Username: <strong>operator</strong> | Password: <strong>password</strong> | MD5: <strong>5f4dcc3b5aa765d61d8327deb882cf99</strong></li>";
    echo "</ul>";
    $test_admin = mysqli_query($koneksi, "SELECT * FROM users WHERE username = 'admin' AND password = '0192023a7bbd73250516f069df18b500'");
    if(mysqli_num_rows($test_admin) > 0) {
        echo "<p style='color:green;'>✓ Login admin/admin123 AKAN BERHASIL</p>";
    } else {
        echo "<p style='color:red;'>✗ Login admin/admin123 GAGAL - Password tidak cocok!</p>";
    }
} else {
    echo "<p style='color:red;'>✗ Tabel users TIDAK ADA</p>";
    echo "<pre>CREATE TABLE users (
  id_user int(11) NOT NULL AUTO_INCREMENT,
  username varchar(50) NOT NULL,
  password varchar(255) NOT NULL,
  nama_lengkap varchar(100) NOT NULL,
  role enum('admin','operator') NOT NULL,
  PRIMARY KEY (id_user)
);

INSERT INTO users VALUES 
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'Administrator', 'admin'),
(2, 'operator', '5f4dcc3b5aa765d61d8327deb882cf99', 'Operator', 'operator');</pre>";
}
echo "<h3>5. CEK FOLDER UPLOAD</h3>";
if(file_exists('assets/upload_gambar')) {
    echo "<p style='color:green;'>✓ Folder assets/upload_gambar ADA</p>";
    $files = scandir('assets/upload_gambar');
    $file_count = count($files) - 2;
    echo "<p>Jumlah file gambar: <strong>$file_count</strong></p>";
} else {
    echo "<p style='color:red;'>✗ Folder assets/upload_gambar TIDAK ADA</p>";
}
echo "<hr>";
echo "<p><a href='login.php'>← Kembali ke Login</a></p>";
?>
