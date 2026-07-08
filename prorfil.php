<?php
session_start();
include "../config/database.php";

if($_SESSION['role'] != "pasien"){
    die("Akses ditolak");
}

$user_id = $_SESSION['id'];

$data = mysqli_query($conn,"SELECT * FROM pasien WHERE user_id='$user_id'");
$p = mysqli_fetch_assoc($data);
?>

<h2>Profil Pasien</h2>

<p>Nama: <?= $p['nama']; ?></p>
<p>NIK: <?= $p['nik']; ?></p>
<p>No HP: <?= $p['no_hp']; ?></p>
<p>Alamat: <?= $p['alamat']; ?></p>

<br>
<a href="dashboard.php">Kembali</a>