<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register RS Grin Medika</title>

<style>
body{
    font-family:Arial, sans-serif;
    background:#F8F5F0; /* krem muda */
}

.box{
    width:400px;
    margin:60px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
    border-top:6px solid #6F4E37; /* aksen coklat */
}

h2{
    text-align:center;
    color:#6F4E37;
}

input,
select{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
    outline:none;
}

input:focus,
select:focus{
    border-color:#6F4E37;
    box-shadow:0 0 5px rgba(111,78,55,.3);
}

button{
    width:100%;
    padding:10px;
    background:#6F4E37;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#8B5E3C;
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

<div class="box">

<h2>REGISTER</h2>

<form action="register_process.php" method="POST">

<input type="text" name="nama" placeholder="Nama" required>
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<select name="role" required>
    <option value="">-- Pilih Role --</option>
    <option value="admin">Admin</option>
    <option value="dokter">Dokter</option>
    <option value="pasien">Apoteker</option>
</select>

<button type="submit">DAFTAR</button>

</form>

<p style="text-align:center;margin-top:10px;">
Sudah punya akun? <a href="login.php">Login</a>
</p>

</div>

</body>
</html>