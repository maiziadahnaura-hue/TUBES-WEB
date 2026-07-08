<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role'] != "admin"){
    die("Akses ditolak");
}

$data = mysqli_query($conn,"SELECT * FROM users WHERE role='apoteker' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Data Apoteker</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f8f5f0;
}

/* Sidebar */

.sidebar{
    width:220px;
    height:100vh;
    background:#6F4E37;
    position:fixed;
    left:0;
    top:0;
    padding:20px;
    color:white;
}

.sidebar h2{
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    margin:8px 0;
    background:rgba(255,255,255,.15);
    border-radius:6px;
    transition:.3s;
}

.sidebar a:hover{
    background:#8B5E3C;
}

/* Content */

.content{
    margin-left:260px;
    padding:30px;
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
    margin:0;
    color:#6F4E37;
}

.header p{
    color:#777;
    margin-top:5px;
}

/* Tombol */

.btn{
    display:inline-block;
    padding:10px 18px;
    background:#6F4E37;
    color:white;
    text-decoration:none;
    border-radius:6px;
    margin-bottom:20px;
    font-weight:bold;
    transition:.3s;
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
}

table th{
    background:#6F4E37;
    color:white;
}

table th,
table td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

table tr:nth-child(even){
    background:#fdfaf6;
}

table tr:hover{
    background:#f2ebe2;
}

/* Action */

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

</style>

</head>

<body>

<div class="sidebar">

    <h2>🏥 RS IMUT</h2>

    <a href="dashboard.php">🏠Dashboard</a>
    <a href="pasien.php">🧑‍🤝‍🧑 Data Pasien</a>
    <a href="dokter.php">👨‍⚕️ Data Dokter</a>
    <a href="apoteker.php">💊 Data Apoteker</a>
    <a href="../auth/logout.php">🚪 Logout</a>

</div>

<div class="content">

<div class="header">
    <h1>💊 Data Apoteker</h1>
    <p>Kelola akun apoteker rumah sakit.</p>
</div>

<a href="tambah_apoteker.php" class="btn">
+ Tambah Apoteker
</a>

<table>

<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Username</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['username']; ?></td>

<td><?= ucfirst($row['role']); ?></td>

<td>

<a class="edit"
href="edit_apoteker.php?id=<?= $row['id']; ?>">
Edit
</a>

|

<a class="hapus"
href="hapus_apoteker.php?id=<?= $row['id']; ?>"
onclick="return confirm('Yakin ingin menghapus apoteker ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>