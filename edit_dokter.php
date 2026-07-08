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

$data = mysqli_query($conn,"SELECT * FROM dokter WHERE id_dokter='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Dokter</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#F8F5F0;
}

/* Container */

.container{
    width:450px;
    margin:60px auto;
}

/* Card */

.card{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    border-top:6px solid #6F4E37;
}

/* Judul */

h2{
    color:#6F4E37;
    text-align:center;
    margin-bottom:25px;
}

/* Label */

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#555;
}

/* Input */

input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    margin-bottom:18px;
    font-size:15px;
}

input:focus{
    outline:none;
    border-color:#6F4E37;
    box-shadow:0 0 5px rgba(111,78,55,.3);
}

/* Tombol */

.btn-group{
    display:flex;
    justify-content:space-between;
    margin-top:20px;
}

.btn{
    padding:12px 22px;
    border:none;
    border-radius:6px;
    text-decoration:none;
    cursor:pointer;
    font-size:15px;
    font-weight:bold;
    transition:.3s;
}

.btn-update{
    background:#6F4E37;
    color:white;
}

.btn-update:hover{
    background:#8B5E3C;
}

.btn-back{
    background:#ddd;
    color:#333;
}

.btn-back:hover{
    background:#bbb;
}

</style>

</head>

<body>

<div class="container">

    <div class="card">

        <h2>✏️ Edit Data Dokter</h2>

        <form action="update_dokter.php" method="POST">

            <input
                type="hidden"
                name="id_dokter"
                value="<?= $row['id_dokter']; ?>"
            >

            <label>Nama Dokter</label>

            <input
                type="text"
                name="nama_dokter"
                value="<?= $row['nama_dokter']; ?>"
                required
            >

            <label>Spesialis</label>

            <input
                type="text"
                name="spesialis"
                value="<?= $row['spesialis']; ?>"
                required
            >

            <label>No. Telepon</label>

            <input
                type="text"
                name="no_telp"
                value="<?= $row['no_telp']; ?>"
                required
            >

            <div class="btn-group">

                <a href="dokter.php" class="btn btn-back">
                    ← Kembali
                </a>

                <button type="submit" class="btn btn-update">
                    💾 Update
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>