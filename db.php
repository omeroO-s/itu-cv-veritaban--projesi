<?php
$host = "localhost";
$user = "root"; // Lokal sunucu (XAMPP/WampServer vb.) varsayılan kullanıcı adı
$pass = "";     // Varsayılan şifre genelde boştur
$db   = "omer_sami_cv";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    // Hata modunu aktifleştirelim ki bir sorun olursa siber güvenlikçi gibi logları görebilelim :)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>