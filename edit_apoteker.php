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

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM users WHERE id='$id' AND role='apoteker'");
$row = mysqli_fetch_assoc($data);

if(!$row){
    die("Data apoteker tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Apoteker</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#F8F5F0;
}

.sidebar{
    width:220px;
    height:100vh;
    background:#6F4E37;
    position:fixed;
    left:0;
    top:0;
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
    margin:8px 0;
    background:rgba(255,255,255,.15);
    border-radius:6px;
}

.sidebar a:hover{
    background:#8B5E3C;
}

.content{
    margin-left:260px;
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
    margin-top:0;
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
    border-radius:6px;
    box-sizing:border-box;
}

button{
    width:100%;
    margin-top:20px;
    padding:12px;
    background:#6F4E37;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#8B5E3C;
}

.kembali{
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

<h2>🏥 RS IMUT</h2>

<a href="dashboard.php">Dashboard</a>
<a href="pasien.php">Data Pasien</a>
<a href="dokter.php">Data Dokter</a>
<a href="apoteker.php">Data Apoteker</a>
<a href="../auth/logout.php">Logout</a>

</div>

<div class="content">

<div class="box">

<h2>✏ Edit Apoteker</h2>

<form action="update_apoteker.php" method="POST">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

<label>Nama Apoteker</label>
<input type="text" name="nama" value="<?= $row['nama']; ?>" required>

<label>Username</label>
<input type="text" name="username" value="<?= $row['username']; ?>" required>

<label>Password Baru</label>
<input type="password" name="password" placeholder="Kosongkan jika tidak diubah">

<button type="submit">
Update Data
</button>

</form>

<a href="apoteker.php" class="kembali">
← Kembali
</a>

</div>

</div>

</body>
</html>