<?php

session_start();
include "../config/database.php";

if($_SESSION['role']!="apoteker"){
    die("Akses ditolak");
}

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM obat WHERE id_obat='$id'");

header("Location: obat.php");
exit;

?>