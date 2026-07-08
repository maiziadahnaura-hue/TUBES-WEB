<?php
session_start();
include "../config/database.php";

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

// Cari user berdasarkan username
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($query) > 0){

    $user = mysqli_fetch_assoc($query);

    // Cek password
    if($password == $user['password']){

        $_SESSION['login']    = true;
        $_SESSION['id']       = $user['id'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        // Redirect sesuai role
        if($user['role'] == "admin"){

            header("Location: ../admin/dashboard.php");

        }elseif($user['role'] == "dokter"){

            header("Location: ../dokter/dashboard.php");

        }elseif($user['role'] == "apoteker"){

            header("Location: ../apoteker/dashboard.php");

        }elseif($user['role'] == "pasien"){

            header("Location: ../pasien/dashboard.php");

        }else{

            session_destroy();

            echo "<script>
                alert('Role tidak dikenali!');
                window.location='login.php';
            </script>";

        }

        exit;

    }else{

        echo "<script>
            alert('Password salah!');
            window.location='login.php';
        </script>";

    }

}else{

    echo "<script>
        alert('Username tidak ditemukan!');
        window.location='login.php';
    </script>";

}
?>