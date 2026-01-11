<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Histori Aspirasi Siswa</title>
</head>
<body>

<h2>Cek Histori Aspirasi</h2>

<form method="post">
<input type="text" name="nis" placeholder="Masukkan NIS" required>
<button type="submit">Lihat</button>
</form>

<?php
if(isset($_POST['nis'])){
$nis = $_POST['nis'];

$data = mysqli_query($koneksi,"
SELECT aspirasi.*, kategori.ket_kategori
FROM aspirasi
JOIN kategori ON aspirasi.id_kategori = kategori.id_kategori
WHERE aspirasi.nis='$nis'
ORDER BY aspirasi.id_aspirasi DESC
");
?>

<br>

<table border="1">
<tr>
<th>Kategori</th>
<th>Lokasi</th>
<th>Keterangan</th>
<th>Status</th>
<th>Feedback</th>
</tr>

<?php
while($d = mysqli_fetch_array($data)){
?>
<tr>
<td><?php echo $d['ket_kategori']; ?></td>
<td><?php echo $d['lokasi']; ?></td>
<td><?php echo $d['ket']; ?></td>
<td><?php echo $d['status']; ?></td>
<td><?php echo $d['feedback']; ?></td>
</tr>
<?php } ?>

</table>

<?php } ?>

</body>
</html>