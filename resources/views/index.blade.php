<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LPPTKA BKPRMI - Lembaga Pembinaan dan Pengembangan Taman Kanak-kanak Al-Qur'an</title>
    <meta name="description" content="LPPTKA BKPRMI - Lembaga Pembinaan dan Pengembangan Taman Kanak-kanak Al-Qur'an di bawah naungan Badan Komunikasi Pemuda Remaja Masjid Indonesia (BKPRMI)">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 120px 0 100px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.95;
            margin-bottom: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .hero-description {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 2;
        }
        
        .hero-icon {
            font-size: 12rem;
            opacity: 0.2;
            position: relative;
            z-index: 1;
        }
        
        .feature-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .feature-icon {
            font-size: 3.5rem;
            color: #667eea;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }
        
        .news-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 100px 0;
            position: relative;
        }
        
        .news-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to bottom, white, transparent);
        }
        
        .news-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            margin-bottom: 30px;
            overflow: hidden;
            background: white;
        }
        
        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .news-card .card-img-top {
            transition: transform 0.4s ease;
            height: 220px;
            object-fit: cover;
        }
        
        .news-card:hover .card-img-top {
            transform: scale(1.05);
        }
        
        .news-card .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            line-height: 1.4;
            color: #2c3e50;
        }
        
        .news-card .card-text {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #6c757d;
        }
        
        .news-card .badge {
            font-size: 0.8rem;
            padding: 0.5em 1em;
            border-radius: 20px;
        }
        
        .empty-news {
            text-align: center;
            padding: 80px 20px;
            color: #6c757d;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .empty-news i {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            opacity: 0.4;
            color: #667eea;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        .section-subtitle {
            font-size: 1.2rem;
            color: #6c757d;
            margin-bottom: 3rem;
        }
        
        .footer {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 80px 0 30px;
            position: relative;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to bottom, transparent, #2c3e50);
        }
        
        .footer h5 {
            color: #ecf0f1;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        
        .footer a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer a:hover {
            color: #667eea;
        }
        
        .social-links a {
            display: inline-block;
            width: 45px;
            height: 45px;
            line-height: 45px;
            text-align: center;
            background-color: #34495e;
            border-radius: 50%;
            margin-right: 15px;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        
        .social-links a:hover {
            background-color: #667eea;
            transform: translateY(-3px);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 30px;
            padding: 15px 35px;
            font-weight: 500;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .btn-outline-light {
            border-radius: 30px;
            padding: 15px 35px;
            font-weight: 500;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .btn-outline-light:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .contact-item {
            text-align: center;
            padding: 30px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .contact-item:hover {
            transform: translateY(-5px);
        }
        
        .contact-item i {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1.5rem;
        }
        
        .contact-item h5 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .contact-item p {
            color: #6c757d;
            margin: 0;
        }
        
        .navbar {
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.95) !important;
        }
        
        .navbar-nav .nav-link {
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover {
            color: #667eea !important;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .hero-icon {
                font-size: 8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand text-primary d-flex align-items-center" href="#">
                <span class="me-2" style="display:inline-block;width:32px;height:32px;">
                    <!-- SVG Logo Masjid + Buku -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="32" height="32">
                        <path d="M16 4L4 14h4v10h16V14h4L16 4z" fill="#667eea"/>
                        <rect x="10" y="18" width="12" height="6" rx="2" fill="#fff" stroke="#764ba2" stroke-width="2"/>
                        <circle cx="16" cy="12" r="2" fill="#764ba2"/>
                    </svg>
                </span>
                <span>LPPTKA BKPRMI</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#layanan">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#berita">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a class="btn btn-primary" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">LPPTKA BKPRMI</h1>
                    <p class="hero-subtitle">Lembaga Pembinaan dan Pengembangan Taman Kanak-kanak Al-Qur'an</p>
                    <p class="hero-description">Merupakan salah satu dari sembilan lembaga di bawah naungan Badan Komunikasi Pemuda Remaja Masjid Indonesia (BKPRMI) yang berkomitmen untuk meningkatkan kualitas pendidikan anak usia dini berbasis Al-Qur'an.</p>
                    <a href="#layanan" class="btn btn-light btn-lg me-3">
                        <i class="fas fa-info-circle me-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-children hero-icon"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="section-title">Tentang LPPTKA BKPRMI</h2>
                    <p class="section-subtitle">
                        LPPTKA BKPRMI adalah Lembaga Pembinaan dan Pengembangan Taman Kanak-kanak Al-Qur'an yang merupakan salah satu dari sembilan lembaga di bawah naungan Badan Komunikasi Pemuda Remaja Masjid Indonesia (BKPRMI). 
                        Kami berkomitmen untuk menciptakan lingkungan belajar yang aman, nyaman, dan mendukung pertumbuhan optimal anak usia dini berbasis nilai-nilai Islam dan Al-Qur'an.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="layanan" class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title">Layanan Kami</h2>
                    <p class="section-subtitle">Berbagai layanan yang kami tawarkan untuk mendukung pengembangan pendidikan anak usia dini berbasis Al-Qur'an</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-5">
                            <div class="feature-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <h5 class="card-title">Pengembangan Kurikulum</h5>
                            <p class="card-text">Mengembangkan kurikulum TK Al-Qur'an yang sesuai dengan kebutuhan dan tahap perkembangan anak usia dini berbasis nilai-nilai Islam.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-5">
                            <div class="feature-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <h5 class="card-title">Pelatihan Guru</h5>
                            <p class="card-text">Menyelenggarakan pelatihan dan pengembangan kompetensi guru TK Al-Qur'an yang berkualitas dan berakhlak mulia.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-5">
                            <div class="feature-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <h5 class="card-title">Pengelolaan Lembaga</h5>
                            <p class="card-text">Memberikan konsultasi dan bimbingan dalam pengelolaan lembaga pendidikan TK Al-Qur'an yang efektif dan sesuai syariah.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section id="berita" class="news-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title">Berita & Informasi</h2>
                    <p class="section-subtitle">Update terbaru seputar kegiatan dan informasi dari BKPRMI Makassar</p>
                </div>
            </div>
            
            <div class="row">
                @if($latestNews->count() > 0)
                    @foreach($latestNews as $news)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card news-card h-100">
                                @if($news->image)
                                    <img src="{{ asset('storage/' . $news->image) }}" 
                                         class="card-img-top" 
                                         alt="{{ $news->title }}">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                        <i class="fas fa-newspaper fa-4x text-muted"></i>
                                    </div>
                                @endif
                                <div class="card-body p-4">
                                    <h5 class="card-title">{{ $news->title }}</h5>
                                    <p class="card-text">
                                        {{ Str::limit($news->excerpt, 120) }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $news->published_at->format('d/m/Y') }}
                                        </small>
                                        <span class="badge bg-success">Published</span>
                                    </div>
                                    <a href="{{ route('news.show.public', $news) }}" class="btn btn-primary w-100">
                                        <i class="fas fa-readme me-2"></i>Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="empty-news">
                            <i class="fas fa-newspaper"></i>
                            <h4 class="mb-3">Belum Ada Berita</h4>
                            <p class="text-muted mb-4">
                                Saat ini belum ada berita atau informasi yang tersedia. 
                                Berita akan ditampilkan di sini setelah admin mengunggah konten melalui dashboard.
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tambah Berita
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="kontak" class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title">Hubungi Kami</h2>
                    <p class="section-subtitle">Silakan hubungi kami untuk informasi lebih lanjut</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <h5>Alamat</h5>
                        <p>Jl. Pendidikan No. 123<br>Makassar, Sulawesi Selatan</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <h5>Telepon</h5>
                        <p>+62 411 123456<br>+62 411 123457</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <h5>Email</h5>
                        <p>info@lpptka.id<br>admin@lpptka.id</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer mt-5 pt-5 pb-3" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: #fff;">
        <div class="container">
            <div class="row gy-4 align-items-stretch">
                <div class="col-lg-4 col-md-6 mb-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="me-2" style="display:inline-block;width:40px;height:40px;">
                                <!-- SVG Logo Masjid + Buku -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="40" height="40">
                                    <path d="M16 4L4 14h4v10h16V14h4L16 4z" fill="#667eea"/>
                                    <rect x="10" y="18" width="12" height="6" rx="2" fill="#fff" stroke="#764ba2" stroke-width="2"/>
                                    <circle cx="16" cy="12" r="2" fill="#764ba2"/>
                                </svg>
                            </span>
                            <h5 class="mb-0">LPPTKA BKPRMI</h5>
                        </div>
                        <p class="mb-3" style="color:#e0e0e0;">
                            Lembaga Pembinaan dan Pengembangan Taman Kanak-kanak Al-Qur'an di bawah naungan BKPRMI.
                        </p>
                        <ul class="list-unstyled mb-3">
                            <li><i class="fas fa-map-marker-alt me-2"></i>Jl. Pendidikan No. 123, Makassar</li>
                            <li><i class="fas fa-envelope me-2"></i>info@lpptka.id</li>
                            <li><i class="fas fa-phone me-2"></i>+62 411 123456</li>
                        </ul>
                    </div>
                    <div class="social-links mt-2">
                        <a href="#" class="me-2" title="Facebook" style="background:#3b5998;color:#fff;width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:50%;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="me-2" title="Twitter" style="background:#1da1f2;color:#fff;width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:50%;"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="me-2" title="Instagram" style="background:#e1306c;color:#fff;width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:50%;"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="YouTube" style="background:#ff0000;color:#fff;width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:50%;"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h6 class="mb-3">Layanan</h6>
                    <ul class="list-unstyled">
                        <li><a href="#layanan" class="text-light text-decoration-none">Pengembangan Kurikulum</a></li>
                        <li><a href="#layanan" class="text-light text-decoration-none">Pelatihan Guru</a></li>
                        <li><a href="#layanan" class="text-light text-decoration-none">Konsultasi</a></li>
                        <li><a href="#layanan" class="text-light text-decoration-none">Sertifikasi</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="mb-3">Informasi</h6>
                    <ul class="list-unstyled">
                        <li><a href="#tentang" class="text-light text-decoration-none">Tentang Kami</a></li>
                        <li><a href="#berita" class="text-light text-decoration-none">Berita</a></li>
                        <li><a href="#galeri" class="text-light text-decoration-none">Galeri</a></li>
                        <li><a href="#kontak" class="text-light text-decoration-none">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12 mb-4 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="mb-3">Newsletter</h6>
                        <p class="mb-2" style="color:#e0e0e0;">Dapatkan informasi terbaru dari kami</p>
                    </div>
                    <form class="d-flex flex-row flex-wrap gap-2">
                        <input type="email" class="form-control flex-grow-1" placeholder="Masukkan email Anda" required style="min-width:180px;max-width:300px;">
                        <button class="btn btn-primary d-flex align-items-center justify-content-center" type="submit" style="min-width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
            <hr class="my-4" style="border-color:rgba(255,255,255,0.2);">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0" style="color:#e0e0e0;">&copy; {{ date('Y') }} LPPTKA BKPRMI. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-light me-3 text-decoration-none">Privacy Policy</a>
                    <a href="#" class="text-light me-3 text-decoration-none">Terms of Service</a>
                    <a href="#" class="text-light text-decoration-none">Cookie Policy</a>
                </div>
            </div>
        </div>
        <style>
            @media (max-width: 991px) {
                .footer .row > div {
                    margin-bottom: 2rem !important;
                }
                .footer .social-links {
                    margin-bottom: 1rem;
                }
            }
            @media (max-width: 767px) {
                .footer .row {
                    flex-direction: column !important;
                }
                .footer .row > div {
                    margin-bottom: 1.5rem !important;
                }
                .footer .social-links {
                    justify-content: flex-start !important;
                }
                .footer .d-flex.align-items-center {
                    justify-content: flex-start !important;
                }
            }
        </style>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Smooth Scrolling -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow');
            } else {
                navbar.classList.remove('shadow');
            }
        });
    </script>
</body>