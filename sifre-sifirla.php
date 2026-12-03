<?php
session_start();
require_once 'baglan.php';

if (!isset($_SESSION['reset_eposta'])) {
    header("Location: sifremi-unuttum.php");
    exit;
}

$hata = "";
$basari = "";

if (isset($_POST['sifre_guncelle'])) {
    $girilen_kod = trim($_POST['kod']);
    $yeni_sifre = trim($_POST['yeni_sifre']);
    $eposta = $_SESSION['reset_eposta'];

    // Veritabanındaki kod ile eşleşiyor mu kontrol et
    $sorgu = $db->prepare("SELECT * FROM kullanicilar WHERE eposta = ? AND sifirlama_kodu = ?");
    $sorgu->execute([$eposta, $girilen_kod]);
    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

    if ($kullanici) {
        // Şifreyi güncelle ve kodu sıfırla (temizle)
        $guncelle = $db->prepare("UPDATE kullanicilar SET sifre = ?, sifirlama_kodu = NULL WHERE eposta = ?");
        $guncelle->execute([$yeni_sifre, $eposta]);

        unset($_SESSION['reset_eposta']);
        $basari = "Şifreniz başarıyla değiştirildi! Giriş sayfasına yönlendiriliyorsunuz...";
        header("refresh:2;url=login.php");
    } else {
        $hata = "Girdiğiniz doğrulama kodu hatalı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>MSP Bilişim | Yeni Şifre Belirle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #fff;
        }
        .form-control:focus { background: rgba(255, 255, 255, 0.2); color: #fff; box-shadow: none; border: 1px solid #00c6ff; }
        .btn-login { background: linear-gradient(to right, #00c6ff, #0072ff); border: none; color: white; font-weight: bold; }
    </style>
</head>
<body>
<div class="login-card">
    <h3 class="fw-bold text-center mb-4"><i class="fas.fa-shield-alt"></i> Kod Doğrulama</h3>
    
    <?php if($hata) echo "<div class='alert alert-danger'>$hata</div>"; ?>
    <?php if($basari) echo "<div class='alert alert-success'>$basari</div>"; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">E-postanıza Gelen 6 Haneli Kod</label>
            <input type="text" name="kod" class="form-control form-control-lg text-center fw-bold" placeholder="123456" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Yeni Şifreniz</label>
            <input type="password" name="yeni_sifre" class="form-control form-control-lg" placeholder="Yeni Şifre" required>
        </div>
        <button type="submit" name="sifre_guncelle" class="btn btn-login btn-lg w-100">Şifreyi Güncelle</button>
    </form>
</div>
</body>
</html>