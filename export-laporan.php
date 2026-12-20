<?php
session_start();
if(!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
require 'function.php';

$tanggal_awal = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : date('Y-m-01');
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : date('Y-m-d');
$tamu = query("SELECT * FROM buku_tamu WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir' ORDER BY tanggal DESC");

$filename = 'Laporan_Buku_Tamu_' . date('d-m-Y', strtotime($tanggal_awal)) . '_sd_' . date('d-m-Y', strtotime($tanggal_akhir)) . '.xls';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #4472C4; color: white; font-weight: bold; text-align: center; }
        .center { text-align: center; }
        .header { font-size: 16pt; font-weight: bold; text-align: center; }
        .periode { text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="7" class="header">LAPORAN BUKU TAMU</td>
        </tr>
        <tr>
            <td colspan="7" class="periode">Periode: <?php echo date('d/m/Y', strtotime($tanggal_awal)); ?> s/d <?php echo date('d/m/Y', strtotime($tanggal_akhir)); ?></td>
        </tr>
        <tr><td colspan="7"></td></tr>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Tamu</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Bertemu</th>
            <th>Kepentingan</th>
        </tr>
        <?php $no = 1; foreach ($tamu as $t): ?>
        <tr>
            <td class="center"><?php echo $no++; ?></td>
            <td><?php echo date('d/m/Y', strtotime($t['tanggal'])); ?></td>
            <td><?php echo htmlspecialchars($t['nama_tamu']); ?></td>
            <td><?php echo htmlspecialchars($t['alamat']); ?></td>
            <td><?php echo htmlspecialchars($t['no_hp']); ?></td>
            <td><?php echo htmlspecialchars($t['bertemu']); ?></td>
            <td><?php echo htmlspecialchars($t['kepentingan']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
