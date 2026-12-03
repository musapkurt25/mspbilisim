<?php
$host = "sql201.infinityfree.com";
$kullanici = "if0_42905193";
$sifre = "6eO3DfMng1ws";
$veritabani = "if0_42905193_msp_bilisim";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $dsn = "mysql:host=$host;dbname=$veritabani;charset=utf8";
    $pdo = new PDO($dsn, $kullanici, $sifre, $options);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>