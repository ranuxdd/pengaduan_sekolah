<?php
include "koneksi.php";

$nis = $_POST['nis'] ?? '';
$kelas = $_POST['kelas'] ?? '';
$id_kategori = $_POST['id_kategori'] ?? '';
$lokasi = $_POST['lokasi'] ?? '';
$ket = $_POST['ket'] ?? '';
$status = "Menunggu";

/* Validasi sederhana */
if($nis == '' || $kelas == '' || $id_kategori == '' || $ket == ''){
    echo "Data tidak lengkap";
    exit;
}

/* Cek siswa */
$cek = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis'");
if(mysqli_num_rows($cek) == 0){
    mysqli_query($koneksi, "INSERT INTO siswa (nis,kelas) VALUES ('$nis','$kelas')");
}

/* Simpan aspirasi */
$query = mysqli_query($koneksi,"INSERT INTO aspirasi 
(nis,id_kategori,lokasi,ket,status,feedback) 
VALUES 
('$nis','$id_kategori','$lokasi','$ket','$status','')");

if($query){
    echo "Aspirasi berhasil dikirim";
    echo "<br><a href='form_aspirasi.php'>Aku Mau Isi Lagi</a>";
    echo "<br><a href='index.php'>Kembali</a>";
}else{
    echo "Gagal menyimpan data";
}
?>