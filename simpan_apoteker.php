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

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$role = "apoteker";

// Cek username sudah digunakan atau belum
$cek = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($cek) > 0){

    echo "<script>
    alert('Username sudah digunakan!');
    window.location='tambah_apoteker.php';
    </script>";
    exit;

}

mysqli_query($conn,"
INSERT INTO users(nama,username,password,role)
VALUES('$nama','$username','$password','$role')
");

header("Location: apoteker.php");
exit;
?>