<?php
session_start();

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['role'])) {
    header("Location: modules/dashboard/");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartLibrary - Perpustakaan Digital Modern</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',
                        secondary: '#F97316',
                        accent: '#3B82F6'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        /* Splash Screen Animations */
        #splash {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 50%, #3B82F6 100%);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.8s ease-out, visibility 0.8s;
        }
        
        #splash.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .splash-content {
            text-align: center;
            animation: fadeInUp 1s ease-out;
        }

        /* PERUBAHAN: Logo tanpa background, transparan */
        .splash-logo-container {
            width: 200px;
            height: auto;
            margin: 0 auto 20px;
            background: transparent; /* Hapus background kotak */
            padding: 0;
        }

        .splash-logo-container img {
            width: 100%;
            height: auto;
            /* Shadow agar logo terlihat jelas di background biru */
            filter: drop-shadow(0 10px 25px rgba(0,0,0,0.4)); 
        }

        .splash-title {
            color: white;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }

        .splash-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.125rem;
            margin-bottom: 32px;
        }

        .loader {
            width: 48px;
            height: 48px;
            margin: 0 auto;
            border: 4px solid rgba(255, 255, 255, 0.2);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Landing Page Styles */
        .hero-gradient {
            background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 100%);
        }

        .feature-card {
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="font-sans bg-white text-slate-800">

    <!-- SPLASH SCREEN -->
    <div id="splash">
        <div class="splash-content">
            <!-- LOGO LOKAL DARI ASSETS -->
            <div class="splash-logo-container">
                <img src="assets/img/smartlib.png" alt="SmartLibrary Logo">
            </div>
            <h1 class="splash-title">SmartLibrary</h1>
            <p class="splash-subtitle">Perpustakaan Digital Modern</p>
            <div class="loader"></div>
        </div>
    </div>

    <!-- LANDING PAGE CONTENT -->
    <div id="landingPage" class="min-h-screen">
        
        <!-- Navbar -->
        <nav class="fixed top-0 left-0 w-full bg-white/90 backdrop-blur-md shadow-sm z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <a href="#" class="flex items-center gap-2">
                        <!-- LOGO DI NAVBAR -->
                        <img src="assets/img/smartlib.png" alt="Logo" class="h-10 w-auto drop-shadow-sm">
                    </a>
                    <div class="flex items-center gap-3">
                        <a href="modules/auth/login.php" class="text-slate-600 hover:text-primary font-medium px-4 py-2 transition">
                            Login
                        </a>
                        <a href="modules/auth/register.php" class="bg-primary hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg transition shadow-md">
                            Daftar
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-gradient pt-28 pb-20 px-4">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col lg:flex-row items-center gap-12">
                    <div class="lg:w-1/2 fade-in">
                        <span class="inline-block bg-white/20 text-white text-sm font-medium px-4 py-1.5 rounded-full mb-6 backdrop-blur-sm">
                            Sistem Perpustakaan Digital Terintegrasi
                        </span>
                        <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-tight mb-6">
                            Kelola Perpustakaan<br>
                            <span class="text-blue-200">Lebih Mudah & Modern</span>
                        </h1>
                        <p class="text-lg md:text-xl text-blue-100 max-w-2xl mx-auto lg:mx-0 mb-10 leading-relaxed">
                            Solusi digital untuk pengelolaan data buku, peminjaman, pengembalian, 
                            dan transaksi ebook secara terintegrasi di SMK PGRI 1 Surabaya.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <a href="modules/auth/login.php" class="bg-white text-primary font-bold px-8 py-4 rounded-xl hover:bg-blue-50 transition shadow-lg text-lg flex items-center justify-center gap-2">
                                <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
                            </a>
                            <a href="#features" class="border-2 border-white/50 text-white font-bold px-8 py-4 rounded-xl hover:bg-white/10 transition text-lg flex items-center justify-center gap-2">
                                <i class="fas fa-info-circle"></i> Pelajari Fitur
                            </a>
                        </div>
                    </div>
                    
                    <!-- LOGO BESAR DI HERO SECTION -->
                    <div class="lg:w-1/2 fade-in text-center">
                        <img src="assets/img/smartlib.png" 
                             alt="SmartLibrary Logo" 
                             class="w-full max-w-md mx-auto drop-shadow-2xl hover:scale-105 transition duration-500">
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-20 px-4 bg-slate-50">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-dark mb-4">Fitur Unggulan</h2>
                    <p class="text-slate-500 max-w-2xl mx-auto">
                        Sistem manajemen perpustakaan lengkap dengan teknologi modern untuk efisiensi layanan.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Feature 1 -->
                    <div class="feature-card bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-search text-primary text-xl"></i>
                        </div>
                        <h3 class="font-bold text-dark mb-2">Pencarian Cepat</h3>
                        <p class="text-sm text-slate-500">Cari buku berdasarkan judul, penulis, atau kategori dengan hasil instan.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="feature-card bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-exchange-alt text-green-600 text-xl"></i>
                        </div>
                        <h3 class="font-bold text-dark mb-2">Pinjam & Kembali</h3>
                        <p class="text-sm text-slate-500">Proses peminjaman dan pengembalian buku tercatat otomatis di sistem.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="feature-card bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-tablet-alt text-purple-600 text-xl"></i>
                        </div>
                        <h3 class="font-bold text-dark mb-2">Toko Ebook</h3>
                        <p class="text-sm text-slate-500">Beli dan akses ebook digital langsung dari platform perpustakaan.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="feature-card bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-chart-line text-orange-600 text-xl"></i>
                        </div>
                        <h3 class="font-bold text-dark mb-2">Laporan Realtime</h3>
                        <p class="text-sm text-slate-500">Pantau data peminjaman, stok buku, dan transaksi ebook secara live.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="py-16 px-4 bg-white">
            <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <p class="text-4xl font-bold text-primary">100+</p>
                    <p class="text-sm text-slate-500 mt-1">Koleksi Buku</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-green-600">50+</p>
                    <p class="text-sm text-slate-500 mt-1">Ebook Digital</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-orange-600">500+</p>
                    <p class="text-sm text-slate-500 mt-1">Anggota Aktif</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-purple-600">1000+</p>
                    <p class="text-sm text-slate-500 mt-1">Transaksi/Bulan</p>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-slate-900 text-white py-12 px-4">
            <div class="max-w-7xl mx-auto text-center">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <!-- LOGO DI FOOTER -->
                    <img src="assets/img/smartlib.png" alt="Logo" class="h-20 w-auto drop-shadow-lg">
                </div>
                <p class="text-slate-400 text-sm mb-6">
                    Perpustakaan Digital SMK PGRI 1 Surabaya
                </p>
                <div class="flex justify-center gap-4 mb-6">
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-primary transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-primary transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-primary transition">
                        <i class="fas fa-globe"></i>
                    </a>
                </div>
                <p class="text-slate-500 text-xs">
                    © 2025 SmartLibrary. Dikembangkan oleh Tim PTI Universitas Negeri Surabaya.
                </p>
            </div>
        </footer>
    </div>

    <!-- Script Splash Screen & Interactions -->
    <script>
        // Hilangkan splash screen setelah 2.5 detik
        window.addEventListener('load', () => {
            setTimeout(() => {
                const splash = document.getElementById('splash');
                splash.classList.add('hidden');
            }, 2500);
        });

        // Smooth scroll untuk anchor link
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>

</body>
</html>