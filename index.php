<?php
// --- VERİTABANI BAĞLANTISI ---
include 'baglan.php';
// --- AYARLARI ÇEKME ---
$ayarStmt = $pdo->query("SELECT * FROM ayarlar LIMIT 1");
$ayar = $ayarStmt->fetch();
// Veritabanı boşsa varsayılan değerler atayalım
$site_baslik = !empty($ayar['site_baslik']) ? $ayar['site_baslik'] : 'MSP Yazılım ve Geliştirme';
$whatsapp_no = !empty($ayar['whatsapp_no']) ? $ayar['whatsapp_no'] : '905425722125';
$telefon     = !empty($ayar['telefon']) ? $ayar['telefon'] : '+905425722125';
$eposta      = !empty($ayar['eposta']) ? $ayar['eposta'] : 'mspbilisim@gmail.com';
$instagram   = !empty($ayar['instagram_url']) ? $ayar['instagram_url'] : '#';
$favicon     = !empty($ayar['favicon_url']) ? $ayar['favicon_url'] : '';
// --- PROJELERİ ÇEKME ---
$projeStmt = $pdo->query("SELECT * FROM projeler ORDER BY id DESC");
$projeler = $projeStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($site_baslik); ?> | Profesyonel Web Çözümleri</title>
    
    <?php if($favicon): ?>
    <link rel="icon" href="<?php echo htmlspecialchars($favicon); ?>" type="image/x-icon">
    <?php endif; ?>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome İkon Seti -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --dark-bg: #121824;
            --card-bg: #ffffff;
        }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            scroll-behavior: smooth;
        }
        /* Navbar Cam Efekti ve Logo Boyutlandırma */
        .navbar {
            background-color: rgba(18, 24, 36, 0.95) !important;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }
        .navbar-logo {
            height: 35px;
            max-width: 180px;
            object-fit: contain;
            display: block;
            overflow: hidden;
            font-size: 0.8rem; /* Resim kırık olduğunda devasa alt metni çıkmaması için */
        }
        /* Navbar İletişim Butonu Hover Düzeltmesi */
        .navbar .nav-link.btn-outline-light {
            color: #ffffff !important;
            transition: all 0.3s ease;
        }
        .navbar .nav-link.btn-outline-light:hover,
        .navbar .nav-link.btn-outline-light:focus,
        .navbar .nav-link.btn-outline-light:active {
            background-color: #ffffff !important;
            color: #121824 !important;
            border-color: #ffffff !important;
            transform: translateY(-2px);
        }
        /* Karşılama Ekranı (Hero) */
        .hero-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 160px 0 120px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(13,110,253,0.15) 0%, rgba(0,0,0,0) 70%);
            border-radius: 50%;
        }
        /* Proje Kartları (position-relative eklendi - Stretched Link için) */
        .project-card {
            border: none;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--card-bg);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative; 
        }
        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .project-image-wrapper {
            position: relative;
            width: 100%;
            padding-top: 60%; /* 16:9 Aspect Ratio */
            overflow: hidden;
            background-color: #f1f5f9;
        }
        .project-image-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .project-card:hover .project-image-wrapper img {
            transform: scale(1.05);
        }
        /* İkon Kutuları (Hizmetler) */
        .icon-box {
            width: 75px;
            height: 100px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            background-color: #e0e7ff;
            color: #4f46e5;
            transition: all 0.3s ease;
        }
        .service-card {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            transition: all 0.3s ease;
        }
        .service-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 10px 15px -3px rgba(13, 110, 253, 0.1);
        }
        .service-card:hover .icon-box {
            background-color: var(--primary-color);
            color: #fff;
            transform: rotateY(180deg);
        }
        /* Butonlar ve Hover Efektleri */
        .btn-whatsapp {
            background-color: #25D366;
            color: white;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-whatsapp:hover {
            background-color: #1eb857;
            color: white;
            transform: scale(1.03);
            box-shadow: 0 10px 15px -3px rgba(37, 211, 102, 0.3);
        }
        
        .btn-instagram {
            background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            color: white;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-instagram:hover {
            color: white;
            transform: scale(1.03);
            box-shadow: 0 10px 15px -3px rgba(220, 39, 67, 0.3);
        }
        /* Belirgin Gmail Tasarımı */
        .prominent-gmail {
            color: #ea4335;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 8px;
            background-color: rgba(234, 67, 53, 0.1);
        }
        .prominent-gmail:hover {
            color: #ffffff;
            background-color: #ea4335;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(234, 67, 53, 0.3);
        }
        
        .footer-icon {
            transition: color 0.3s ease;
        }
        .footer-icon:hover {
            color: #ffffff !important;
        }
    </style>
</head>
<body>
    <!-- Üst Menü (Navbar) -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-white d-flex align-items-center py-0" href="#">
    <?php if(!empty($ayar['logo_url'])): ?>
        <img src="<?php echo htmlspecialchars($ayar['logo_url']); ?>" alt="MSP Yazılım ve Geliştirme" style="height: 70px; width: 120px; filter: invert(1) grayscale(1) brightness(200%); mix-blend-mode: screen;">
    <?php else: ?>
        <i class="fa-solid fa-code text-primary me-2"></i>
        <?php echo htmlspecialchars($site_baslik); ?>
    <?php endif; ?>
</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2 align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#hakkimda">Hakkımda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#hizmetler">Hizmetler</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projeler">Projeler</a></li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light px-4 py-2 ms-lg-3 rounded-pill" href="#iletisim">İletişim</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Hero Alanı -->
    <section class="hero-section text-center">
        <div class="container position-relative z-1">
            <span class="badge bg-primary bg-opacity-20 text-info border border-primary px-3 py-2 rounded-pill mb-4 shadow-sm">
                <i class="fa-solid fa-rocket me-1"></i> Özel Yazılım & Modern Tasarım
            </span>
            <h1 class="display-4 fw-bold mb-4">İşletmenizi Dijitale Güçlü Şekilde Taşıyın</h1>
            <p class="lead text-light opacity-75 mb-5 mx-auto" style="max-width: 680px;">
                Size özel kodlanmış dinamik yönetim panelleri, hızlı e-ticaret sistemleri ve kurumsal web arayüzleri ile fark yaratın.
            </p>
            <div class="d-flex justify-content-center flex-wrap gap-3">
                <a href="https://wa.me/<?php echo htmlspecialchars($whatsapp_no); ?>" target="_blank" class="btn btn-whatsapp btn-lg px-4 py-3 rounded-pill shadow">
                    <i class="fa-brands fa-whatsapp me-2 fs-5"></i> WhatsApp
                </a>
                <a href="#projeler" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill">
                    Projeleri İncele <i class="fa-solid fa-arrow-down ms-2"></i>
                </a>
            </div>
        </div>
    </section>
    <!-- Hakkımda Alanı -->
    <section id="hakkimda" class="py-5 bg-white">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 text-center text-lg-start">
                    <img src="https://ui-avatars.com/api/?name=MSP&background=0d6efd&color=fff&size=400&rounded=true&font-size=0.35&bold=true" alt="Hakkımda" class="img-fluid rounded-circle shadow-lg" style="max-width: 320px;">
                </div>
                <div class="col-lg-7">
                    <h6 class="text-primary fw-bold text-uppercase mb-2">Hakkımda</h6>
                    <h2 class="fw-bold mb-4">Kodlama ve Tasarımın Buluştuğu Nokta</h2>
                    <p class="text-muted fs-5 mb-4">
                        Merhaba, ben PHP (PDO), MySQL, Bootstrap 5 ve JavaScript gibi modern teknolojiler kullanarak anahtar teslim projeler üretiyorum. Mavienbaby gibi e-ticaret altyapılarından, tam kontrollü yönetim panellerine kadar işletmenizin ihtiyacı olan tüm dijital altyapıyı kodluyorum.
                    </p>
                    <div class="d-flex flex-wrap gap-4 mt-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                                <i class="fa-solid fa-check fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Hızlı & Güvenli</h5>
                                <small class="text-muted">Optimize edilmiş altyapı</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                                <i class="fa-solid fa-mobile-screen fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">%100 Mobil Uyumlu</h5>
                                <small class="text-muted">Responsive tasarımlar</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hizmetler Alanı -->
    <section id="hizmetler" class="py-5" style="background-color: #f8fafc;">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase mb-2">Neler Yapıyorum?</h6>
                <h2 class="fw-bold">Profesyonel Hizmetlerim</h2>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="service-card bg-white p-4 h-100 text-center shadow-sm">
                        <div class="icon-box mx-auto"><i class="fa-solid fa-code"></i></div>
                        <h4 class="fw-bold mb-3">Özel Web Yazılım</h4>
                        <p class="text-muted mb-0">PHP ve MySQL ile işletmenize özel dinamik sistemler ve kullanıcı dostu arayüzler geliştiriyorum.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card bg-white p-4 h-100 text-center shadow-sm">
                        <div class="icon-box mx-auto" style="color: #059669; background-color: #d1fae5;"><i class="fa-solid fa-cart-shopping"></i></div>
                        <h4 class="fw-bold mb-3">E-Ticaret Çözümleri</h4>
                        <p class="text-muted mb-0">Ürün yönetimi, misafir alışverişi ve kargo takibi gibi özelliklere sahip profesyonel satış siteleri.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card bg-white p-4 h-100 text-center shadow-sm">
                        <div class="icon-box mx-auto" style="color: #dc2626; background-color: #fee2e2;"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                        <h4 class="fw-bold mb-3">Yönetim Panelleri</h4>
                        <p class="text-muted mb-0">Sitenizdeki tüm içerikleri kolayca yönetebileceğiniz, istatistikleri görebileceğiniz admin panelleri.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Projeler Alanı (Stretched Link Uygulandı) -->
    <section id="projeler" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase mb-2">Portfolyom</h6>
                <h2 class="fw-bold">Geliştirdiğim Projeler</h2>
            </div>
            <div class="row g-4">
                <?php if(count($projeler) > 0): ?>
                    <?php foreach ($projeler as $proje): ?>
                        <div class="col-md-4">
                            <div class="project-card border shadow-sm">
                                <div class="project-image-wrapper">
                                    <?php 
                                        // Eğer resim verisi boşsa veya null ise varsayılan görsel atıyoruz
                                        $resim_yolu = !empty($proje['proje_resim']) ? $proje['proje_resim'] : 'https://placehold.co/600x400/f1f5f9/a0aec0?text=Gorsel+Yok';
                                    ?>
                                    <img src="<?php echo htmlspecialchars($resim_yolu); ?>" alt="<?php echo htmlspecialchars($proje['proje_adi']); ?>">
                                </div>
                                <div class="card-body p-4 d-flex flex-column flex-grow-1">
                                    <div class="mb-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                                            <?php echo htmlspecialchars($proje['proje_kategorisi']); ?>
                                        </span>
                                    </div>
                                    <h4 class="fw-bold mb-2"><?php echo htmlspecialchars($proje['proje_adi']); ?></h4>
                                    <p class="text-muted flex-grow-1">
                                        <?php echo nl2br(htmlspecialchars($proje['proje_aciklamasi'])); ?>
                                    </p>
                                    
                                    <?php if(!empty($proje['proje_link'])): ?>
                                        <div class="pt-3 border-top mt-3">
                                            <!-- STRETCHED-LINK Eklendi: Tıklanabilir alan tüm karta yayılır -->
                                            <a href="<?php echo htmlspecialchars($proje['proje_link']); ?>" target="_blank" class="text-decoration-none text-primary fw-semibold stretched-link d-flex align-items-center justify-content-between">
                                                <span>Projeyi İncele</span>
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted">
                        <i class="fa-regular fa-folder-open fs-1 mb-3"></i>
                        <p>Henüz eklenmiş proje bulunmuyor.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <!-- Footer Alanı (Sadece WhatsApp, Instagram ve Gmail) -->
    <footer id="iletisim" class="bg-dark text-white pt-5 pb-4 mt-5" style="background-color: #1f2229 !important;">
        <div class="container pt-3">
            <div class="row g-5 mb-5 align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-3">Projelerinizi Birlikte Hayata Geçirelim</h2>
                    <p class="text-light opacity-75 fs-5">Fikrinizi profesyonel bir web platformuna dönüştürmek için hemen iletişime geçin. Tüm süreçleri panelinizden yönetebileceğiniz anahtar teslim sistemler tasarlayalım.</p>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <div class="d-flex flex-wrap justify-content-lg-end gap-3">
                        <!-- Sadece "WhatsApp" yazan buton -->
                        <a href="https://wa.me/<?php echo htmlspecialchars($whatsapp_no); ?>" target="_blank" class="btn btn-whatsapp rounded-pill px-4 py-3 d-inline-flex align-items-center text-white fw-semibold text-decoration-none shadow-sm">
                            <i class="fa-brands fa-whatsapp fs-5 me-2"></i> WhatsApp
                        </a>
                        
                        <!-- Renkli ve Animasyonlu Instagram Butonu -->
                        <?php if($instagram != '#'): ?>
                        <a href="<?php echo htmlspecialchars($instagram); ?>" target="_blank" class="btn btn-instagram rounded-pill px-4 py-3 d-inline-flex align-items-center text-white fw-semibold text-decoration-none shadow-sm">
                            <i class="fa-brands fa-instagram fs-5 me-2"></i> Instagram
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <hr class="border-secondary opacity-50 my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 text-light opacity-50">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_baslik); ?>. Tüm Hakları Saklıdır.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="d-flex justify-content-center justify-content-md-end align-items-center gap-4">
                        
                        <?php if($instagram != '#'): ?>
                        <!-- Footer Küçük Instagram İkonu -->
                        <a href="<?php echo htmlspecialchars($instagram); ?>" target="_blank" class="text-light opacity-50 text-decoration-none fs-5 transition footer-icon" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <?php endif; ?>
                        
                        <!-- Belirgin Renkli Gmail Butonu -->
                        <a href="mailto:<?php echo htmlspecialchars($eposta); ?>" class="text-decoration-none d-inline-flex align-items-center gap-2 prominent-gmail" aria-label="E-Posta Gönder">
                            <i class="fa-solid fa-envelope fs-5"></i>
                            <span class="fw-semibold font-monospace"><?php echo htmlspecialchars($eposta); ?></span>
                        </a>
                        
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Navbar Scroll Efekti -->
    <script>
        window.addEventListener('scroll', function() {
            var navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.backgroundColor = 'rgba(18, 24, 36, 0.98)';
                navbar.classList.add('shadow-sm');
            } else {
                navbar.style.backgroundColor = 'rgba(18, 24, 36, 0.95)';
                navbar.classList.remove('shadow-sm');
            }
        });
    </script>
</body>
</html>