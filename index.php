<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] == "admin"){
    header("Location: admin.php");
    exit;
}

if($_SESSION['role'] == "siswa"){
    header("Location: halaman_siswa.php");
    exit;
}
?>