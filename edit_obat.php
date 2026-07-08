<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role']!="apoteker"){
    die("Akses ditolak");
}

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM obat WHERE id_obat='$id'");
$row=mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Obat</title>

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
    text-decoration:none;
    color:white;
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
    width:500px;
    background:white;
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

input{
    width:100%;
    padding:12px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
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
}

button:hover{
    background:#8B5E3C;
}

.back{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    color:#6F4E37;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>💊 RS IMUT</h2>

<a href="dashboard.php">Dashboard</a>
<a href="obat.php">Data Obat</a>
<a href="../auth/logout.php">Logout</a>

</div>

<div class="content">

<div class="box">

<h2>Edit Data Obat</h2>

<form action="update_obat.php" method="POST">

<input type="hidden" name="id_obat" value="<?= $row['id_obat']; ?>">

<label>Nama Obat</label>
<input type="text" name="nama_obat" value="<?= $row['nama_obat']; ?>" required>

<label>Kategori</label>
<input type="text" name="kategori" value="<?= $row['kategori']; ?>" required>

<label>Stok</label>
<input type="number" name="stok" value="<?= $row['stok']; ?>" required>

<label>Harga</label>
<input type="number" name="harga" value="<?= $row['harga']; ?>" required>

<button type="submit">

Update Data

</button>

</form>

<a class="back" href="obat.php">

← Kembali

</a>

</div>

</div>

</body>
</html>