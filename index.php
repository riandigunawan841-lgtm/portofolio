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
    <title>yongz.Dev | Bikin sistem, bukan cuma website</title>
    <meta name="description" content="Riyandi - freelance web developer dari Lombok, NTB. Bikin sistem informasi yang beneran dipakai: PHP, MySQL, Bootstrap.">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 rx=%2222%22 fill=%22%231e2635%22/><text x=%2250%22 y=%2266%22 font-size=%2258%22 font-family=%22monospace%22 font-weight=%22bold%22 fill=%22%23e8973a%22 text-anchor=%22middle%22>y</text></svg>">

    <!-- Open Graph / Social Share -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="yongz.Dev | Bikin sistem, bukan cuma website">
    <meta property="og:description" content="Riyandi - freelance web developer dari Lombok, NTB. Portofolio sistem informasi berbasis PHP & MySQL.">
    <meta property="og:image" content="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1200&auto=format&fit=crop">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --paper: #F7F3EA;
            --paper-tint: #F1ECDF;
            --ink: #23262B;
            --ink-muted: #6B6E76;
            --navy: #1E2635;
            --navy-deep: #151B27;
            --amber: #E8973A;
            --amber-deep: #C97D28;
            --amber-tint: rgba(232, 151, 58, 0.14);
        }
        [data-bs-theme="dark"] {
            --paper: #12161F;
            --paper-tint: #171D29;
            --ink: #EDEAE0;
            --ink-muted: #9AA0AC;
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; transition: background-color 0.3s; color: var(--ink); background-color: var(--paper); }
        section { scroll-margin-top: 80px; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Space Grotesk', sans-serif; }

        .eyebrow { font-family: 'JetBrains Mono', monospace; font-size: 0.85rem; color: var(--amber); letter-spacing: 0.3px; display: block; margin-bottom: 10px; }
        .text-accent { color: var(--amber) !important; }
        .bg-navy { background-color: var(--navy) !important; }
        .btn-accent { background-color: var(--amber); border: 1px solid var(--amber); color: #221604; font-weight: 600; }
        .btn-accent:hover { background-color: var(--amber-deep); border-color: var(--amber-deep); color: #221604; }
        .btn-outline-paper { border: 1px solid rgba(255,255,255,0.4); color: #fff; }
        .btn-outline-paper:hover { background: rgba(255,255,255,0.08); color: #fff; }

        .brand-mono { font-family: 'JetBrains Mono', monospace; letter-spacing: -0.5px; }
        .navbar-nav .nav-link.active { color: var(--amber) !important; position: relative; }
        .navbar-nav .nav-link.active::after {
            content: ''; position: absolute; left: 0; bottom: -6px; width: 100%; height: 2px; background: var(--amber); border-radius: 2px;
        }

        .hero-section {
            padding: 190px 0 140px;
            background: linear-gradient(rgba(21, 27, 39, 0.93), rgba(21, 27, 39, 0.93)),
                        url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1920&auto=format&fit=crop') center/cover no-repeat;
            color: #fff;
            border-bottom: 4px solid var(--amber);
        }
        .hero-section h1 { font-size: 3.3rem; line-height: 1.25; font-weight: 700; }
        .hero-section p { font-size: 1.15rem; color: #C7CCD6; }

        .card-modern { border: 1px solid rgba(0,0,0,0.08); border-radius: 14px; box-shadow: none; transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease; background: var(--paper); color: var(--ink); }
        .card-modern:hover { transform: translateY(-6px); border-color: var(--amber); box-shadow: 0 0 0 1px var(--amber), 0 12px 30px rgba(232, 151, 58, 0.18); }
        [data-bs-theme="dark"] .card-modern { border-color: rgba(255,255,255,0.08); }

        /* Progress bar scroll */
        .scroll-progress { position: fixed; top: 0; left: 0; height: 3px; background: var(--amber); z-index: 1050; width: 0%; transition: width 0.1s ease-out; }

        /* Kursor berkedip buat efek ngetik */
        .typed-cursor { display: inline-block; width: 2px; height: 1em; background: var(--amber); margin-left: 2px; vertical-align: -2px; animation: blink 0.8s step-end infinite; }
        @keyframes blink { 50% { opacity: 0; } }

        /* Counter statistik */
        .stat-number { font-family: 'Space Grotesk', sans-serif; font-size: 2.4rem; font-weight: 700; color: var(--amber); }
        .stat-label { font-family: 'JetBrains Mono', monospace; font-size: 0.8rem; color: var(--ink-muted); }

        .service-icon-box { width: 64px; height: 64px; border-radius: 12px; background: var(--amber-tint); display: flex; align-items: center; justify-content: center; margin-bottom: 22px; }
        .service-icon-box i { font-size: 1.7rem; color: var(--amber-deep); }
        [data-bs-theme="dark"] .service-icon-box i { color: var(--amber); }

        .tech-badge { font-family: 'JetBrains Mono', monospace; font-size: 0.75rem; padding: 5px 10px; border-radius: 6px; background: var(--amber-tint); color: var(--amber-deep); font-weight: 500; margin: 3px 4px 0 0; display: inline-block; }
        [data-bs-theme="dark"] .tech-badge { color: var(--amber); }

        .about-section { background-color: var(--paper); color: var(--ink); }
        .about-section .text-muted { color: var(--ink-muted) !important; }

        .section-tint { background-color: var(--paper-tint); }
        .section-tint .text-muted { color: var(--ink-muted) !important; }

        .contact-section { padding: 100px 0; background: var(--navy-deep); color: #fff; border-top: 4px solid var(--amber); }
        .contact-card { background: var(--paper); border-radius: 14px; padding: 40px; color: var(--ink); }
        .contact-card .form-control { border-radius: 8px; }

        .site-footer { background: var(--navy-deep); color: #8892A0; padding: 28px 0; text-align: center; font-size: 0.85rem; font-family: 'JetBrains Mono', monospace; border-top: 1px solid rgba(255,255,255,0.06); }
        .site-footer a { color: var(--amber); text-decoration: none; }
        .site-footer a:hover { text-decoration: underline; }

        .btn-theme, .btn-back-to-top { position: fixed; right: 30px; z-index: 1000; border-radius: 50%; width: 54px; height: 54px; box-shadow: 0 8px 24px rgba(0,0,0,0.25); display: flex; align-items: center; justify-content: center; }
        .btn-theme { bottom: 30px; background: var(--navy); color: #fff; border: none; }
        .btn-back-to-top { bottom: 96px; background: var(--amber); color: #221604; border: none; display: none; }
        @media (max-width: 576px) {
            .btn-theme { bottom: 20px; right: 20px; width: 46px; height: 46px; }
            .btn-back-to-top { bottom: 76px; right: 20px; width: 46px; height: 46px; }
        }
    </style>
</head>
<body>

    <div class="scroll-progress" id="scrollProgress"></div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-navy sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 brand-mono" href="#home">yongz<span class="text-accent">.Dev</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto text-uppercase fw-semibold" style="font-size: 0.85rem; letter-spacing: 1px;">
                    <li class="nav-item me-3"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item me-3"><a class="nav-link" href="#about">Tentang</a></li>
                    <li class="nav-item me-3"><a class="nav-link" href="#services">Layanan</a></li>
                    <li class="nav-item me-3"><a class="nav-link" href="#portfolio">Portofolio</a></li>
                    <li class="nav-item me-3"><a class="nav-link" href="#contact">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-section text-center">
        <div class="container" data-aos="fade-up" data-aos-duration="1200">
            <span class="eyebrow" id="typedEyebrow"></span>
            <h1 class="mb-4">Saya bikin sistem, <span class="text-accent">bukan cuma website.</span></h1>
            <p class="lead mb-5 col-md-8 mx-auto">Mahasiswa Teknik Informatika & freelance developer — fokus di sistem informasi yang beneran dipakai sehari-hari, dari kos-kosan sampai UMKM.</p>
            <a href="#contact" class="btn btn-accent btn-lg px-5 py-3 rounded-pill me-3"><i class="fa-brands fa-whatsapp"></i> Mulai proyek</a>
            <a href="#portfolio" class="btn btn-outline-paper btn-lg px-5 py-3 rounded-pill">Lihat portofolio</a>
        </div>
    </section>

    <section class="py-4 about-section" style="border-bottom: 1px solid rgba(0,0,0,0.06);">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-6 col-md-3">
                    <div class="stat-number" data-count="6">0</div>
                    <div class="stat-label">proyek selesai</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-number" data-count="5">0</div>
                    <div class="stat-label">teknologi dikuasai</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-number" data-count="3">0</div>
                    <div class="stat-label">tahun belajar coding</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-number" data-count="100" data-suffix="%">0</div>
                    <div class="stat-label">persen niat</div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 about-section">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 mb-4" data-aos="fade-right" data-aos-duration="1000">
                    <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=800&auto=format&fit=crop" class="img-fluid rounded-4" style="border: 3px solid var(--amber);" alt="Riyandi - Web Developer" loading="lazy">
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
                    <span class="eyebrow">// tentang pengembang</span>
                    <h2 class="fw-bold mb-4 display-6">Belajar sambil bikin yang beneran kepakai</h2>
                    <p class="text-muted fs-5">Halo, saya Riyandi. Mahasiswa Teknik Informatika dan web developer freelance yang berdomisili di Lombok. Saya suka merancang sistem informasi yang menyelesaikan masalah nyata — mulai dari company profile sampai sistem pengelolaan manajemen yang kompleks.</p>
                    <ul class="list-unstyled mt-4 fs-6 text-muted">
                        <li class="mb-3"><i class="fas fa-check-circle text-accent me-2"></i> Desain responsif & rapi</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-accent me-2"></i> Kode bersih & terstruktur</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-accent me-2"></i> Optimasi SEO friendly</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-5 section-tint">
        <div class="container" data-aos="fade-up">
            <div class="text-center mb-5">
                <span class="eyebrow d-flex justify-content-center">// layanan</span>
                <h2 class="fw-bold display-5">Solusi website lengkap</h2>
                <p class="text-muted fs-5">Layanan yang sering dibutuhkan agensi, sekolah, hingga UMKM.</p>
            </div>
            <div class="row g-4">
                <?php
                $services = [
                    ['icon' => 'fa-building', 'title' => 'Company Profile', 'desc' => 'Tingkatkan kredibilitas agensi dengan website profesional.'],
                    ['icon' => 'fa-school', 'title' => 'Website Sekolah', 'desc' => 'Platform informatif untuk sekolah modern.'],
                    ['icon' => 'fa-briefcase', 'title' => 'Website UMKM', 'desc' => 'Tumbuhkan bisnis kecil Anda secara online.'],
                    ['icon' => 'fa-store', 'title' => 'Toko Online', 'desc' => 'Tingkatkan penjualan dengan toko e-commerce.'],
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

    <section id="portfolio" class="py-5 section-tint">
        <div class="container" data-aos="fade-up">
            <div class="text-center mb-5">
                <span class="eyebrow d-flex justify-content-center">// portofolio</span>
                <h2 class="fw-bold display-5">Proyek pilihan terakhir</h2>
                <p class="text-muted fs-5">Karya-karya terbaru yang telah diselesaikan dengan teliti.</p>
            </div>
            <div class="row g-4">
                <?php foreach($portfolios as $row): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="1000">
                    <div class="card card-modern h-100 p-3">
                        <?php
                            $imgSrc = (strpos($row['image'], 'http') === 0) ? htmlspecialchars($row['image']) : 'assets/img/' . htmlspecialchars($row['image']);
                        ?>
                        <img src="<?= $imgSrc ?>" class="card-img-top rounded-4" alt="Screenshot proyek <?= htmlspecialchars($row['title']) ?>" loading="lazy" style="height:250px; object-fit:cover;" onerror="this.src='https://via.placeholder.com/600x400?text=Proyek+Website'">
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
                    <span class="eyebrow">// kontak</span>
                    <h2 class="fw-bold display-6 text-white mb-4">Konsultasikan kebutuhan digital Anda</h2>
                    <p class="fs-5 mb-5" style="color:#C7CCD6;">Siap bantu rancang sistem atau website yang sesuai kebutuhan. Hubungi lewat WhatsApp atau isi formulir.</p>
                    <a href="https://wa.me/6283177752520" target="_blank" class="btn btn-accent btn-lg px-5 py-3 rounded-pill w-100 fs-5"><i class="fa-brands fa-whatsapp"></i> WhatsApp sekarang</a>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="contact-card">
                        <h4 class="fw-bold mb-4">Kirim pesan</h4>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="contactName">Nama Lengkap</label>
                                    <input type="text" id="contactName" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="contactEmail">Email</label>
                                    <input type="email" id="contactEmail" name="email" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="contactMessage">Pesan</label>
                                <textarea id="contactMessage" name="message" class="form-control" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-accent btn-lg w-100 rounded-pill fs-6">Kirim pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <div class="container">
            <p class="mb-1">&copy; <?= date('Y') ?> yongz.Dev — dibuat oleh Riyandi.</p>
            <p class="mb-0"><a href="https://wa.me/6283177752520" target="_blank">Hubungi via WhatsApp</a></p>
        </div>
    </footer>

    <button class="btn-back-to-top shadow" id="backToTop" title="Kembali ke atas">
        <i class="fas fa-arrow-up"></i>
    </button>

    <button class="btn-theme shadow" id="themeToggle">
        <i class="fas fa-moon fs-5"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true, mirror: false });

        // Efek ngetik terminal di eyebrow hero
        const typedEl = document.getElementById('typedEyebrow');
        const typedText = '// riyandi · lombok, ntb';
        let typedIndex = 0;
        function typeChar() {
            if (typedIndex <= typedText.length) {
                typedEl.innerHTML = typedText.slice(0, typedIndex) + '<span class="typed-cursor"></span>';
                typedIndex++;
                setTimeout(typeChar, 60);
            }
        }
        typeChar();

        // Progress bar scroll
        const scrollProgress = document.getElementById('scrollProgress');
        window.addEventListener('scroll', () => {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrolled = docHeight > 0 ? (window.scrollY / docHeight) * 100 : 0;
            scrollProgress.style.width = scrolled + '%';
        });

        // Counter statistik: kehitung naik sekali pas kartu kelihatan di layar
        const statNumbers = document.querySelectorAll('.stat-number');
        const statObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.dataset.done) {
                    entry.target.dataset.done = 'true';
                    const target = parseInt(entry.target.dataset.count, 10);
                    const suffix = entry.target.dataset.suffix || '';
                    const duration = 1200;
                    const startTime = performance.now();
                    function step(now) {
                        const progress = Math.min((now - startTime) / duration, 1);
                        entry.target.textContent = Math.round(progress * target) + suffix;
                        if (progress < 1) requestAnimationFrame(step);
                    }
                    requestAnimationFrame(step);
                }
            });
        }, { threshold: 0.5 });
        statNumbers.forEach(el => statObserver.observe(el));

        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

        function highlightNav() {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 90;
                if (window.scrollY >= sectionTop) {
                    current = section.getAttribute('id');
                }
            });
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        }
        window.addEventListener('scroll', highlightNav);
        highlightNav();

        const backToTop = document.getElementById('backToTop');
        window.addEventListener('scroll', () => {
            backToTop.style.display = window.scrollY > 400 ? 'flex' : 'none';
        });
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;

        themeToggle.addEventListener('click', () => {
            if (html.getAttribute('data-bs-theme') === 'light') {
                html.setAttribute('data-bs-theme', 'dark');
                themeToggle.innerHTML = '<i class="fas fa-sun fs-5"></i>';
            } else {
                html.setAttribute('data-bs-theme', 'light');
                themeToggle.innerHTML = '<i class="fas fa-moon fs-5"></i>';
            }
        });
    </script>
</body>
</html>