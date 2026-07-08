<?php
session_start();
include "../config/database.php";

if($_SESSION['role']!="dokter"){
    die("Akses ditolak");
}

$id_pasien = $_POST['id_pasien'];
$keluhan = $_POST['keluhan'];
$diagnosa = $_POST['diagnosa'];
$resep = $_POST['resep'];
$tanggal = $_POST['tanggal'];

$user_id = $_SESSION['id'];

// cari id dokter berdasarkan user_id
$dokter = mysqli_query($conn,"SELECT * FROM dokter WHERE user_id='$user_id'");
$data = mysqli_fetch_assoc($dokter);

$id_dokter = $data['id_dokter'];

mysqli_query($conn,"
INSERT INTO pemeriksaan
(id_pasien,id_dokter,keluhan,diagnosa,resep,tanggal)
VALUES
('$id_pasien','$id_dokter','$keluhan','$diagnosa','$resep','$tanggal')
");

header("Location: riwayat.php");
exit;
?>