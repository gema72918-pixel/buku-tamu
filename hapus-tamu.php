<?php
require 'function.php';
$id = $_GET['id'];
if(hapus_tamu($id) > 0) {
    echo "<script>alert('Data berhasil dihapus!'); document.location.href = 'buku-tamu.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!'); document.location.href = 'buku-tamu.php';</script>";
}
?>
