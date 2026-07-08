<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role']!="dokter"){
    die("Akses ditolak");
}

$data=mysqli_query($conn,"SELECT * FROM pasien ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Pasien</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#F8F5F0;
}

.sidebar{

width:220px;
height:100vh;
position:fixed;
background:#6F4E37;
padding:20px;

}

.sidebar h2{

color:white;
text-align:center;
margin-bottom:30px;

}

.sidebar a{

display:block;
color:white;
text-decoration:none;
padding:12px;
margin-bottom:10px;
background:rgba(255,255,255,.15);
border-radius:6px;

}

.sidebar a:hover{

background:#8B5E3C;

}

.content{

margin-left:250px;
padding:30px;

}

h1{

color:#6F4E37;

}

table{

width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 2px 10px rgba(0,0,0,.1);

}

th{

background:#6F4E37;
color:white;

}

th,td{

padding:12px;
border:1px solid #ddd;
text-align:center;

}

tr:nth-child(even){

background:#f8f5f0;

}

.btn{

background:#6F4E37;
color:white;
padding:8px 15px;
border-radius:5px;
text-decoration:none;

}

.btn:hover{

background:#8B5E3C;

}

</style>

</head>

<body>

<div class="sidebar">

<h2>👨‍⚕️ RS IMUT</h2>

<a href="dashboard.php">Dashboard</a>

<a href="pasien.php">Data Pasien</a>

<a href="riwayat.php">Riwayat</a>

<a href="../auth/logout.php">Logout</a>

</div>

<div class="content">

<h1>Data Pasien</h1>

<table>

<tr>

<th>No</th>

<th>NIK</th>

<th>Nama</th>

<th>Jenis Kelamin</th>

<th>No HP</th>

<th>Aksi</th>

</tr>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nik']; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['jenis_kelamin']; ?></td>

<td><?= $row['no_hp']; ?></td>

<td>

<a class="btn"

href="periksa.php?id=<?= $row['id_pasien']; ?>">

Periksa

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>