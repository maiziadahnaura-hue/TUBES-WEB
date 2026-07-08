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

$id = $_POST['id'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];

if($password==""){

    mysqli_query($conn,"
    UPDATE users
    SET
    nama='$nama',
    username='$username'
    WHERE id='$id'
    ");

}else{

    mysqli_query($conn,"
    UPDATE users
    SET
    nama='$nama',
    username='$username',
    password='$password'
    WHERE id='$id'
    ");

}

header("Location: apoteker.php");
exit;
?>