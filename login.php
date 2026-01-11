<?php session_start(); ?><!DOCTYPE html><html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css"
</head>
<body><div class="container">
<h2>Login</h2><form action="proses_login.php" method="post">
<label>Username / NIS</label>
<input type="text" name="username" required><label>Password</label> <input type="password" name="password" required>

<select name="role" required>
<option value="">Login Sebagai</option>
<option value="admin">Admin</option>
<option value="siswa">Siswa</option>
</select><button type="submit">Login</button>

</form><a href="register_siswa.php">Daftar Siswa</a>

</div></body>
</html>