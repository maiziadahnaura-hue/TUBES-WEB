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

$data = mysqli_query($conn,"SELECT * FROM dokter ORDER BY id_dokter DESC");
$jumlah_dokter = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Dokter</title>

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
    text-align:center;
    color:white;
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

/* Header */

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
    margin-top:5px;
    color:#777;
}

/* Statistik */

.stats{
    display:flex;
    margin-bottom:20px;
}

.stat-card{
    width:220px;
    background:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    border-top:5px solid #6F4E37;
}

.stat-card .icon{
    font-size:45px;
}

.stat-card h2{
    margin:10px 0;
    color:#6F4E37;
    font-size:35px;
}

/* Tombol */

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn{
    background:#6F4E37;
    color:white;
    padding:10px 18px;
    text-decoration:none;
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
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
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

/* Tombol aksi */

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

/* Footer */

.footer{
    margin-top:30px;
    text-align:center;
    color:#777;
    font-size:14px;
}

</style>

</head>

<body>

<div class="sidebar">

    <h2>🏥 RS IMUT</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="pasien.php">🧑‍🤝‍🧑 Data Pasien</a>
    <a href="dokter.php">👨‍⚕️ Data Dokter</a>
    <a href="../auth/logout.php">🚪 Logout</a>

</div>

<div class="content">

    <div class="header">
        <h1>👨‍⚕️ Data Dokter</h1>
        <p>Kelola seluruh data dokter yang terdaftar pada sistem rumah sakit.</p>
    </div>

    <div class="stats">

        <div class="stat-card">
            <div class="icon">👨‍⚕️</div>
            <h2><?= $jumlah_dokter; ?></h2>
            <p>Total Dokter</p>
        </div>

    </div>

    <div class="top-bar">

        <h2 style="color:#6F4E37;">Daftar Dokter</h2>

        <a href="tambah_dokter.php" class="btn">
            + Tambah Dokter
        </a>

    </div>

    <table>

        <tr>
            <th>No</th>
            <th>Nama Dokter</th>
            <th>Spesialis</th>
            <th>No. Telepon</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no=1;
        while($row=mysqli_fetch_assoc($data)){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $row['nama_dokter']; ?></td>

            <td><?= $row['spesialis']; ?></td>

            <td><?= $row['no_telp']; ?></td>

            <td>

                <a class="edit"
                   href="edit_dokter.php?id=<?= $row['id_dokter']; ?>">
                   ✏ Edit
                </a>

                |

                <a class="hapus"
                   href="hapus_dokter.php?id=<?= $row['id_dokter']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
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