<?php
session_start();

// Validasi input kosong
if(empty($_POST['username']) || empty($_POST['password'])){
    echo "<script>alert('Username dan Password belum diisi')</script>";
    echo "<meta http-equiv='refresh' content='1;url=login.php'>";
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

// Cek login (username dan password sesuai)
if($username === "admin" && $password === "admin123"){
    $_SESSION['login'] = 1;
    $_SESSION['username'] = $username;
    header('Location: index.php');
    exit;
} else {
    echo "<script>alert('Login Gagal, Silahkan Coba Lagi')</script>";
    echo "<meta http-equiv='refresh' content='1;url=login.php'>";
    exit;
}
?>
