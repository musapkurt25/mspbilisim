<?php
session_start();
require_once 'baglan.php';
// --- GİRİŞ KONTROLÜ ---
if (isset($_POST['giris'])) {
    $kadi = htmlspecialchars(trim($_POST['kullanici_adi']));
    $sifre = htmlspecialchars(trim($_POST['sifre']));
    $kullaniciSor = $pdo->prepare("SELECT * FROM kullanicilar WHERE kullanici_adi = ? AND sifre = ?");
    $kullaniciSor->execute([$kadi, $sifre]);
    
    if ($kullaniciSor->rowCount() > 0) {
        $_SESSION['admin_giris'] = $kadi;
        header("Location: admin.php");
        exit;
    } else {
        $hata = "Hatalı kullanıcı adı veya şifre!";
    }
}
if (isset($_GET['cikis'])) {
    session_destroy();
    // login.php yerine admin.php sayfasına yönlendirilmeli
    header("Location: admin.php"); 
    exit;
}
// Oturum yoksa Giriş Ekranını Göster
if (!isset($_SESSION['admin_giris'])) {
    $ayarSor = $pdo->prepare("SELECT site_baslik FROM ayarlar WHERE id = 1");
    $ayarSor->execute();
    $ayar = $ayarSor->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş | <?= htmlspecialchars($ayar['site_baslik'] ?? 'Yönetim Paneli') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { 
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0;
        }
        .login-card { 
            background: rgba(30, 41, 59, 0.7); 
            backdrop-filter: blur(16px);
            padding: 3rem 2.5rem; 
            border-radius: 24px; 
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); 
            width: 100%; 
            max-width: 420px; 
            border: 1px solid rgba(255,255,255,0.08); 
        }
        .icon-box {
            width: 70px;
            height: 70px;
            background: rgba(59, 130, 246, 0.15);
            color: #3b82f6;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem auto;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
        .form-control { 
            background: rgba(15, 23, 42, 0.8); 
            border: 1px solid rgba(255,255,255,0.1); 
            color: #fff; 
            padding: 12px 16px; 
            border-radius: 12px;
        }
        .form-control:focus { 
            background: #0f172a; 
            color: #fff; 
            border-color: #3b82f6; 
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2); 
        }
        .btn-login { 
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); 
            color: #fff; 
            padding: 12px; 
            font-weight: 600; 
            width: 100%; 
            border-radius: 12px; 
            border: none; 
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
        }
        .btn-login:hover { 
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(59, 130, 246, 0.5);
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="icon-box">
            <i class="fas fa-shield-halved"></i>
        </div>
        <h4 class="text-white text-center mb-1 fw-bold">Yönetici Girişi</h4>
        <p class="text-muted text-center small mb-4">MSP Yönetim Paneline Hoş Geldiniz</p>
        
        <?php if(isset($hata)): ?>
            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger rounded-3 p-3 small mb-4">
                <i class="fas fa-exclamation-circle me-2"></i><?= $hata ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label text-slate-300 text-white-50 small fw-medium">Kullanıcı Adı</label>
                <div class="input-group">
                    <input type="text" name="kullanici_adi" class="form-control" placeholder="Kullanıcı adınız" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label text-white-50 small fw-medium">Şifre</label>
                <input type="password" name="sifre" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" name="giris" class="btn-login">Panele Giriş Yap</button>
        </form>
    </div>
</body>
</html>
<?php
    exit;
}
// --- YÖNETİM PANELİ İŞLEMLERİ ---
// 1. Ayarları Güncelleme
if (isset($_POST['ayarlari_kaydet'])) {
    $baslik = htmlspecialchars($_POST['site_baslik']);
    $telefon = htmlspecialchars($_POST['telefon']);
    $eposta = htmlspecialchars($_POST['eposta']);
    $instagram = htmlspecialchars($_POST['instagram_url']);
    $whatsapp = htmlspecialchars($_POST['whatsapp_no']);
    $guncelle = $pdo->prepare("UPDATE ayarlar SET site_baslik=?, telefon=?, eposta=?, instagram_url=?, whatsapp_no=? WHERE id=1");
    $guncelle->execute([$baslik, $telefon, $eposta, $instagram, $whatsapp]);
    if (isset($_FILES['logo_url']) && $_FILES['logo_url']['error'] == 0) {
        $logo_ad = 'logo_' . time() . '.' . pathinfo($_FILES['logo_url']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($_FILES['logo_url']['tmp_name'], 'uploads/' . $logo_ad);
        $pdo->query("UPDATE ayarlar SET logo_url='uploads/$logo_ad' WHERE id=1");
    }
    if (isset($_FILES['favicon_url']) && $_FILES['favicon_url']['error'] == 0) {
        $fav_ad = 'favicon_' . time() . '.' . pathinfo($_FILES['favicon_url']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($_FILES['favicon_url']['tmp_name'], 'uploads/' . $fav_ad);
        $pdo->query("UPDATE ayarlar SET favicon_url='uploads/$fav_ad' WHERE id=1");
    }
    header("Location: admin.php?durum=ayar_guncellendi");
    exit;
}
// 2. Proje Ekleme
if (isset($_POST['proje_ekle'])) {
    $adi = htmlspecialchars($_POST['proje_adi']);
    $kategori = htmlspecialchars($_POST['proje_kategori']);
    $link = htmlspecialchars($_POST['proje_link']);
    $aciklama = htmlspecialchars($_POST['proje_aciklamasi']);
    
    $kapak_yolu = "";
    if (isset($_FILES['proje_resim']) && $_FILES['proje_resim']['error'] == 0) {
        $kapak_yolu = 'uploads/kapak_' . time() . '.' . pathinfo($_FILES['proje_resim']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($_FILES['proje_resim']['tmp_name'], $kapak_yolu);
    }
    $galeri_yollari = [];
    if (isset($_FILES['proje_galeri'])) {
        foreach ($_FILES['proje_galeri']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['proje_galeri']['error'][$key] == 0) {
                $yeni_ad = 'galeri_' . time() . '_' . $key . '.' . pathinfo($_FILES['proje_galeri']['name'][$key], PATHINFO_EXTENSION);
                $hedef = 'uploads/' . $yeni_ad;
                if (move_uploaded_file($tmp_name, $hedef)) {
                    $galeri_yollari[] = $hedef;
                }
            }
        }
    }
    $galeri_json = json_encode($galeri_yollari);
    $sorgu = $pdo->prepare("INSERT INTO projeler (proje_adi, proje_kategorisi, proje_link, proje_resim, proje_galeri, proje_aciklamasi) VALUES (?, ?, ?, ?, ?, ?)");
    $sorgu->execute([$adi, $kategori, $link, $kapak_yolu, $galeri_json, $aciklama]);
    header("Location: admin.php?durum=proje_eklendi");
    exit;
}
// 3. Proje Düzenleme
if (isset($_POST['proje_duzenle'])) {
    $id = intval($_POST['proje_id']);
    $adi = htmlspecialchars($_POST['proje_adi']);
    $kategori = htmlspecialchars($_POST['proje_kategori']);
    $link = htmlspecialchars($_POST['proje_link']);
    $aciklama = htmlspecialchars($_POST['proje_aciklamasi']);
    
    $mevcutSor = $pdo->prepare("SELECT proje_resim, proje_galeri FROM projeler WHERE id = ?");
    $mevcutSor->execute([$id]);
    $mevcut = $mevcutSor->fetch(PDO::FETCH_ASSOC);
    $kapak_yolu = $mevcut['proje_resim'];
    
    if (isset($_FILES['proje_resim']) && $_FILES['proje_resim']['error'] == 0) {
        if (!empty($kapak_yolu) && file_exists($kapak_yolu)) {
            unlink($kapak_yolu);
        }
        $kapak_yolu = 'uploads/kapak_' . time() . '.' . pathinfo($_FILES['proje_resim']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($_FILES['proje_resim']['tmp_name'], $kapak_yolu);
    }
    
    $galeri_yollari = !empty($mevcut['proje_galeri']) ? json_decode($mevcut['proje_galeri'], true) : [];
    if (!is_array($galeri_yollari)) $galeri_yollari = [];
    if (isset($_FILES['proje_galeri']) && !empty($_FILES['proje_galeri']['name'][0])) {
        foreach ($_FILES['proje_galeri']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['proje_galeri']['error'][$key] == 0) {
                $yeni_ad = 'galeri_' . time() . '_' . $key . '.' . pathinfo($_FILES['proje_galeri']['name'][$key], PATHINFO_EXTENSION);
                $hedef = 'uploads/' . $yeni_ad;
                if (move_uploaded_file($tmp_name, $hedef)) {
                    $galeri_yollari[] = $hedef;
                }
            }
        }
    }
    $galeri_json = json_encode($galeri_yollari);
    $guncelle = $pdo->prepare("UPDATE projeler SET proje_adi=?, proje_kategorisi=?, proje_link=?, proje_resim=?, proje_galeri=?, proje_aciklamasi=? WHERE id=?");
    $guncelle->execute([$adi, $kategori, $link, $kapak_yolu, $galeri_json, $aciklama, $id]);
    
    header("Location: admin.php?durum=proje_guncellendi");
    exit;
}
// 4. Proje Silme
if (isset($_GET['sil_id'])) {
    $sil_id = intval($_GET['sil_id']);
    $resimSor = $pdo->prepare("SELECT proje_resim, proje_galeri FROM projeler WHERE id = ?");
    $resimSor->execute([$sil_id]);
    $resimCek = $resimSor->fetch(PDO::FETCH_ASSOC);
    if (!empty($resimCek['proje_resim']) && file_exists($resimCek['proje_resim'])) {
        unlink($resimCek['proje_resim']);
    }
    if (!empty($resimCek['proje_galeri'])) {
        $galeri = json_decode($resimCek['proje_galeri'], true);
        if(is_array($galeri)) {
            foreach($galeri as $g_resim) {
                if(file_exists($g_resim)) unlink($g_resim);
            }
        }
    }
    $pdo->prepare("DELETE FROM projeler WHERE id = ?")->execute([$sil_id]);
    header("Location: admin.php?durum=silindi");
    exit;
}
$ayarSor = $pdo->prepare("SELECT * FROM ayarlar WHERE id = 1");
$ayarSor->execute();
$ayar = $ayarSor->fetch(PDO::FETCH_ASSOC);
$projeler = $pdo->query("SELECT * FROM projeler ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MSP Panel | Yönetim Konsolu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { 
            --sidebar-bg: #0f172a; 
            --sidebar-hover: #1e293b; 
            --primary-color: #3b82f6;
            --primary-dark: #2563eb;
            --body-bg: #f8fafc;
        }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--body-bg); color: #334155; overflow-x: hidden; }
        
        /* Sidebar Styling */
        .sidebar { 
            width: 280px; 
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); 
            min-height: 100vh; 
            color: #fff; 
            padding: 2rem 1.25rem; 
            position: fixed; 
            top: 0;
            left: 0;
            transition: all 0.3s ease; 
            display: flex; 
            flex-direction: column; 
            z-index: 1040; 
            box-shadow: 4px 0 24px rgba(0,0,0,0.06);
        }
        .sidebar-brand { 
            font-size: 1.35rem; 
            font-weight: 800; 
            color: #fff; 
            letter-spacing: 0.5px; 
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2.5rem;
            padding: 0 0.5rem;
        }
        .sidebar-brand i {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav-pills { width: 100%; padding-left: 0; gap: 6px; }
        .nav-pills .nav-item { width: 100%; }
        .nav-pills .nav-link { 
            color: #94a3b8; 
            border-radius: 12px; 
            padding: 12px 18px; 
            font-weight: 500; 
            transition: all 0.25s ease; 
            width: 100%; 
            display: flex; 
            align-items: center; 
            background: transparent; 
            border: none; 
        }
        .nav-pills .nav-link:hover { background-color: rgba(255, 255, 255, 0.05); color: #f8fafc; }
        .nav-pills .nav-link.active { 
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); 
            color: #fff; 
            box-shadow: 0 8px 16px -4px rgba(59, 130, 246, 0.5); 
        }
        .nav-pills .nav-link i { width: 24px; font-size: 1.15rem; margin-right: 10px; }
        
        .sidebar-footer { margin-top: auto; padding-top: 1.5rem; width: 100%; }
        .btn-logout { 
            background: rgba(239, 68, 68, 0.1); 
            color: #ef4444; 
            border: 1px solid rgba(239, 68, 68, 0.2); 
            width: 100%; 
            padding: 12px; 
            font-weight: 600; 
            border-radius: 12px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            transition: all 0.3s ease; 
            text-decoration: none;
        }
        .btn-logout:hover { background: #ef4444; color: #fff; transform: translateY(-2px); }
        
        /* Main Layout */
        .main-content { margin-left: 280px; width: calc(100% - 280px); padding: 2.5rem; min-height: 100vh; transition: all 0.3s ease; }
        
        .top-header { 
            background: #fff; 
            padding: 1rem 2rem; 
            border-radius: 18px; 
            box-shadow: 0 4px 20px -2px rgba(0,0,0,0.03); 
            margin-bottom: 2.5rem; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border: 1px solid #f1f5f9;
        }
        
        /* Glass & Standard Cards */
        .glass-card { 
            background: #ffffff; 
            border-radius: 20px; 
            border: 1px solid #f1f5f9; 
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.04); 
            padding: 2rem; 
            height: 100%; 
        }
        
        /* Form Styling */
        .form-label { font-weight: 600; color: #475569; font-size: 0.9rem; margin-bottom: 0.5rem; }
        .form-control, .form-select { 
            border: 1px solid #e2e8f0; 
            border-radius: 12px; 
            padding: 11px 16px; 
            font-size: 0.95rem;
            color: #1e293b;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }
        .form-control:focus, .form-select:focus { 
            background-color: #fff;
            border-color: var(--primary-color); 
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12); 
            outline: none; 
        }
        
        /* Custom Buttons */
        .btn-custom { 
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); 
            color: white; 
            border-radius: 12px; 
            padding: 12px 24px; 
            font-weight: 600; 
            border: none; 
            transition: all 0.3s ease; 
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        .btn-custom:hover { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4); }
        
        .preview-img { width: 50px; height: 50px; object-fit: contain; border-radius: 10px; background: #f8fafc; padding: 4px; border: 1px solid #e2e8f0; }
        /* Tables */
        .table { --bs-table-bg: transparent; }
        .table thead th { font-weight: 600; color: #64748b; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #f1f5f9; padding-bottom: 1rem; }
        .table tbody td { padding: 1.2rem 0.75rem; color: #334155; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; width: 100%; padding: 1.5rem; }
        }
    </style>
</head>
<body>
<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-cubes fs-3"></i>
        <span>MSP BİLİŞİM</span>
    </div>
    
    <ul class="nav nav-pills flex-column mb-auto" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#panel-dashboard">
                <i class="fas fa-chart-pie"></i> Genel Bakış
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#panel-ayarlar">
                <i class="fas fa-sliders"></i> Site Ayarları
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#panel-projeler">
                <i class="fas fa-layer-group"></i> Proje Yönetimi
            </button>
        </li>
    </ul>
    <div class="sidebar-footer">
        <a href="admin.php?cikis=1" class="btn-logout">
            <i class="fas fa-arrow-right-from-bracket me-2"></i> Güvenli Çıkış
        </a>
    </div>
</div>
<!-- MAIN CONTENT -->
<div class="main-content">
    
    <!-- TOP HEADER -->
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <h5 class="mb-0 fw-bold text-slate-800">Yönetim Konsolu</h5>
                <small class="text-muted">Hoş geldiniz, panelinizi buradan yönetebilirsiniz.</small>
            </div>
        </div>
        
        <div class="d-flex align-items-center gap-3">
            <!-- SİTEYİ GÖSTER BUTONU -->
            <a href="index.php" target="_blank" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold">
                <i class="fas fa-globe me-1"></i> Siteyi Göster
            </a>
            
            <div class="rounded-circle bg-primary bg-gradient text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; font-weight: 700;">
                <?= strtoupper(substr($_SESSION['admin_giris'], 0, 1)) ?>
            </div>
            <div>
                <span class="fw-semibold d-block leading-tight text-slate-800"><?= htmlspecialchars($_SESSION['admin_giris']) ?></span>
                <span class="badge bg-success-subtle text-success border border-success-subtle small">Sistem Yöneticisi</span>
            </div>
        </div>
    </div>
    <!-- TAB CONTENT -->
    <div class="tab-content">
        
        <!-- DASHBOARD TAB -->
        <div class="tab-pane fade show active" id="panel-dashboard">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 fw-medium">Aktif Portfolyo</p>
                                <h1 class="display-5 fw-bold mb-0"><?= count($projeler) ?></h1>
                            </div>
                            <div class="p-3 bg-white bg-opacity-10 rounded-4">
                                <i class="fas fa-briefcase fs-1"></i>
                            </div>
                        </div>
                        <small class="mt-3 d-block text-white-50"><i class="fas fa-check-circle me-1"></i> Yayındaki toplam projeniz</small>
                    </div>
                </div>
                
                <div class="col-md-8">
                    <div class="glass-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="p-2 bg-primary-subtle text-primary rounded-3">
                                <i class="fas fa-circle-info fs-4"></i>
                            </div>
                            <h5 class="fw-bold mb-0">MSP Bilişim Sistem Durumu</h5>
                        </div>
                        <p class="text-secondary leading-relaxed mb-0">
                            Yönetim paneliniz üzerinden genel site başlığı, e-posta, telefon ve sosyal medya hesapları gibi iletişim verilerinizi güncelleyebilir; portfolyonuza yeni projeler ekleyip mevcut projelerinizi düzenleyebilirsiniz.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- SİTE AYARLARI TAB -->
        <div class="tab-pane fade" id="panel-ayarlar">
            <div class="glass-card">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                    <h5 class="fw-bold mb-0"><i class="fas fa-sliders text-primary me-2"></i> Genel Site Ayarları</h5>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Site Başlığı (Title)</label>
                            <input type="text" name="site_baslik" class="form-control" value="<?= htmlspecialchars($ayar['site_baslik'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">E-Posta Adresi</label>
                            <input type="email" name="eposta" class="form-control" value="<?= htmlspecialchars($ayar['eposta'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Telefon Numarası</label>
                            <input type="text" name="telefon" class="form-control" value="<?= htmlspecialchars($ayar['telefon'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">WhatsApp Numarası</label>
                            <input type="text" name="whatsapp_no" class="form-control" value="<?= htmlspecialchars($ayar['whatsapp_no'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Instagram Profil URL</label>
                            <input type="text" name="instagram_url" class="form-control" value="<?= htmlspecialchars($ayar['instagram_url'] ?? '') ?>">
                        </div>
                        
                        <div class="col-md-6 border-top pt-4">
                            <label class="form-label d-flex justify-content-between align-items-center">
                                <span>Site Logosu</span>
                                <?php if(!empty($ayar['logo_url'])): ?>
                                    <img src="<?= $ayar['logo_url'] ?>" class="preview-img" alt="Logo">
                                <?php endif; ?>
                            </label>
                            <input type="file" name="logo_url" class="form-control" accept="image/*">
                            <small class="text-muted">Boş bırakırsanız mevcut logo korunur.</small>
                        </div>
                        <div class="col-md-6 border-top pt-4">
                            <label class="form-label d-flex justify-content-between align-items-center">
                                <span>Favicon (Tarayıcı İkonu)</span>
                                <?php if(!empty($ayar['favicon_url'])): ?>
                                    <img src="<?= $ayar['favicon_url'] ?>" class="preview-img" alt="Favicon">
                                <?php endif; ?>
                            </label>
                            <input type="file" name="favicon_url" class="form-control" accept=".ico,.png">
                            <small class="text-muted">Boş bırakırsanız mevcut favicon korunur.</small>
                        </div>
                        
                        <div class="col-12 text-end pt-3">
                            <button type="submit" name="ayarlari_kaydet" class="btn btn-custom px-5">
                                <i class="fas fa-save me-2"></i> Ayarları Güncelle
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- PROJELER TAB -->
        <div class="tab-pane fade" id="panel-projeler">
            <div class="row g-4">
                
                <!-- PROJE EKLEme FORMU -->
                <div class="col-xl-4">
                    <div class="glass-card">
                        <h5 class="fw-bold mb-4"><i class="fas fa-plus-circle text-primary me-2"></i> Yeni Proje Girişi</h5>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Proje Adı</label>
                                <input type="text" name="proje_adi" class="form-control" placeholder="Örn: Mavienbaby E-Ticaret" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="proje_kategori" class="form-select">
                                    <option>E-Ticaret</option>
                                    <option>Kurumsal Web Sitesi</option>
                                    <option>Özel Yazılım</option>
                                    <option>Siber Güvenlik Danışmanlığı</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Canlı Proje URL</label>
                                <input type="url" name="proje_link" class="form-control" placeholder="https://www.ornek.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kapak Görseli</label>
                                <input type="file" name="proje_resim" class="form-control" accept="image/*" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Galeri Görselleri <span class="badge bg-secondary ms-1">Çoklu</span></label>
                                <input type="file" name="proje_galeri[]" class="form-control" accept="image/*" multiple>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Proje Detayı</label>
                                <textarea name="proje_aciklamasi" class="form-control" rows="4" required placeholder="Proje hakkında kısa açıklama..."></textarea>
                            </div>
                            <button type="submit" name="proje_ekle" class="btn btn-custom w-100">
                                <i class="fas fa-paper-plane me-2"></i> Projeyi Yayınla
                            </button>
                        </form>
                    </div>
                </div>
                <!-- PROJE LİSTESİ -->
                <div class="col-xl-8">
                    <div class="glass-card">
                        <h5 class="fw-bold mb-4"><i class="fas fa-list text-primary me-2"></i> Tüm Projeler</h5>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Kapak</th>
                                        <th>Proje Bilgisi</th>
                                        <th>Link / Galeri</th>
                                        <th class="text-end">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($projeler as $proje): 
                                        $galeriArr = !empty($proje['proje_galeri']) ? json_decode($proje['proje_galeri'], true) : [];
                                        $galeriCount = is_array($galeriArr) ? count($galeriArr) : 0;
                                    ?>
                                    <tr>
                                        <td>
                                            <?php if(!empty($proje['proje_resim'])): ?>
                                                <img src="<?= $proje['proje_resim'] ?>" class="rounded-3 shadow-sm" style="width: 70px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted">Görsel Yok</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-slate-800"><?= htmlspecialchars($proje['proje_adi']) ?></div>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill mt-1"><?= htmlspecialchars($proje['proje_kategorisi']) ?></span>
                                        </td>
                                        <td>
                                            <?php if(!empty($proje['proje_link'])): ?>
                                                <a href="<?= htmlspecialchars($proje['proje_link']) ?>" target="_blank" class="btn btn-sm btn-light border text-primary mb-1">
                                                    <i class="fas fa-arrow-up-right-from-square me-1"></i> Önizle
                                                </a>
                                            <?php endif; ?>
                                            <div class="text-muted small"><i class="fas fa-images me-1"></i> <?= $galeriCount ?> Görsel</div>
                                        </td>
                                        <td class="text-end">
                                            <!-- Düzenle Butonu -->
                                            <button onclick='projeDuzenleModal(<?= json_encode($proje, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)' class="btn btn-sm btn-light text-primary border me-1">
                                                <i class="fas fa-pen-to-square"></i>
                                            </button>
                                            <!-- Sil Butonu -->
                                            <button onclick="silOnayi(<?= $proje['id']; ?>)" class="btn btn-sm btn-light text-danger border">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    
                                    <?php if(count($projeler) == 0): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            <i class="fas fa-folder-open fs-2 d-block mb-2 text-secondary opacity-50"></i>
                                            Henüz eklenmiş proje bulunmuyor.
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- PROJE DÜZENLEME MODAL -->
<div class="modal fade" id="editProjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-pen-to-square text-primary me-2"></i> Proje Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <input type="hidden" name="proje_id" id="edit_proje_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Proje Adı</label>
                            <input type="text" name="proje_adi" id="edit_proje_adi" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="proje_kategori" id="edit_proje_kategori" class="form-select">
                                <option>E-Ticaret</option>
                                <option>Kurumsal Web Sitesi</option>
                                <option>Özel Yazılım</option>
                                <option>Siber Güvenlik Danışmanlığı</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Canlı Proje URL</label>
                            <input type="url" name="proje_link" id="edit_proje_link" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kapak Görseli (Değiştirmek İstemiyorsanız Boş Bırakın)</label>
                            <input type="file" name="proje_resim" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Yeni Galeri Görselleri Ekle</label>
                            <input type="file" name="proje_galeri[]" class="form-control" accept="image/*" multiple>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Proje Detaylı Açıklaması</label>
                            <textarea name="proje_aciklamasi" id="edit_proje_aciklamasi" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" name="proje_duzenle" class="btn btn-custom px-4"><i class="fas fa-check me-2"></i> Değişiklikleri Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const durum = urlParams.get('durum');
        
        if(durum === 'ayar_guncellendi') {
            Swal.fire({ icon: 'success', title: 'Başarılı!', text: 'Site ayarları başarıyla güncellendi.', timer: 2000, showConfirmButton: false });
        } else if(durum === 'proje_eklendi') {
            Swal.fire({ icon: 'success', title: 'Yayında!', text: 'Proje portfolyonuza eklendi.', timer: 2000, showConfirmButton: false });
        } else if(durum === 'proje_guncellendi') {
            Swal.fire({ icon: 'success', title: 'Güncellendi!', text: 'Proje bilgileri başarıyla kaydedildi.', timer: 2000, showConfirmButton: false });
        } else if(durum === 'silindi') {
            Swal.fire({ icon: 'success', title: 'Silindi!', text: 'Proje başarıyla silindi.', timer: 2000, showConfirmButton: false });
        }
    });
    function projeDuzenleModal(proje) {
        document.getElementById('edit_proje_id').value = proje.id;
        document.getElementById('edit_proje_adi').value = proje.proje_adi;
        document.getElementById('edit_proje_kategori').value = proje.proje_kategorisi;
        document.getElementById('edit_proje_link').value = proje.proje_link;
        document.getElementById('edit_proje_aciklamasi').value = proje.proje_aciklamasi;
        
        var editModal = new bootstrap.Modal(document.getElementById('editProjectModal'));
        editModal.show();
    }
    function silOnayi(id) {
        Swal.fire({
            title: 'Emin misiniz?',
            text: "Bu projeyi silmek istediğinize emin misiniz?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Evet, Sil!',
            cancelButtonText: 'İptal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'admin.php?sil_id=' + id;
            }
        });
    }

    // Mobilde sekmelere tıklandığında sidebar'ı otomatik kapatır
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 992) {
                document.getElementById('sidebar').classList.remove('show');
            }
        });
    });
</script>
</body>
</html>