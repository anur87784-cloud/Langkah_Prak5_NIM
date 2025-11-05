<?php
    // Buat cookie bernama "user" yang berlaku 5 detik dari sekarang
    $batas = time() + 5;
    setcookie("user", "admin", $batas);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cookies</title>
    <meta charset="utf-8">
</head>
<body>
    <?php
        // Cek apakah cookie masih aktif atau sudah kadaluarsa
        if(isset($_COOKIE["user"])){
            echo "Selamat Datang " . htmlspecialchars($_COOKIE["user"]) . ", Cookie telah dibuat dan akan berakhir setelah 5 detik.";
        } else {
            echo "Cookie telah berakhir.";
        }
    ?>
</body>
</html>
