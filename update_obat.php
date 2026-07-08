<?php

session_start();
include "../config/database.php";

if($_SESSION['role']!="apoteker"){
    die("Akses ditolak");
}

$id=$_POST['id_obat'];
$nama=$_POST['nama_obat'];
$kategori=$_POST['kategori'];
$stok=$_POST['stok'];
$harga=$_POST['harga'];

mysqli_query($conn,"
UPDATE obat
SET
nama_obat='$nama',
kategori='$kategori',
stok='$stok',
harga='$harga'
WHERE id_obat='$id'
");

header("Location: obat.php");
exit;

?>