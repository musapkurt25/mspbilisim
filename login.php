<?php
session_start();
require_once 'baglan.php'; // Veritabanı bağlantısı

// Eğer zaten giriş yapılmışsa direkt admin paneline yönlendir
if (isset($_SESSION['admin_giris'])) {
    header("Location: admin.php");
    exit;
}

$hata = "";

if (isset($_POST['giris'])) {
    $kadi = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre']);

    // Veritabanından kullanıcıyı kontrol et
    $sorgu = $db->prepare("SELECT * FROM kullanicilar WHERE kullanici_adi = :kadi AND sifre = :sifre");
    $sorgu->execute(['kadi' => $kadi, 'sifre' => $sifre]);
    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

    if ($kullanici) {
        $_SESSION['admin_giris'] = true;
        $_SESSION['kullanici_adi'] = $kullanici['kullanici_adi'];
        header("Location: admin.php");
        exit;
    } else {
        $hata = "Kullanıcı adı veya şifre hatalı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MSP Bilişim | Yönetici Girişi</title>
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
        }
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            box-shadow: 0 15px 25px rgba(0,0,0,0.5);
            padding: 40px;
            width: 100%;
            max-width: 420px;
            color: #fff;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #fff;
            padding-left: 45px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            box-shadow: none;
            border: 1px solid #00c6ff;
        }
        .form-control::placeholder {
            color: #ccc;
        }
        .input-group-text {
            background: transparent;
            border: none;
            color: #00c6ff;
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 100;
        }
        .btn-login {
            background: linear-gradient(to right, #00c6ff, #0072ff);
            border: none;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 198, 255, 0.4);
        }
        .forgot-link {
            color: #00c6ff;
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .forgot-link:hover {
            color: #fff;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-laptop-code"></i> MSP Bilişim</h2>
        <p class="text-muted" style="color: #bbb !important;">Yönetim Paneline Hoş Geldiniz</p>
    </div>

    <?php if($hata): ?>
        <div class="alert alert-danger" style="background: rgba(220,53,69,0.8); color: #fff; border:none;">
            <i class="fas fa-exclamation-circle"></i> <?php echo $hata; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4 position-relative">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
            <input type="text" name="kullanici_adi" class="form-control form-control-lg" placeholder="Kullanıcı Adı" required>
        </div>
        <div class="mb-3 position-relative">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" name="sifre" class="form-control form-control-lg" placeholder="Şifre" required>
        </div>
        
        <div class="d-flex justify-content-end mb-4">
            <a href="sifremi-unuttum.php" class="forgot-link">Şifremi Unuttum?</a>
        </div>

        <button type="submit" name="giris" class="btn btn-login btn-lg w-100">Giriş Yap <i class="fas fa-arrow-right ms-2"></i></button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>