<?php session_start(); ?><!DOCTYPE html><html>
<head>
<title>Register Siswa</title>
<link rel="stylesheet" href="style.css"
</head>
<body><h2>Register Siswa</h2><form action="register_siswa_proses.php" method="post">
<label>NIS</label><br>
<input type="text" name="nis" required><br><br><label>Kelas</label><br> <input type="text" name="kelas" required><br><br>

<label>Password</label><br> <input type="password" name="password" required><br><br>

<button type="submit">Daftar</button>

</form><a href="login.php">Login</a>

</body>
</html>