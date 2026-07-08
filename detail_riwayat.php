<?php
session_start();
include "../config/database.php";

if($_SESSION['role']!="dokter"){
    die("Akses ditolak");
}

$id=$_GET['id'];

$data=mysqli_query($conn,"
SELECT
pemeriksaan.*,
pasien.nama,
pasien.nik,
pasien.jenis_kelamin,
pasien.no_hp
FROM pemeriksaan
JOIN pasien
ON pemeriksaan.id_pasien=pasien.id_pasien
WHERE id_periksa='$id'
");

$row=mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Detail Pemeriksaan</title>

<style>

body{

background:#F8F5F0;
font-family:Arial;

}

.box{

width:700px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 2px 10px rgba(0,0,0,.1);
border-left:6px solid #6F4E37;

}

h2{

color:#6F4E37;

}

table{

width:100%;

}

td{

padding:10px;

}

.btn{

display:inline-block;
margin-top:20px;
padding:10px 20px;
background:#6F4E37;
color:white;
text-decoration:none;
border-radius:5px;

}

.btn:hover{

background:#8B5E3C;

}

</style>

</head>

<body>

<div class="box">

<h2>📋 Detail Pemeriksaan</h2>

<table>

<tr>

<td><b>Nama Pasien</b></td>

<td><?= $row['nama']; ?></td>

</tr>

<tr>

<td><b>NIK</b></td>

<td><?= $row['nik']; ?></td>

</tr>

<tr>

<td><b>Jenis Kelamin</b></td>

<td><?= $row['jenis_kelamin']; ?></td>

</tr>

<tr>

<td><b>No HP</b></td>

<td><?= $row['no_hp']; ?></td>

</tr>

<tr>

<td><b>Tanggal</b></td>

<td><?= $row['tanggal']; ?></td>

</tr>

<tr>

<td><b>Keluhan</b></td>

<td><?= $row['keluhan']; ?></td>

</tr>

<tr>

<td><b>Diagnosa</b></td>

<td><?= $row['diagnosa']; ?></td>

</tr>

<tr>

<td><b>Resep Obat</b></td>

<td><?= $row['resep']; ?></td>

</tr>

</table>

<a href="riwayat.php" class="btn">

← Kembali

</a>

</div>

</body>
</html>