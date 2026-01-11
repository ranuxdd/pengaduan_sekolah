<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Form Aspirasi Siswa</title>
</head>
<body>

<div class="container">
<h2>Form Aspirasi</h2><form action="simpan_aspirasi.php" method="post">
<label>NIS</label>
<input type="number" name="nis" required><label>Kelas</label> <input type="text" name="kelas" required>

<label>Kategori</label> <select name="id_kategori" required>...</select>

<label>Lokasi</label> <input type="text" name="lokasi" required>

<label>Keterangan</label>

<textarea name="ket" required></textarea><button>Kirim</button>

</form>
</div>
<?php
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
while($k = mysqli_fetch_array($kategori)){
echo "<option value='$k[id_kategori]'>$k[ket_kategori]</option>";
}
?>
</select>
<br><br>

<label>Lokasi</label><br>
<input type="text" name="lokasi" placeholder="Contoh: Ruang Kelas X RPL" required>
<br><br>

<label>Keterangan</label><br>
<textarea name="ket" required></textarea>
<br><br>

<button type="submit">Kirim Aspirasi</button>

</form>

</body>
</html>