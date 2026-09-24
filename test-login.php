<?php
require 'koneksi.php';
echo "<h2>TEST LOGIN</h2>";
echo "<h3>1. Data Users di Database:</h3>";
$users = mysqli_query($koneksi, "SELECT * FROM users");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Username</th><th>Password</th><th>Nama</th><th>Role</th></tr>";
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
echo "<h3>2. Test Query Login:</h3>";
$username = 'admin';
$password = 'admin123';
echo "<p>Username: <strong>$username</strong></p>";
echo "<p>Password: <strong>$password</strong></p>";
$test = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username' AND password = '$password'");
if(mysqli_num_rows($test) === 1) {
    $row = mysqli_fetch_assoc($test);
    echo "<p style='color:green;'><strong>✓ LOGIN BERHASIL!</strong></p>";
    echo "<p>Role: " . $row['role'] . "</p>";
} else {
    echo "<p style='color:red;'><strong>✗ LOGIN GAGAL!</strong></p>";
    echo "<p>Password di database tidak cocok dengan 'admin123'</p>";
    echo "<h4>SOLUSI:</h4>";
    echo "<p>Jalankan query ini di phpMyAdmin:</p>";
    echo "<pre>UPDATE users SET password = 'admin123' WHERE username = 'admin';</pre>";
}
echo "<hr>";
echo "<p><a href='login.php'>← Kembali ke Login</a></p>";
?>
