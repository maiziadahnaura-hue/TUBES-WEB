<?php

include "../config/database.php";

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

// cek username
$cek = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($cek) > 0){
    echo "<script>
    alert('Username sudah dipakai');
    window.location='register.php';
    </script>";
    exit;
}

$query = mysqli_query($conn,"
INSERT INTO users(nama,username,password,role)
VALUES('$nama','$username','$password','$role')
");

if($query){
    echo "<script>
    alert('Register berhasil, silakan login');
    window.location='login.php';
    </script>";
}else{
    echo "<script>
    alert('Register gagal');
    window.location='register.php';
    </script>";
}

?>