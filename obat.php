<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role'] != "apoteker"){
    die("Akses ditolak");
}

$data = mysqli_query($conn,"SELECT * FROM obat ORDER BY id_obat DESC");
$jumlah_obat = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Obat</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#F8F5F0;
}

/* Sidebar */

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:220px;
    height:100vh;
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
    transition:.3s;
}

.sidebar a:hover{
    background:#8B5E3C;
}

/* Content */

.content{
    margin-left:240px;
    padding:25px;
}

.header{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    border-left:6px solid #6F4E37;
    margin-bottom:25px;
}

.header h1{
    color:#6F4E37;
}

.header p{
    color:#777;
    margin-top:5px;
}

/* Card */

.stat-card{
    width:220px;
    background:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    border-top:5px solid #6F4E37;
    margin-bottom:25px;
}

.stat-card .icon{
    font-size:45px;
}

.stat-card h2{
    color:#6F4E37;
    font-size:35px;
    margin:10px 0;
}

/* Tombol */

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn{
    background:#6F4E37;
    color:white;
    text-decoration:none;
    padding:10px 18px;
    border-radius:6px;
    transition:.3s;
    font-weight:bold;
}

.btn:hover{
    background:#8B5E3C;
}

/* Table */

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    border-radius:10px;
    overflow:hidden;
}

table th{
    background:#6F4E37;
    color:white;
}

table th,
table td{
    padding:14px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

table tr:nth-child(even){
    background:#faf7f3;
}

table tr:hover{
    background:#f3ece4;
}

.edit{
    color:#0d6efd;
    text-decoration:none;
    font-weight:bold;
}

.hapus{
    color:#dc3545;
    text-decoration:none;
    font-weight:bold;
}

.edit:hover,
.hapus:hover{
    text-decoration:underline;
}

.footer{
    margin-top:30px;
    text-align:center;
    color:#777;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>💊 RS IMUT</h2>

<a href="dashboard.php">🏠 Dashboard</a>

<a href="obat.php">💊 Data Obat</a>

<a href="../auth/logout.php">🚪 Logout</a>

</div>

<div class="content">

<div class="header">

<h1>💊 Data Obat</h1>

<p>Kelola seluruh data obat rumah sakit.</p>

</div>

<div class="stat-card">

<div class="icon">💊</div>

<h2><?= $jumlah_obat; ?></h2>

<p>Total Obat</p>

</div>

<div class="top">

<h2 style="color:#6F4E37;">Daftar Obat</h2>

<a href="tambah_obat.php" class="btn">
+ Tambah Obat
</a>

</div>

<table>

<tr>

<th>No</th>

<th>Nama Obat</th>

<th>Kategori</th>

<th>Stok</th>

<th>Harga</th>

<th>Aksi</th>

</tr>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama_obat']; ?></td>

<td><?= $row['kategori']; ?></td>

<td><?= $row['stok']; ?></td>

<td>Rp <?= number_format($row['harga'],0,',','.'); ?></td>

<td>

<a class="edit"
href="edit_obat.php?id=<?= $row['id_obat']; ?>">
✏ Edit
</a>

|

<a class="hapus"
href="hapus_obat.php?id=<?= $row['id_obat']; ?>"
onclick="return confirm('Yakin ingin menghapus obat ini?')">

🗑 Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

<div class="footer">

© <?= date("Y"); ?> RS IMUT | Sistem Informasi Rumah Sakit

</div>

</div>

</body>
</html>