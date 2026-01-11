<?php
include "koneksi.php";

$nis   = $_POST['nis'];
$kelas = $_POST['kelas'];
$pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

$cek = mysqli_query($koneksi,"SELECT * FROM siswa WHERE nis='$nis'");
if(mysqli_num_rows($cek) > 0){
    echo "NIS sudah terdaftar";
    exit;
}

mysqli_query($koneksi,"INSERT INTO siswa VALUES('$nis','$kelas','$pass')");

header("Location: login.php");
exit;
?>