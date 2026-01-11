<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];
$role     = $_POST['role'];

if($role == "admin"){
    $data = mysqli_query($koneksi,"SELECT * FROM admin WHERE username='$username'");
    $cek  = mysqli_fetch_assoc($data);

    if($cek && password_verify($password, $cek['password'])){
        $_SESSION['login'] = true;
        $_SESSION['role']  = "admin";
        $_SESSION['user']  = $username;
        header("Location: admin.php");
        exit;
    }
}

if($role == "siswa"){ $data = mysqli_query($koneksi,"SELECT * FROM siswa WHERE nis='$username'"); $cek  = mysqli_fetch_assoc($data);
if($cek && !empty($cek['password']) && password_verify($password, $cek['password'])){
    $_SESSION['login'] = true;
    $_SESSION['role']  = "siswa";
    $_SESSION['user']  = $username;
    header("Location: halaman_siswa.php");
    exit;
}
}

echo "Login gagal";
?>