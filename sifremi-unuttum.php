<?php
session_start();
require_once 'baglan.php';

// PHPMailer Sınıflarını Dahil Ediyoruz (Composer kullanıyorsan vendor/autoload.php yeterlidir)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Eğer manuel indirdiysen bu yolları açmalısın:
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$mesaj = "";
$hata = "";

if (isset($_POST['kod_gonder'])) {
    $eposta = trim($_POST['eposta']);

    // E-posta veritabanında var mı kontrol et
    $sorgu = $db->prepare("SELECT * FROM kullanicilar WHERE eposta = ?");
    $sorgu->execute([$eposta]);
    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

    if ($kullanici) {
        // 6 haneli rastgele kod üret
        $kod = rand(100000, 999999);

        // Kodu veritabanına kaydet
        $guncelle = $db->prepare("UPDATE kullanicilar SET sifirlama_kodu = ? WHERE eposta = ?");
        $guncelle->execute([$kod, $eposta]);

        // PHPMailer ile Mail Gönderimi
        $mail = new PHPMailer(true);
        try {
            // Sunucu Ayarları
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'mspbilisim@gmail.com'; // Kendi Gmail adresin
            $mail->Password   = 'hgpb iyqz dsax fclq'; // Google'dan aldığın uygulama şifresi
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            // Alıcı ve Gönderici
            $mail->setFrom('mspbilisim@gmail.com', 'MSP Bilişim Güvenlik');
            $mail->addAddress($eposta);

            // İçerik
            $mail->isHTML(true);
            $mail->Subject = 'MSP Bilişim | Şifre Sıfırlama Doğrulama Kodu';
            $mail->Body    = "<h3>Merhaba,</h3><p>Yönetim paneli şifrenizi sıfırlamak için talepte bulundunuz.</p><p>Onay kodunuz: <b style='font-size:20px; color:#00c6ff;'>$kod</b></p><p>Bu kodu şifre sıfırlama ekranına giriniz.</p>";

            $mail->send();
            
            // Kod gönderildikten sonra e-postayı oturumda saklayıp kod onay sayfasına yönlendirelim
            $_SESSION['reset_eposta'] = $eposta;
            header("Location: sifre-sifirla.php");
            exit;

        } catch (Exception $e) {
            $hata = "E-posta gönderilemedi. Hata: {$mail->ErrorInfo}";
        }

    } else {
        $hata = "Bu e-posta adresine kayıtlı bir yönetici bulunamadı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MSP Bilişim | Şifremi Unuttum</title>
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
        .form-control::placeholder { color: #ccc; }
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
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h3 class="fw-bold"><i class="fas fa-key"></i> Şifremi Unuttum</h3>
        <p class="text-muted" style="color: #bbb !important;">Kayıtlı e-posta adresinizi girin</p>
    </div>

    <?php if($hata): ?>
        <div class="alert alert-danger" style="background: rgba(220,53,69,0.8); color: #fff; border:none;">
            <?php echo $hata; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4 position-relative">
            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            <input type="email" name="eposta" class="form-control form-control-lg" placeholder="Yönetici E-Posta Adresi" required>
        </div>

        <button type="submit" name="kod_gonder" class="btn btn-login btn-lg w-100">Doğrulama Kodu Gönder</button>
        
        <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none" style="color: #00c6ff; font-size: 0.9rem;"><i class="fas fa-arrow-left me-1"></i> Giriş Ekranına Dön</a>
        </div>
    </form>
</div>

</body>
</html>