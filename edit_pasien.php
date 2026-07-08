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

$data = mysqli_query($conn,"SELECT * FROM pasien WHERE id_pasien='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pasien</title>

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
    text-align:center;
    color:#6F4E37;
    margin-bottom:25px;
}

/* Label */

label{
    display:block;
    margin-bottom:8px;
    color:#555;
    font-weight:bold;
}

/* Input & Select */

input,
select{
    width:100%;
    padding:12px;
    margin-bottom:18px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:15px;
}

input:focus,
select:focus{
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
    text-decoration:none;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
    font-size:15px;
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

        <h2>🧑‍🤝‍🧑 Edit Data Pasien</h2>

        <form action="update_pasien.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?= $row['id_pasien']; ?>"
            >

            <label>NIK</label>
            <input
                type="text"
                name="nik"
                value="<?= $row['nik']; ?>"
                required
            >

            <label>Nama Pasien</label>
            <input
                type="text"
                name="nama"
                value="<?= $row['nama']; ?>"
                required
            >

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>

                <option value="Laki-laki"
                    <?= $row['jenis_kelamin']=="Laki-laki" ? "selected" : ""; ?>>
                    Laki-laki
                </option>

                <option value="Perempuan"
                    <?= $row['jenis_kelamin']=="Perempuan" ? "selected" : ""; ?>>
                    Perempuan
                </option>

            </select>

            <label>No. HP</label>
            <input
                type="text"
                name="no_hp"
                value="<?= $row['no_hp']; ?>"
                required
            >

            <div class="btn-group">

                <a href="pasien.php" class="btn btn-back">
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