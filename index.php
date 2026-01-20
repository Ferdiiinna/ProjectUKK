<?php
session_start();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan SMK</title>
    <link rel="icon" type="image/x-icon" href="asset/img/IconSMK.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        .bg-theme {
            background: linear-gradient(135deg, #2C3E50 0%, #4CA1AF 100%);
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('asset/img/background.jpg');
            background-size: cover;
            background-position: center;
            height: 60vh;
            display: flex;
            align-items: center;
            color: white;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .feature-icon {
            font-size: 3rem;
            color: #4CA1AF;
        }

        .service-card {
            transition: all 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
        }

        .footer {
            background: linear-gradient(135deg, #2C3E50 0%, #4CA1AF 100%);
            color: #ffffff;
            padding-top: 5rem;
            padding-bottom: 2rem;
            margin-top: auto;
            position: relative;
        }

        .footer a {
            color: #a0aec0;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer a:hover {
            color: #4CA1AF;
            padding-left: 8px;
        }

        .footer h4 {
            color: #ffffff;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 15px;
        }

        .footer h4::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 3px;
            background: #4CA1AF;
            border-radius: 2px;
        }

        .footer ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer ul li {
            margin-bottom: 1rem;
        }

        .social-links {
            gap: 15px;
        }

        .social-links a {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .social-links a:hover {
            background: #4CA1AF;
            transform: translateY(-5px);
            padding-left: 0;
            border-color: #4CA1AF;
            box-shadow: 0 5px 15px rgba(76, 161, 175, 0.4);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 2rem;
            margin-top: 4rem;
        }

        .footer-logo-text {
            background: linear-gradient(to right, #fff, #4CA1AF);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Mobile Responsive Adjustments */
        @media (max-width: 768px) {
            .hero-section {
                min-height: 50vh;
                padding: 3rem 0;
                display: flex;
                align-items: center;
            }

            .display-4 {
                font-size: 2rem;
            }

            .lead {
                font-size: 1rem;
            }

            .footer {
                padding-top: 3rem;
                text-align: left;
            }

            .footer-info,
            .footer-links,
            .footer-contact {
                margin-bottom: 2rem;
            }

            .footer-bottom {
                text-align: center;
                margin-top: 1rem;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-theme sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="asset/img/IconSMK.png" alt="Logo" width="40" height="40" class="d-inline-block align-text-top me-2">
                PerpustakaanSMK
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="buku.php">Daftar Buku</a>
                    </li>
                    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas' || $_SESSION['role'] == 'siswa' || $_SESSION['role'] == 'guru')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="peminjaman.php">Peminjaman</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="pengembalian.php">Pengembalian</a>
                        </li>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="akun.php">Akun</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="d-flex">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Selamat Datang di Perpustakaan SMK</h1>
            <p class="lead mb-4">Temukan ribuan koleksi buku untuk menunjang pembelajaran dan wawasanmu.</p>
            <a href="buku.php" class="btn btn-primary btn-lg px-4 gap-3">Lihat Daftar Buku</a>
        </div>
    </section>

    <!-- Layanan Kami Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-2">Layanan Kami</h2>
                <p class="text-success fw-semibold">Layanan Pemustaka dan Kunjungan</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="buku.php" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 service-card">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="service-icon bg-primary bg-opacity-10 rounded-3 p-3 me-3">
                                    <i class="bi bi-book-half fs-3 text-primary"></i>
                                </div>
                                <h5 class="mb-0 fw-semibold text-dark">Katalog Digital</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="<?php echo isset($_SESSION['user_id']) ? 'peminjaman.php' : 'login.php'; ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 service-card">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="service-icon bg-success bg-opacity-10 rounded-3 p-3 me-3">
                                    <i class="bi bi-bookmark-check fs-3 text-success"></i>
                                </div>
                                <h5 class="mb-0 fw-semibold text-dark">Peminjaman Buku</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="<?php echo isset($_SESSION['user_id']) ? 'pengembalian.php' : 'login.php'; ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 service-card">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="service-icon bg-info bg-opacity-10 rounded-3 p-3 me-3">
                                    <i class="bi bi-arrow-return-left fs-3 text-info"></i>
                                </div>
                                <h5 class="mb-0 fw-semibold text-dark">Pengembalian Buku</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="buku.php" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 service-card">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="service-icon bg-warning bg-opacity-10 rounded-3 p-3 me-3">
                                    <i class="bi bi-star-fill fs-3 text-warning"></i>
                                </div>
                                <h5 class="mb-0 fw-semibold text-dark">Ulasan & Rating</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#populer" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 service-card">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="service-icon bg-danger bg-opacity-10 rounded-3 p-3 me-3">
                                    <i class="bi bi-fire fs-3 text-danger"></i>
                                </div>
                                <h5 class="mb-0 fw-semibold text-dark">Koleksi Terbaru</h5>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#lokasi" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 service-card">
                            <div class="card-body p-4 d-flex align-items-center">
                                <div class="service-icon bg-secondary bg-opacity-10 rounded-3 p-3 me-3">
                                    <i class="bi bi-geo-alt-fill fs-3 text-secondary"></i>
                                </div>
                                <h5 class="mb-0 fw-semibold text-dark">Lokasi Perpustakaan</h5>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4">
                        <div class="card-body">
                            <i class="bi bi-book feature-icon mb-3"></i>
                            <h3 class="card-title h4">Koleksi Lengkap</h3>
                            <p class="card-text">Tersedia berbagai jenis buku pelajaran, fiksi, dan referensi umum.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4">
                        <div class="card-body">
                            <i class="bi bi-laptop feature-icon mb-3"></i>
                            <h3 class="card-title h4">Akses Digital</h3>
                            <p class="card-text">Mudah mencari dan meminjam buku melalui sistem informasi perpustakaan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4">
                        <div class="card-body">
                            <i class="bi bi-clock-history feature-icon mb-3"></i>
                            <h3 class="card-title h4">Layanan Cepat</h3>
                            <p class="card-text">Proses peminjaman dan pengembalian yang cepat dan efisien.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery/Recent Books Section -->
    <section class="py-5 bg-light" id="populer">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Buku Populer</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Book 1">
                        <div class="card-body">
                            <h5 class="card-title">Laskar Pelangi</h5>
                            <p class="card-text text-muted">Andrea Hirata</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Book 2">
                        <div class="card-body">
                            <h5 class="card-title">Dunia Sophie</h5>
                            <p class="card-text text-muted">Jostein Gaarder</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1532012197267-da84d127e765?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Book 3">
                        <div class="card-body">
                            <h5 class="card-title">Bumi Manusia</h5>
                            <p class="card-text text-muted">Pramoedya Ananta Toer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section class="py-5" id="lokasi">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Lokasi Kami</h2>
                <div style="width: 60px; height: 3px; background: #4CA1AF; margin: 10px auto;"></div>
                <p class="text-muted">Kunjungi kami untuk layanan perpustakaan terbaik</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100 bg-theme text-white">
                        <div class="card-body p-4">
                            <h4 class="mb-4 fw-bold">Kontak Info</h4>
                            <div class="d-flex mb-4 align-items-center">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px; color: #2C3E50;">
                                    <i class="bi bi-geo-alt-fill fs-5"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 fw-semibold">Alamat</h6>
                                    <p class="small mb-0 text-white-50">Jl. Raya Pusakanagara No. 154, Subang</p>
                                </div>
                            </div>
                            <div class="d-flex mb-4 align-items-center">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px; color: #2C3E50;">
                                    <i class="bi bi-telephone-fill fs-5"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 fw-semibold">Telepon</h6>
                                    <p class="small mb-0 text-white-50">0853-1630-4614</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px; color: #2C3E50;">
                                    <i class="bi bi-envelope-fill fs-5"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 fw-semibold">Email</h6>
                                    <p class="small mb-0 text-white-50">smknpusakanagara@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm overflow-hidden h-100 rounded-4">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.8524674758774!2d107.8710344747511!3d-6.283113993705763!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e694fed4e4358bf%3A0xc0ad2e602269f849!2sSMK%20Negeri%201%20Pusakanagara!5e0!3m2!1sid!2sid!4v1701912345678!5m2!1sid!2sid" width="100%" height="100%" style="border:0; min-height: 400px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <footer class="footer">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-5 col-md-12 footer-info">
                    <a href="index.php" class="d-flex align-items-center mb-4 text-decoration-none">
                        <img src="asset/img/IconSMK.png" alt="Logo" width="40" height="40" class="me-2">
                        <span class="fs-4 fw-bold footer-logo-text">Perpustakaan SMK</span>
                    </a>
                    <p class="mb-4 text-white-50" style="max-width: 400px;">
                        Jalan Raya Pusakanagara No. 154, Pusakaratu, <br>
                        Kec. Pusakanagara, Kabupaten Subang, <br>
                        Jawa Barat 41255
                    </p>
                    <div class="social-links d-flex mt-4">
                        <a href="https://www.facebook.com/smkn1pusakanagra" target="_blank"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.instagram.com/smkn1pusakanagara/" target="_blank"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.youtube.com/@smkn1pusakanagaraofficial719" target="_blank"><i class="bi bi-youtube"></i></a>
                        <a href="https://www.tiktok.com/@smkn.1.pusakanaga8" target="_blank"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 footer-links">
                    <h4>Tautan Cepat</h4>
                    <ul>
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="buku.php">Daftar Buku</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas'): ?>
                                <li><a href="peminjaman.php">Peminjaman</a></li>
                                <li><a href="pengembalian.php">Pengembalian</a></li>
                            <?php endif; ?>
                        <?php else: ?>
                            <li><a href="login.php">Login Anggota</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6 footer-contact">
                    <h4>Hubungi Kami</h4>
                    <p class="text-white-50 mb-2"><i class="bi bi-telephone me-2"></i> 0853-1630-4614</p>
                    <p class="text-white-50 mb-2"><i class="bi bi-envelope me-2"></i> smknpusakanagara@gmail.com</p>
                    <p class="text-white-50"><i class="bi bi-geo-alt me-2"></i> Subang, Jawa Barat</p>
                </div>
            </div>
        </div>

        <div class="container footer-bottom text-center">
            <div class="copyright mb-2">
                &copy; Copyright <strong><span>SMKN 1 PUSAKANAGARA</span></strong>. All Rights Reserved
            </div>
            <div class="credits text-white-50" style="font-size: 0.85rem;">
                Designed by Tim IT SMKN 1 Pusakanagara
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>

</html>