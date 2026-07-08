<?php

session_start();
include "../config/database.php";

if($_SESSION['role']!="apoteker"){
    die("Akses ditolak");
}

$nama=$_POST['nama_obat'];
$kategori=$_POST['kategori'];
$stok=$_POST['stok'];
$harga=$_POST['harga'];

mysqli_query($conn,"
INSERT INTO obat
(nama_obat,kategori,stok,harga)
VALUES
('$nama','$kategori','$stok','$harga')
");

header("Location: obat.php");
exit;

?>