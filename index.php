<?php
require_once 'config/koneksi.php';

// Fetch Portfolio Data (ambil 6 portofolio terbaru)
$stmt = $pdo->prepare("SELECT * FROM portfolio ORDER BY id DESC LIMIT 6");
$stmt->execute();
$portfolios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>yongz.Dev | Jasa Pembuatan Website Profesional & Premium</title>
    <meta name="description" content="Transformasi digital Anda dengan Adi.Dev. Jasa pembuatan website premium, responsif, dan modern.">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; transition: background-color 0.3s; color: #1e293b; background-color: #f8fafc; }
        [data-bs-theme="dark"] body { color: #f1f5f9; background-color: #0f172a; }

        /* Hero Section Premium dengan Full Background */
        .hero-section { 
            padding: 200px 0 150px; 
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.95) 0%, rgba(15, 23, 42, 0.8) 100%), 
                        url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1920&auto=format&fit=crop') center/cover no-repeat; 
            color: white;
            border-bottom: 5px solid #0dcaf0;
        }
        [data-bs-theme="dark"] .hero-section { 
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.98) 0%, rgba(13, 110, 253, 0.9) 100%), 
                        url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1920&auto=format&fit=crop') center/cover no-repeat; 
        }
        .hero-section h1 { font-size: 3.5rem; line-height: 1.2; }
        .hero-section p { font-size: 1.25rem; }

        /* Card Modern yang Lebih Kaya Visual */
        .card-modern { border: none; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); transition: all 0.4s ease-in-out; background: white; border: 1px solid rgba(0,0,0,0.05); }
        .card-modern:hover { transform: translateY(-15px) scale(1.02); box-shadow: 0 25px 60px rgba(13, 110, 253, 0.2); }
        [data-bs-theme="dark"] .card-modern { background: #1e293b; border: 1px solid rgba(255,255,255,0.05); color: #f1f5f9; }
        
        .service-icon-box { width: 80px; height: 80px; border-radius: 20px; background: rgba(13, 110, 253, 0.1); display: flex; align-items: center; justify-content: center; margin-bottom: 25px; transition: transform 0.3s; }
        .service-icon-box i { font-size: 2.5rem; color: #0d6efd; }
        .card-modern:hover .service-icon-box { transform: scale(1.1); background-color: #0d6efd; }
        .card-modern:hover .service-icon-box i { color: white; }

        .tech-badge { font-size: 0.8rem; padding: 6px 12px; border-radius: 20px; background: rgba(13, 110, 253, 0.1); color: #0d6efd; font-weight: bold; margin: 3px; display: inline-block; }
        [data-bs-theme="dark"] .tech-badge { background: rgba(13, 110, 253, 0.2); color: #80bfff; }

        /* About Section */
        .about-section { background-color: white; color: #1e293b; }
        [data-bs-theme="dark"] .about-section { background-color: #0f172a; color: #f1f5f9; }

        /* Contact Section dengan Card Gradien */
        .contact-section { 
            padding: 100px 0; 
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            border-top: 5px solid #0dcaf0;
        }
        .contact-card { background: white; border-radius: 20px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); color: #1e293b; }
        [data-bs-theme="dark"] .contact-card { background: #1e293b; color: #f1f5f9; }
        .contact-card .form-control { border-radius: 12px; }

        /* Tombol Tema */
        .btn-theme { position: fixed; bottom: 30px; right: 30px; z-index: 1000; border-radius: 50%; width: 60px; height: 60px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); display: flex; align-items: center; justify-content: center; transition: 0.3s; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-lg py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="#home">yongz<span class="text-info">.Dev</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto text-uppercase fw-semibold" style="font-size: 0.9rem; letter-spacing: 1px;">
                    <li class="nav-item me-3"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item me-3"><a class="nav-link" href="#about">Tentang Kami</a></li>
                    <li class="nav-item me-3"><a class="nav-link" href="#services">Layanan</a></li>
                    <li class="nav-item me-3"><a class="nav-link" href="#portfolio">Portofolio</a></li>
                    <li class="nav-item me-3"><a class="nav-link" href="#contact">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-section text-center">
        <div class="container" data-aos="fade-up" data-aos-duration="1200">
            <h1 class="display-3 fw-bold mb-4">Wujudkan Visi Digital Anda Menjadi <span class="text-info">Realita Premium</span></h1>
            <p class="lead mb-5 text-light opacity-90 col-md-8 mx-auto">Kami tidak hanya membuat website, kami merancang pengalaman digital profesional, responsif, dan siap membantu agensi atau bisnis Anda tumbuh pesat.</p>
            <a href="#contact" class="btn btn-info btn-lg px-5 py-3 rounded-pill shadow-lg me-3"><i class="fa-brands fa-whatsapp"></i> Mulai Proyek</a>
            <a href="#portfolio" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">Lihat Portofolio</a>
        </div>
    </section>

    <section id="about" class="py-5 about-section">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 mb-4" data-aos="fade-right" data-aos-duration="1000">
                    <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=800&auto=format&fit=crop" class="img-fluid rounded-4 shadow-lg border border-5 border-info" alt="Adi Developer">
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
                    <h6 class="text-info text-uppercase fw-bold mb-2">Tentang Pengembang</h6>
                    <h2 class="fw-bold mb-4 display-6">Membangun Digital Dengan Passion</h2>
                    <p class="text-muted fs-5">Halo, saya Riyandi. Seorang mahasiswa Teknik Informatika dan Web Developer Freelance yang berdomisili di Dompu. Saya memiliki passion mendalam terhadap perancangan sistem informasi modern, mulai dari Company Profile hingga Sistem Pengelolaan Manajemen yang kompleks.</p>
                    <ul class="list-unstyled mt-4 fs-6 text-muted">
                        <li class="mb-3"><i class="fas fa-check-circle text-info me-2"></i> Desain Responsif & Premium</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-info me-2"></i> Kode Bersih & Terstruktur (Clean Code)</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-info me-2"></i> Optimasi SEO (SEO Friendly)</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-5 bg-body-tertiary">
        <div class="container" data-aos="fade-up">
            <div class="text-center mb-5">
                <h6 class="text-primary text-uppercase fw-bold mb-2">Layanan Kami</h6>
                <h2 class="fw-bold display-5">Solusi Website Lengkap</h2>
                <p class="text-muted fs-5">Layanan profesional kami sesuai dengan kebutuhan digital Anda.</p>
            </div>
            <div class="row g-4">
                <?php 
                $services = [
                    ['icon' => 'fa-building', 'title' => 'Company Profile', 'desc' => 'Tingkatkan kredibilitas agensi dengan website profesional.'],
                    ['icon' => 'fa-school', 'title' => 'Website Sekolah', 'desc' => 'Platform informatif untuk sekolah modern.'],
                    ['icon' => 'fa-briefcase', 'title' => 'Website UMKM', 'desc' => 'Tumbuhkan bisnis kecil Anda secara online.'],
                    ['icon' => 'fa-store', 'title' => 'Toko Online', 'desc' => 'Tingkatkan penjualan dengan toko e-commerce premium.'],
                    ['icon' => 'fa-users', 'title' => 'Organisasi', 'desc' => 'Komunikasikan misi organisasi Anda dengan jelas.'],
                    ['icon' => 'fa-code', 'title' => 'Sistem Informasi', 'desc' => 'Sistem pengelolaan data kompleks kustom.'],
                ];
                foreach ($services as $service): 
                ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800">
                    <div class="card card-modern h-100 p-4">
                        <div class="card-body">
                            <div class="service-icon-box">
                                <i class="fas <?= $service['icon'] ?>"></i>
                            </div>
                            <h5 class="card-title fw-bold fs-4 mb-3"><?= $service['title'] ?></h5>
                            <p class="card-text text-muted fs-6"><?= $service['desc'] ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <section id="portfolio" class="py-5 bg-body-tertiary">
        <div class="container" data-aos="fade-up">
            <div class="text-center mb-5">
                <h6 class="text-primary text-uppercase fw-bold mb-2">Portofolio Kami</h6>
                <h2 class="fw-bold display-5">Proyek Pilihan Terakhir</h2>
                <p class="text-muted fs-5">Karya-karya terbaru yang telah kami selesaikan dengan teliti.</p>
            </div>
            <div class="row g-4">
                <?php foreach($portfolios as $row): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000">
                    <div class="card card-modern h-100 p-3">
                        <?php 
                            // Logika gambar: kalau pakai link HTTP dari Unsplash/luar, pakai linknya. Kalau tidak, ambil dari folder assets.
                            $imgSrc = (strpos($row['image'], 'http') === 0) ? htmlspecialchars($row['image']) : 'assets/img/' . htmlspecialchars($row['image']); 
                        ?>
                        <img src="<?= $imgSrc ?>" class="card-img-top rounded-4" alt="Project" style="height:250px; object-fit:cover;" onerror="this.src='https://via.placeholder.com/600x400?text=Proyek+Website'">
                        <div class="card-body">
                            <h5 class="card-title fw-bold fs-5"><?= htmlspecialchars($row['title']) ?></h5>
                            <p class="card-text text-muted small mb-3"><?= htmlspecialchars($row['description']) ?></p>
                            <div class="tech-box">
                                <?php $techs = explode(',', $row['tech']); foreach ($techs as $tech): ?>
                                    <span class="tech-badge"><?= trim(htmlspecialchars($tech)) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div class="container" data-aos="fade-up">
            <div class="row g-5">
                <div class="col-lg-5" data-aos="fade-right">
                    <h6 class="text-info text-uppercase fw-bold mb-2">Kontak Kami</h6>
                    <h2 class="fw-bold display-6 text-white mb-4">Konsultasikan Kebutuhan Digital Anda</h2>
                    <p class="fs-5 text-light opacity-90 mb-5">Tim kami siap membantu Anda merancang website premium. Hubungi kami melalui tombol WhatsApp atau formulir.</p>
                    <a href="https://wa.me/628123456789" target="_blank" class="btn btn-info btn-lg px-5 py-3 rounded-pill w-100 shadow-lg text-white fs-5 fw-bold"><i class="fa-brands fa-whatsapp"></i> WhatsApp Sekarang</a>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="contact-card">
                        <h4 class="fw-bold mb-4">Kirim Pesan</h4>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label>Pesan</label>
                                <textarea name="message" class="form-control" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fs-6 fw-semibold">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <button class="btn btn-dark btn-theme shadow" id="themeToggle">
        <i class="fas fa-moon fs-4"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            mirror: false
        });

        // Dark Mode Logic
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        
        themeToggle.addEventListener('click', () => {
            if (html.getAttribute('data-bs-theme') === 'light') {
                html.setAttribute('data-bs-theme', 'dark');
                themeToggle.innerHTML = '<i class="fas fa-sun fs-4"></i>';
                themeToggle.classList.replace('btn-dark', 'btn-light');
            } else {
                html.setAttribute('data-bs-theme', 'light');
                themeToggle.innerHTML = '<i class="fas fa-moon fs-4"></i>';
                themeToggle.classList.replace('btn-light', 'btn-dark');
            }
        });
    </script>
</body>
</html>