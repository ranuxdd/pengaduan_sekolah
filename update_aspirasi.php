<?php
include "koneksi.php";

if(isset($_POST['id_aspirasi'])){
$id = $_POST['id_aspirasi'];
$status = $_POST['status'];
$feedback = $_POST['feedback'];

mysqli_query($koneksi,"
UPDATE aspirasi
SET status='$status', feedback='$feedback'
WHERE id_aspirasi='$id'
");

}

header("Location: admin.php");