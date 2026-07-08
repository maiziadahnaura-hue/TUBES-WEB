<?php
session_start();
include "../config/database.php";

if($_SESSION['role'] != "pasien"){
    die("Akses ditolak");
}

$user_id = $_SESSION['id'];

// cari id pasien
$pasien = mysqli_query($conn,"SELECT * FROM pasien WHERE user_id='$user_id'");
$p = mysqli_fetch_assoc($pasien);

$id_pasien = $p['id_pasien'];

$data = mysqli_query($conn,"
SELECT p.*
FROM pemeriksaan p
WHERE p.pasien_id='$id_pasien'
ORDER BY p.id_periksa DESC
");
?>

<h2>Riwayat Pemeriksaan</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Tanggal</th>
    <th>Keluhan</th>
    <th>Diagnosa</th>
    <th>Resep</th>
</tr>

<?php while($r = mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $r['tanggal']; ?></td>
    <td><?= $r['keluhan']; ?></td>
    <td><?= $r['diagnosa']; ?></td>
    <td><?= $r['resep']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php">Kembali</a>