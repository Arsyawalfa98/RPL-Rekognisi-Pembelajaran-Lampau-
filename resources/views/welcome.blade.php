<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RPL - PGRI Adi Buana Surabaya</title>
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link rel="icon" href="{{ Storage::disk('private')->url('files/unipalogoterbarux.png') }}">
    <style>
        /* Base Styles */
        html {
            scroll-behavior: smooth;
        }

        /* Layout & Container */
        .container-fluid {
            padding-left: 0;
            padding-right: 15px;
        }

        @media (min-width: 768px) {
            .container-fluid {
                padding-left: 30px;
                padding-right: 30px;
            }
        }

        /* Header & Navigation */
        .top-bar {
            background-color: #1a4789;
            padding: 10px 0;
        }

        .header-logo {
            height: 15px;
            width: auto;
            transition: height 0.3s ease;
        }

        .main-header {
            background-color: #ffd700;
            min-height: 45px;
            position: relative;
            z-index: 1000;
        }

        .main-nav {
            display: flex;
            align-items: center;
            margin-left: 0;
        }

        .nav-link {
            font-weight: 700;
            color: #1a4789 !important;
            padding: 12px 15px;
        }

        /* Mobile Menu */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            padding: 8px;
            margin-left: 10px;
            cursor: pointer;
        }

        .mobile-menu-toggle i {
            font-size: 24px;
            color: #1a4789;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(26, 71, 137, 0.8), rgba(26, 71, 137, 0.95)); 
                        /* url('/path/to/pattern.png'); Bisa tambahkan subtle pattern */
            background-size: cover;
            background-position: center;
            padding: 200px 0;
            color: white;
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
            background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 60%);
            pointer-events: none;
        }

        .hero-section h1 {
            font-size: 2.5rem;
            font-weight: 600;
            line-height: 1.4;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s ease-out;
        }

        /* Animasi untuk text */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .hero-section {
                padding: 150px 0;
            }
            
            .hero-section h1 {
                font-size: 2rem;
            }
        }

        /* Content Sections */
        .content-section {
            padding: 40px 0;
        }

        .section-title {
            font-size: 2rem;
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #1a4789, #ffd700);
            border-radius: 2px;
        }

        /* Prodi Grid */
        .prodi-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .prodi-section {
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .prodi-items {
            display: grid;
            gap: 1rem;
        }

        .prodi-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: #daecff;
            border-radius: 6px;
            transition: transform 0.2s ease;
            font-weight: bold;
            /* Tambahkan properti ini */
        }

        .prodi-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .prodi-name {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .fakultas {
            font-size: 0.85rem;
            color: #1a4789;
            text-transform: uppercase;
        }

        .prodi-link {
            color: #1a4789;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            background: #e9ecef;
            transition: all 0.3s ease;
        }

        .prodi-link:hover {
            background: #1a4789;
            color: white;
        }

        .prodi-link i {
            margin-right: 0.5rem;
        }

        @media (max-width: 768px) {
            .prodi-item {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .prodi-name {
                margin-bottom: 0.5rem;
            }
        }

        /* Cards */
        .card {
            max-width: 90%;
            /* Lebar card lebih besar */
            margin: 0 auto;
            /* Tengahkan card */
            padding: 20px;
            /* Tambahkan padding agar lebih rapi */
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }
        .card.shadow {
            border: none;
            border-radius: 15px;
            background: linear-gradient(145deg, #ffffff, #f5f5f5);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .card.shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Footer */
        footer {
            background-color: #1a4789;
            color: white;
            padding: 40px 0 20px;
        }

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(26, 71, 137, 0.9);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .back-to-top.active {
            opacity: 1;
            color: white;
            visibility: visible;
        }

        /* Authentication Buttons */
        .auth-buttons {
            display: flex;
            gap: 0.5rem;
        }

        /* Mobile Styles */
        @media (max-width: 767px) {

            /* Header & Logo */
            .header-logo {
                height: 40px;
                display: block;
                margin: 0 auto;
            }

            /* Mobile Navigation */
            .mobile-menu-toggle {
                display: block !important;
                position: absolute;
                left: 15px;
                top: 50%;
                transform: translateY(-50%);
                z-index: 1001;
            }

            .main-header {
                padding: 10px 0;
            }

            .main-nav {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background-color: #ffd700;
                flex-direction: column;
                padding: 0;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            }

            .main-nav.active {
                display: flex !important;
            }

            .nav-link {
                width: 100%;
                text-align: center;
                border-bottom: 1px solid rgba(26, 71, 137, 0.1);
            }

            .nav-separator {
                display: none;
            }

            /* Mobile Content */
            .hero-section h1 {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.75rem;
            }

            .content-text {
                font-size: 1rem;
                line-height: 1.8;
                margin-bottom: 20px;
                padding: 0 15px;
                position: relative;
            }

            .content-text ul {
                padding-left: 20px;
            }

            .content-text li {
                margin-bottom: 15px;
                position: relative;
                padding-left: 25px;
            }
            .content-text li:before {
                content: '•';
                color: #1a4789;
                position: absolute;
                left: 0;
                font-weight: bold;
            }
            .card:hover .section-title:after {
                width: 120px;
                transition: width 0.3s ease;
            }

            .btn-primary {
                background: linear-gradient(45deg, #1a4789, #2196f3);
                border: none;
                padding: 10px 30px;
                border-radius: 25px;
                box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
                transition: all 0.3s ease;
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(33, 150, 243, 0.4);
            }
            section.py-3 {
                background: linear-gradient(135deg, rgba(26, 71, 137, 0.05) 0%, rgba(255, 215, 0, 0.05) 100%);
                border-radius: 15px;
                margin: 20px 0;
                padding: 30px 0;
            }

            .content-text.text-justify {
                border-left: 3px solid #ffd700;
                padding-left: 20px;
                margin-left: 10px;
            }
            .card-body {
                padding: 1rem;
            }

            /* Mobile Footer */
            footer .col-md-4 {
                margin-bottom: 30px;
                text-align: center;
            }

            .auth-buttons {
                justify-content: center;
                margin-top: 10px;
            }

            .container-fluid {
                padding-left: 15px;
                padding-right: 15px;
            }
        }

        @media (min-width: 768px) {
            .header-logo {
                height: 70px;
            }

            .prodi-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .banner {
            background-color: #002B5B;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .banner-content {
            color: white;
        }

        .banner-title {
            color: #FFD700;
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .banner-subtitle {
            color: white;
            font-size: 18px;
            margin: 5px 0 0 0;
        }

        .banner-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-custom {
            display: inline-block;
            padding: 10px 30px;
            background-color: transparent;
            border: 2px solid #FFD700;
            color: #FFD700;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #FFD700;
            color: #002B5B;
        }

        .btn-register {
            background-color: #FFD700;
            color: #002B5B;
        }

        .btn-register:hover {
            background-color: #F0C000;
            border-color: #F0C000;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .banner {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }

            .banner-content {
                margin-bottom: 50px;
            }

            .banner-title {
                font-size: 20px;
            }

            .banner-subtitle {
                font-size: 16px;
            }

            .banner-buttons {
                margin-top: 10px;
            }

            .btn-custom {
                padding: 8px 20px;
            }
        }

        .texed h3 {
            padding: 10px;
            color: white;
            font-weight: bold;
            /* Membuat judul tebal */
            font-size: 1.3rem;
            /* Ukuran font judul lebih besar */
        }

        .texed p {
            padding: 10px;
            color: white;
            font-size: 1rem;
            /* Ukuran font deskripsi lebih besar */
        }

        .align-items-center {
            font-size: 15px;
        }

        .text-justify {
            color: #002B5B;
            font-size: 15px;
            font-weight: bold;
            /* Tambahkan properti ini */
        }

        .text-center {
            color: #002B5B;
        }

        .h1,
        h1 {
            color: white;
        }

        .jumbotron-footer {
            background-color: #2e4282;
            background-image: url(https://unipasby.ac.id/assets/img/background/gedung-footer-gradient.png);
            background-repeat: no-repeat;
            background-position: bottom;
            padding-bottom: 100px;
            padding-top: 10px;
        }

        .section-line {
            padding: 1rem 0;
            background-color: #fff;
            border-top: 20px solid #ffe400;
        }


    </style>
</head>

<body>

    <div class="top-bar">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo-container">
                    <img src="{{ Storage::disk('private')->url('files/unipalogoterbaru.png') }}" alt="Logo"
                        class="header-logo">
                </div>
                @if (Route::has('login'))
                    <div class="auth-buttons">
                        @auth
                            <a href="{{ url('/home') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-light btn-sm">Daftar</a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- Update header section -->
    <header class="main-header">
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between">
                <button type="button" class="mobile-menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <nav class="main-nav">
                    <a class="nav-link" href="#home">Home</a>
                    <span class="nav-separator">|</span>
                    <a class="nav-link" href="#prodi">Program Studi</a>
                    <span class="nav-separator">|</span>
                    <a class="nav-link" href="#kerjasama">Kerja Sama Institusi Atau Perusahaan</a>
                    <span class="nav-separator">|</span>
                    <a class="nav-link" href="#pengertian">Peraturan</a>
                    <span class="nav-separator">|</span>
                    <a class="nav-link" href="#syarat">Persyaratan</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1>Pendaftaran Mahasiswa Baru Jalur Rekognisi Pembelajaran Lampau<br>(RPL)<br>Universitas PGRI Adi
                        Buana Surabaya</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Area -->
    <main class="content-section" style="background-color: #e2e2e2;">
        <div class="container">
            <div class="banner">
                <div class="banner-content">
                    <h1 class="banner-title">Penerimaan Mahasiswa Baru</h1>
                    <h2 class="banner-subtitle">Universitas PGRI Adi Buana Surabaya</h2>
                </div>
                <div class="banner-buttons">
                    <a href="{{ route('login') }}" class="btn-custom">Login</a>
                    <a href="{{ route('register') }}" class="btn-custom btn-register">Daftar</a>
                </div>
            </div>
        </div>
        <br>
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-lg-4 p-0 m-0 order-1 order-sm-1 order-lg-1"
                    onclick="window.location.href = '#';" style="cursor: pointer; background-color: #ffc200;">
                    <div class="texed" style="color: var(--primary-unipa); background-color: var(--accent-unipa);">
                        <h3 style="white-space: wrap;">Pendidikan</h3>
                        <p>Universitas PGRI Adi Buana Surabaya memiliki 6 Fakultas,1 Sekolah Pascasarjana dan 2 Kampus
                            PSDKU.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 p-0 m-0 order-4 order-sm-3 order-lg-2"
                    onclick="window.location.href = 'https://lppm.unipasby.ac.id';" style="cursor: pointer;">
                    <div class=" img-hover-zoom img-hover-zoom--xyz" style="height: 250px !important;">
                        <img style="height: 100%; width: 100%; object-fit: cover" loading="lazy"
                            src="https://unipasby.ac.id//img-meta.php?width=720&height=720&url=https://unipasby.ac.id//assets/img/tri-dharma/Riset-Thumb.png"
                            alt="Image-1">
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 p-0 m-0 order-5 order-sm-5 order-lg-3"
                    onclick="window.location.href = 'https://lppm.unipasby.ac.id';"
                    style="cursor: pointer; background-color: #ffc200;">
                    <div class="texed">
                        <h3 style="white-space: wrap;">Pengabdian</h3>
                        <p>Pengabdian kepada masyarakat yang dilakukan oleh dosen melibatkan mahasiswa secara
                            interdisipliner, institusional, dan kemitraan sebagai salah satu wujud dari tridharma
                            perguruan tinggi.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 p-0 m-0 order-2 order-sm-2 order-lg-4"
                    onclick="window.location.href = '#';" style="cursor: pointer;">
                    <div class=" img-hover-zoom img-hover-zoom--xyz" style="height: 250px !important;">
                        <img style="height: 100%; width: 100%; object-fit: cover" loading="lazy"
                            src="https://unipasby.ac.id//img-meta.php?width=720&height=720&url=https://unipasby.ac.id//assets/img/tri-dharma/Pendidikan-Thumb.png"
                            alt="Image-3">
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 p-0 m-0 order-3 order-sm-4 order-lg-5"
                    onclick="window.location.href = 'https://lppm.unipasby.ac.id';"
                    style="cursor: pointer;background-color: #042b58;">
                    <div class="texed" style="color: var(--accent-unipa); background-color: var(--primary-unipa);">
                        <h3 style="white-space: wrap;">Riset & Inovasi</h3>
                        <p>Menghasilkan berbagai hasil riset dan teknologi tepat guna yang memiliki dampak langsung
                            kepada masyarakat dalam rangka berkontribusi untuk pembangunan bangsa.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 p-0 m-0 order-6 order-sm-6 order-lg-6"
                    onclick="window.location.href = 'https://lppm.unipasby.ac.id';" style="cursor: pointer;">
                    <div class=" img-hover-zoom img-hover-zoom--xyz" style="height: 250px !important;">
                        <img style="height: 100%; width: 100%; object-fit: cover" loading="lazy"
                            src="https://unipasby.ac.id//img-meta.php?width=720&height=720&url=https://unipasby.ac.id//assets/img/tri-dharma/Pengabdian-Thumb.png"
                            alt="Image-5">
                    </div>
                </div>
            </div>
        </div>
        <!-- Prodi Section -->
        <section id="prodi" class="py-5">
            <div class="container">
                <div class="prodi-section">
                    <h2 class="section-title text-center"><b>PROGRAM STUDI</b></h2>
                    <div class="prodi-grid">
                        <!-- Baris 1 -->
                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS EKONOMI & BISNIS</div> --}}
                            <div class="program">Manajemen (S1)</div>
                            <a href="https://manajemen.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS EKONOMI & BISNIS</div> --}}
                            <div class="program">Akuntansi (S1)</div>
                            <a href="https://akuntansi.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS TEKNIK</div> --}}
                            <div class="program">Teknik Industri (S1)</div>
                            <a href="https://ti.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS ILMU PENDIDIKAN</div> --}}
                            <div class="program">Pendidikan Bahasa Indonesia (S1)</div>
                            <a href="https://pbi.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS ILMU PENDIDIKAN</div> --}}
                            <div class="program">Bimbingan Konseling (S1)</div>
                            <a href="https://bk.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Matematika (S1)</div>
                            <a href="https://pendmat.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Bahasa Inggris (S1)</div>
                            <a href="https://englishedu.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Pancasila dan Kewarganegaraan (S1)</div>
                            <a href="https://ppkn.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Vokasional Kesejahteraan Keluarga (S1)</div>
                            <a href="https://pvkk.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Jasmani (S1)</div>
                            <a href="https://penjas.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Guru Sekolah Dasar (S1)</div>
                            <a href="https://pgsd.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Guru Pendidikan Anak Usia Dini (S1)</div>
                            <a href="https://pgpaud.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Khusus (S1)</div>
                            <a href="https://pkh.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Bahasa Inggris (Kampus Blitar) (S1)</div>
                            <a href="#" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Matematika (Kampus Blitar) (S1)</div>
                            <a href="#" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Biologi (S1)</div>
                            <a href="https://biologi.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Statistika (S1)</div>
                            <a href="https://statistika.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Teknik Lingkungan (S1)</div>
                            <a href="https://tl.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Teknik Elektro (S1)</div>
                            <a href="https://te.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Teknik Perencanaan Wilayah Kota (S1)</div>
                            <a href="https://pwk.unipasby.ac.id" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                        <div class="prodi-item">
                            {{-- <div class="fakultas">FAKULTAS KEGURUAN</div> --}}
                            <div class="program">Pendidikan Jasmani (S2)</div>
                            <a href="#" class="btn-kunjungi">
                                <i class="fas fa-link"></i> Kunjungi
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- Kerjasama Section -->
        <section id="kerjasama" class="py-2">
            <div class="container">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="text-center mb-4"><b>KERJA SAMA INSTITUSI ATAU PERUSAHAAN</b></h3>
                        <p class="content-text text-justify">Harga Spesial bagi Lembaga/Institusi/Perusahaan yang
                            ingin mendaftarkan karyawannya dalam Paket Grup Perusahaan untuk Program RPL dengan masa
                            studi lebih cepat dan tentunya masih dapat melanjutkan kuliah sambil bekerja.</p>
                        <p class="content-text text-justify">Informasi lebih lanjut silakan kontak Kami!</p>
                        <div class="text-center">
                            <a href="https://s.id/kaprodiadibuana" target="_blank" class="btn btn-primary">Kontak
                                Kami</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Pengertian Section -->
        <section id="pengertian" class="py-2">
            <div class="container">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="section-title text-center"><b>PERATURAN</b></h2>
                        <p class="content-text text-justify">
                            Rekognisi Pembelajaran Lampau yang selanjutnya disingkat RPL adalah pengakuan atas capaian
                            pembelajaran seseorang yang diperoleh dari pendidikan formal, nonformal, informal, dan/atau
                            pengalaman kerja sebagai dasar untuk melanjutkan pendidikan formal dan untuk melakukan
                            penyetaraan dengan kualifikasi tertentu.
                        </p>
                        <p class="content-text text-justify">
                            Program ini ditujukan bagi masyarakat yang sudah bekerja di dunia Pendidikan, swasta, dan
                            pemerintah atau perusahaan. Pendidikan ditempuh dalam waktu yang lebih cepat karena adanya
                            konversi SKS melalui pendidikan formal dan non formal sebelumnya. Program RPL ini bertujuan
                            untuk meningkatkan akses masyarakat untuk mengikuti pendidikan tinggi. Selain itu,
                            masyarakat yang telah memiliki pengalaman kerja dapat mengajukan hasil belajar yang telah
                            dimiliki untuk memperoleh kredit akademik sehingga masa studi lebih cepat.
                        </p>
                        <p class="content-text text-justify">
                            <b>Dasar Hukum:</b><br><br>
                            1. Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional<br><br>
                            2. Undang-Undang RI Nomor 14 Tahun 2005 tentang Guru dan Dosen<br><br>
                            3. Peraturan Pemerintah RI Nomor 37 Tahun 2009 tentang Dosen<br><br>
                            4. Undang-Undang RI Nomor 12 Tahun 2012 tentang Pendidikan Tinggi<br><br>
                            5. Peraturan Mendikbud RI Nomor 73 Tahun 2013 tentang Penerapan Kerangka Kualifikasi
                            Nasional Indonesia Bidang &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pendidikan Tinggi<br><br>
                            6. Peraturan Pemerintah RI Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi dan
                            Pengelolaan Perguruan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tinggi<br><br>
                            7. Keputusan Direktur Jenderal Pembelajaran dan Kemahasiswaan Kemenristekdikti RI Nomor:
                            123/B/SK/2017 tentang &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pedoman Tata Cara Penyelenggaraan
                            Rekognisi Pembelajaran Lampau<br><br>
                            8. Permendikbud RI Nomor 3 Tahun 2020 tentang Standar Nasional Pendidikan Tinggi<br><br>
                            9. Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Republik Indonesia Nomor
                            41 Tahun 2021 Tentang &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rekognisi Pembelajaran Lampau<br><br>
                            10. SK Mendikbud RI Nomor: 047/D/O/1998 tentang Universitas PGRI Adi Buana Surabaya<br><br>
                            11. Statuta Universitas PGRI Adi Buana Surabaya Tahun 2019<br><br>
                            12. SK Rektor Universitas PGRI Adi Buana Surabaya Nomor: 073/SK/V/2021 tentang Pemberlakuan
                            Program Rekognisi &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pembelajaran Lampau (RPL) Universitas PGRI Adi Buana Surabaya<br><br>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Syarat Section -->
        <section id="syarat" class="py-3">
            <div class="container">
                <div class="card shadow ">
                    <div class="card-body">
                        <h2 class="section-title text-center"><b>PERSYARATAN</b></h2>
                        <p class="content-text text-justify">Persyaratan Mahasiswa RPL:</p>
                        <p class="content-text text-justify">
                            a. Memiliki pengalaman kerja paling sedikit 2 (dua) tahun sesuai program studi yang
                            dituju<br><br>
                            b. Melengkapi dokumen pendidikan formal yang terdiri atas:<br><br>
                            &nbsp;&nbsp;&nbsp;&nbsp;- Ijazah minimal SMA/Sederajat dan/atau surat keterangan pernah kuliah<br><br>
                            &nbsp;&nbsp;&nbsp;&nbsp;- Transkrip dengan skala nilai (bagi lulusan D1/D2/D3/D4/S1 atau pernah
                            kuliah)<br><br>
                            &nbsp;&nbsp;&nbsp;- Sertifikat Akreditasi Program Studi dari Perguruan Tinggi sebelumnya pada tahun
                            kuliah (akreditasi minimal C dan telah &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;menghasilkan lulusan)<br><br>
                            &nbsp;&nbsp;&nbsp;&nbsp;- Deskripsi/Capaian Pembelajaran Mata Kuliah yang pernah ditempuh<br><br>
                            c. Portofolio tentang pengalaman pekerjaan yang telah dilakukan dan/atau hasil karya yang
                            membuktikan kompetensi yang &nbsp;&nbsp;&nbsp;&nbsp;dimiliki dari pimpinan tempat kerja sebelumnya<br><br>
                            d. Pernyataan dari pimpinan tempat kerja mengenai status pegawai yang meliputi: riwayat
                            jabatan, bidang pekerjaan, lama &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;bekerja, dan kinerja<br><br>
                            e. Sertifikat kompetensi (bila ada)<br><br>
                            f. Persyaratan tambahan dari fakultas/program studi tujuan (bila ada)<br><br>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-3">
            <div class="container">
                <div class="row mt-5">
                    <div class="col-12 col-md-6">

                        <div class="d-flex mt-2" style=" align-items: baseline; gap: 10px;">
                            <h3 style="font-weight: 900; color: #042b58; flex-shrink: 1;">Tentang Adi Buana
                            </h3>
                            <div style="flex-grow: 4;">
                                <div
                                    style="width: 100%; height: 3px; background-color: #ffc200; border-radius: 2px;">
                                </div>
                            </div>
                            <a href="#"
                                style="color: #042b58; font-weight: 500; font-size:large; padding: 10px 0 10px 10px">
                                <i style="white-space: nowrap;"><b></b></i>
                            </a>
                        </div>
                        <p style="text-align: justify; font-size: 1.1rem; font-weight: 600; color:#002B5B" >
                            Sejak tahun 1971 Universitas PGRI Adi Buana Surabaya
                            di bawah naungan PPLP PT PGRI Surabaya telah melahirkan ribuan tenaga profesional,
                            sarjana hingga magister melalui berbagai kegiatan pengembangan softskill dan
                            hardskill didukung dengan fasilitas yang representatif.
                            Turut andil dalam program Merdeka Belajar Kampus Merdeka (MBKM) dan bekerjasama
                            dengan berbagai Instansi Swasta maupun Pemerintahan hingga Start-up.
                        </p>
                    </div>
                    <div class="col-12 col-md-6">
                        <iframe width="100%" height="315" src="https://www.youtube.com/embed/5yvHWTCFWuk?si=JlOS52RoHSWSjtSq" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </section>
        <div class="section-line"></div>
    </main>

    <!-- Footer -->
    <footer class="jumbotron-footer">
        <div class="container">
            <div class="row" style="margin: auto;">
                <div class="col-md-6">
                    <img loading="lazy" src="{{ Storage::disk('private')->url('files/unipalogoterbaru.png') }}"
                        alt="." class="w-75">

                    <br><br>

                    <br><br>
                    <i style="margin: auto;">
                        <span
                            style="text-align: center; color: #002B5B; background: #fedc00 !important; padding: 5px;">
                            Kampus Semangat PAGI (Peduli, Amanah, Gigih, dan Inovatif)
                        </span>

                    </i>
                    <p class="pt-3 pt-md-4 text-white">
                        Jl. Dukuh Menanggal XII Kota Surabaya
                        <br>
                        Email: adibuana@unipasby.ac.id
                        <br>
                        Telp : (031) 8281181
                    </p>
                </div>
                {{-- <div class="col-md-6 text-white">
                    <div class="logo-footer-container">
                        <img loading="lazy" class="logo-footer-img"
                            src="https://unipasby.ac.id//assets/img/logo-footer/Logo-PPLP.png"
                            alt="PPLP PT PGRI ADI BUANA SUARABAYA" title="PPLP PT PGRI ADI BUANA SUARABAYA"
                            style="height: 50px !important;">
                        <img loading="lazy" class="logo-footer-img"
                            src="https://unipasby.ac.id//assets/img/logo-footer/Logo-Usada-Buana.png"
                            alt="Klinik Usada Adi Buana" title="Klinik Usada Adi Buana"
                            style="height: 50px !important;">
                        <img loading="lazy" class="logo-footer-img"
                            src="https://unipasby.ac.id//assets/img/logo-footer/LSP-white.png"
                            alt="Lembaga Sertifikasi Profesi" title="Lembaga Sertifikasi Profesi"
                            style="height: 50px !important;">
                        <img loading="lazy" class="logo-footer-img"
                            src="https://unipasby.ac.id//assets/img/logo-footer/Logo-Celia-White.png" alt="CELIA"
                            title="CELIA" style="height: 50px !important;">
                        <img loading="lazy" class="logo-footer-img"
                            src="https://unipasby.ac.id//assets/img/logo-footer/LOGO VIRLENDA Neo.png" alt="VIRLENDA"
                            title="VIRLENDA" style="height: 50px !important;">
                    </div>
                    <br>
                    <div class="logo-footer-container" style="background-color:#2e4282;">

                    </div>
                </div> --}}
            </div>
        </div>
    </footer>
    <a href="#" id="back-to-top" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="fas fa-arrow-up"></i>
    </a>

    <div class="footer-bottom">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Universitas PGRI Adi Buana Surabaya</p>
        </div>
    </div>

    <script>
        // Smooth scroll function
        document.addEventListener('DOMContentLoaded', function() {
            // For all internal links
            document.querySelectorAll('a[href*="#"]:not([href="#"])').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    try {
                        const targetId = this.getAttribute('href').split('#')[1];
                        const target = document.getElementById(targetId);

                        if (target) {
                            const headerOffset = 100;
                            const elementPosition = target.getBoundingClientRect().top;
                            const offsetPosition = elementPosition + window.scrollY - headerOffset;

                            window.scrollTo({
                                top: offsetPosition,
                                behavior: 'smooth'
                            });
                        }
                    } catch (error) {
                        console.log('Smooth scroll error:', error);
                    }
                });
            });

            // Back to top button
            const backToTop = document.getElementById('back-to-top');
            if (backToTop) {
                window.onscroll = function() {
                    if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                        backToTop.classList.add('active');
                    } else {
                        backToTop.classList.remove('active');
                    }
                };

                backToTop.onclick = function(e) {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                    return false;
                };
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select elements
            const menuToggle = document.querySelector('.mobile-menu-toggle');
            const mainNav = document.querySelector('.main-nav');

            if (menuToggle && mainNav) {
                // Remove any existing click event listeners
                const clone = menuToggle.cloneNode(true);
                menuToggle.parentNode.replaceChild(clone, menuToggle);

                // Add new click event listener
                clone.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    // Toggle "active" class to show/hide menu
                    mainNav.classList.toggle('active');
                });

                // Close menu when clicking outside
                document.addEventListener('click', function(e) {
                    if (!clone.contains(e.target) && !mainNav.contains(e.target)) {
                        mainNav.classList.remove('active');
                    }
                });

                // Close menu when clicking nav links
                const navLinks = mainNav.querySelectorAll('.nav-link');
                navLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        mainNav.classList.remove('active');
                    });
                });
            }
        });
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                    }
                });
            }, { threshold: 0.1 });

            cards.forEach(card => observer.observe(card));
        });
    </script>


    <!-- Scripts -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
</body>

</html>
