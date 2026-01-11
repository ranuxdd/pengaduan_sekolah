<?php
include "cek_login.php";

if($_SESSION['role'] != "admin"){
    header("Location: halaman_siswa.php");
    exit;
}

include "koneksi.php";

$where = "WHERE 1=1";

if(isset($_GET['nis']) && $_GET['nis'] != ""){
    $nis = $_GET['nis'];
    $where .= " AND aspirasi.nis='$nis'";
}

if(isset($_GET['kategori']) && $_GET['kategori'] != ""){
    $kategori = $_GET['kategori'];
    $where .= " AND aspirasi.id_kategori='$kategori'";
}

if(isset($_GET['tanggal']) && $_GET['tanggal'] != ""){
    $tanggal = $_GET['tanggal'];
    $where .= " AND DATE(aspirasi.tanggal)='$tanggal'";
}

if(isset($_GET['bulan']) && $_GET['bulan'] != ""){
    $bulan = $_GET['bulan'];
    $where .= " AND MONTH(aspirasi.tanggal)='$bulan'";
}

$data = mysqli_query($koneksi,"
SELECT aspirasi.*, kategori.ket_kategori
FROM aspirasi
JOIN kategori ON aspirasi.id_kategori = kategori.id_kategori
$where
ORDER BY aspirasi.tanggal DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Pengaduan</title>
<link rel="stylesheet" href="style.css"
</head>
<body>

<h2>Filter Aspirasi</h2>

<form method="get">
<input type="text" name="nis" placeholder="NIS">

<select name="kategori">
<option value="">Semua Kategori</option>
<?php
$kat = mysqli_query($koneksi,"SELECT * FROM kategori");
while($k = mysqli_fetch_array($kat)){
echo "<option value='$k[id_kategori]'>$k[ket_kategori]</option>";
}
?>
</select>

<input type="date" name="tanggal">

<select name="bulan">
<option value="">Semua Bulan</option>
<?php
for($i=1;$i<=12;$i++){
echo "<option value='$i'>$i</option>";
}
?>
</select>

<button type="submit">Filter</button>
</form>

<br>

<table border="1">
<tr>
<th>Tanggal</th>
<th>Waktu</th>
<th>NIS</th>
<th>Kategori</th>
<th>Lokasi</th>
<th>Keterangan</th>
<th>Status</th>
<th>Feedback</th>
<th>Aksi</th>
</tr>

<?php
while($d = mysqli_fetch_array($data)){
?>
<tr>
<form action="update_aspirasi.php" method="post">

<td><?php echo date('Y-m-d', strtotime($d['tanggal'])); ?></td>
<td><?php echo date('H:i:s', strtotime($d['tanggal'])); ?></td>
<td><?php echo $d['nis']; ?></td>
<td><?php echo $d['ket_kategori']; ?></td>
<td><?php echo $d['lokasi']; ?></td>
<td><?php echo $d['ket']; ?></td>

<td class="
<?php
if($d['status']=="Menunggu") echo "status-menunggu";
elseif($d['status']=="Proses") echo "status-proses";
else echo "status-selesai";
?>">
<?php echo $d['status']; ?>
</td>

<td>
<input type="text" name="feedback" value="<?php echo $d['feedback']; ?>">
</td>

<td>
<input type="hidden" name="id_aspirasi" value="<?php echo $d['id_aspirasi']; ?>">
<button type="submit">Simpan</button>
</td>

</form>
</tr>
<?php } ?>

</table>

<a href="logout.php">Logout</a>

</body>
</html>