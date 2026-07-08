<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['role'] != "pasien"){
    die("Akses ditolak");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Pasien</title>

<style>
body{
    font-family:Arial;
    text-align:center;
    background:#f4f6f9;
}

.box{
    margin-top:100px;
}

a{
    display:inline-block;
    margin:10px;
    padding:10px 20px;
    background:#2e7d32;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>

</head>

<body>

<div class="box">

<h1>Dashboard Pasien</h1>

<h3>Halo, <?= $_SESSION['nama']; ?></h3>

<a href="riwayat.php">Riwayat Pemeriksaan</a>
<a href="../auth/logout.php">Logout</a>

</div>

</body>
</html>