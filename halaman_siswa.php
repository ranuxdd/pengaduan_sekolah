<?php
include "cek_login.php";

if($_SESSION['role'] != "siswa"){
    header("Location: admin.php");
    exit;
    
}
?><!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Pengaduan Sarana Sekolah</title>
    <link rel="stylesheet" href="style.css"
</head>
<body>

<h2>Aplikasi Pengaduan Sarana Sekolah</h2>

<p>Silakan pilih menu:</p>

<ul>
    <li><a href="form_aspirasi.php">Form Aspirasi Siswa</a></li>
    <li><a href="histori_siswa.php">Histori Aspirasi Siswa</a></li>
</ul>

</body>
</html>