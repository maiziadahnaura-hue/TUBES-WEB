<?php
session_start();

if(isset($_SESSION['login'])){

    if($_SESSION['role']=="admin"){
        header("Location: ../admin/dashboard.php");
    }elseif($_SESSION['role']=="dokter"){
        header("Location: ../dokter/dashboard.php");
    }else{
        header("Location: ../pasien/dashboard.php");
    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Login RS IMUT</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#F8F5F0; /* krem muda */
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-box{
    width:400px;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
    border-top:6px solid #6F4E37; /* aksen coklat */
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#6F4E37;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
    outline:none;
}

input:focus{
    border-color:#6F4E37;
    box-shadow:0 0 5px rgba(111,78,55,.3);
}

button{
    width:100%;
    padding:12px;
    background:#6F4E37;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#8B5E3C;
}

p{
    text-align:center;
    margin-top:15px;
    color:#555;
}

a{
    text-decoration:none;
    color:#6F4E37;
    font-weight:bold;
}

a:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<div class="login-box">

<h2>LOGIN RS IMUT MEDIKA</h2>

<form action="login_process.php" method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button type="submit">

LOGIN

</button>

</form>

<p>

Belum punya akun?

<a href="register.php">

Daftar

</a>

</p>

</div>

</body>

</html>