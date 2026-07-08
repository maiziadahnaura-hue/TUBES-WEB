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

mysqli_query($conn,"DELETE FROM users WHERE id='$id' AND role='apoteker'");

header("Location: apoteker.php");
exit;
?>