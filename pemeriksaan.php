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

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM pasien WHERE id_pasien='$id'");
$pasien = mysqli_fetch_assoc($data);

if(!$pasien){
    die("Data pasien tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pemeriksaan Pasien</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#F8F5F0;
}

.sidebar{
    width:220px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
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

.box{
    background:white;
    width:650px;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    border-left:6px solid #6F4E37;
}

.box h2{
    color:#6F4E37;
    margin-bottom:20px;
}

label{
    display:block;
    margin-top:15px;
    font-weight:bold;
}

input,textarea{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:5px;
    margin-top:5px;
    box-sizing:border-box;
}

textarea{
    resize:vertical;
}

button{
    width:100%;
    margin-top:20px;
    padding:12px;
    background:#6F4E37;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#8B5E3C;
}

.back{
    display:inline-block;
    margin-top:15px;
    color:#6F4E37;
    text-decoration:none;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>👨‍⚕️ RS IMUT</h2>

<a href="dashboard.php">Dashboard</a>
<a href="pasien.php">Data Pasien</a>
<a href="riwayat.php">Riwayat Pemeriksaan</a>
<a href="../auth/logout.php">Logout</a>

</div>

<div class="content">

<div class="box">

<h2>🩺 Pemeriksaan Pasien</h2>

<form action="simpan_periksa.php" method="POST">

<input type="hidden" name="id_pasien" value="<?= $pasien['id_pasien']; ?>">

<label>Nama Pasien</label>

<input type="text" value="<?= $pasien['nama']; ?>" readonly>

<label>Keluhan</label>

<textarea name="keluhan" rows="4" required></textarea>

<label>Diagnosa</label>

<textarea name="diagnosa" rows="4" required></textarea>

<label>Resep Obat</label>

<textarea name="resep" rows="3" required></textarea>

<label>Tanggal Pemeriksaan</label>

<input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" required>

<button type="submit">

💾 Simpan Pemeriksaan

</button>

</form>

<a href="pasien.php" class="back">

← Kembali

</a>

</div>

</div>

</body>
</html>