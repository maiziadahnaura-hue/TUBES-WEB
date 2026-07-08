<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_rs";

$conn = mysqli_connect("localhost", "root", "", "db_rs");

if (!$conn) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}
?>