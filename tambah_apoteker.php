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
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Apoteker</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#F8F5F0;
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

/* Form */

.box{
    width:500px;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    border-left:6px solid #6F4E37;
}

.box h2{
    margin-top:0;
    color:#6F4E37;
    margin-bottom:20px;
}

label{
    display:block;
    margin-top:15px;
    margin-bottom:5px;
    font-weight:bold;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:15px;
    box-sizing:border-box;
}

button{
    margin-top:20px;
    width:100%;
    padding:12px;
    border:none;
    background:#6F4E37;
    color:white;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#8B5E3C;
}

.kembali{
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

<h2>🏥 RS IMUT</h2>

<a href="dashboard.php">Dashboard</a>
<a href="pasien.php">Data Pasien</a>
<a href="dokter.php">Data Dokter</a>
<a href="apoteker.php">Data Apoteker</a>
<a href="../auth/logout.php">Logout</a>

</div>

<div class="content">

<div class="box">

<h2>➕ Tambah Apoteker</h2>

<form action="simpan_apoteker.php" method="POST">

<label>Nama Apoteker</label>
<input type="text" name="nama" required>

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">
Simpan Data
</button>

</form>

<a href="apoteker.php" class="kembali">
← Kembali ke Data Apoteker
</a>

</div>

</div>

</body>
</html>