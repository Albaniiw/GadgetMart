<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GadgetMart – Marketplace Gadget Terlengkap</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">

    <style>
        :root {
            --blue: #2563eb;
            --blue-dark: #1e40af;
            --dark: #0f172a;
            --gray: #64748b;
            --light: #f8fafc;
            --success: #10b981;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: var(--light);
            color: var(--dark);
        }

        /* ============ NAVBAR ============ */
        .navbar {
            background: white;
            box-shadow: 0 2px 20px rgba(0, 0, 0, .08);
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, .04);
        }

        .navbar-brand {
            font-weight: 900;
            font-size: 1.5rem;
            color: var(--blue) !important;
            letter-spacing: -0.5px;
        }

        .navbar-brand i {
            margin-right: 8px;
            font-size: 1.8rem;
        }

        .search-bar {
            width: 100%;
            max-width: 420px;
            padding: 10px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .search-bar:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .nav-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-auth {
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-login {
            color: var(--blue);
            background: transparent;
            border: 1.5px solid var(--blue);
        }

        .btn-login:hover {
            background: var(--blue);
            color: white;
        }

        .btn-register {
            background: var(--blue);
            color: white;
        }

        .btn-register:hover {
            background: var(--blue-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        /* User Profile Dropdown */
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: #f1f5f9;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .user-profile:hover {
            background: #e2e8f0;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--blue), var(--blue-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .dropdown-menu-custom {
            position: absolute;
            top: 110%;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .12);
            min-width: 220px;
            padding: 8px 0;
            border: 1px solid #e2e8f0;
            z-index: 1000;
            display: none;
        }

        .dropdown-menu-custom.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item-custom {
            padding: 12px 16px;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-size: 0.95rem;
            color: var(--dark);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-item-custom:hover {
            background: #f1f5f9;
            color: var(--blue);
        }

        .dropdown-item-custom.logout {
            color: #ef4444;
            border-top: 1px solid #e2e8f0;
            margin-top: 8px;
            padding-top: 12px;
        }

        .dropdown-item-custom.logout:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        /* ============ HERO ============ */
        .hero {
            background: linear-gradient(135deg, var(--blue) 0%, var(--blue-dark) 100%);
            color: white;
            padding: 90px 0;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, .1);
            border-radius: 50%;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, .05);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-bottom: 30px;
            font-weight: 400;
        }

        .hero .badge-feature {
            display: inline-block;
            background: rgba(255, 255, 255, .2);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-right: 12px;
            margin-bottom: 20px;
        }

        .btn-hero {
            padding: 14px 32px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-hero-light {
            background: white;
            color: var(--blue);
        }

        .btn-hero-light:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, .2);
        }

        .hero-icon {
            position: relative;
            z-index: 2;
            font-size: 280px;
            opacity: 0.15;
            text-align: center;
        }

        /* ============ CATEGORY ============ */
        .category-section {
            padding: 60px 0;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 40px;
            color: var(--dark);
        }

        .category-box {
            background: white;
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
            border: 2px solid transparent;
            cursor: pointer;
        }

        .category-box:hover {
            transform: translateY(-8px);
            border-color: var(--blue);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.15);
            background: #f0f4ff;
        }

        .category-box i {
            font-size: 3rem;
            color: var(--blue);
            margin-bottom: 12px;
            display: block;
        }

        .category-box p {
            font-weight: 600;
            color: var(--dark);
            margin: 0;
        }

        /* ============ PROMO ============ */
        .promo-section {
            padding: 60px 0;
        }

        .promo {
            background: linear-gradient(135deg, #667eea 0%, var(--blue) 100%);
            border-radius: 20px;
            padding: 60px 40px;
            box-shadow: 0 20px 50px rgba(37, 99, 235, 0.2);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .promo::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, .1);
            border-radius: 50%;
        }

        .promo h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }

        .promo p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 30px;
            position: relative;
            z-index: 2;
        }

        /* ============ PRODUCTS ============ */
        .products-section {
            padding: 60px 0;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, .1);
        }

        .product-img {
            height: 220px;
            background: linear-gradient(135deg, #f0f4ff, #e0e7ff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: var(--blue);
            position: relative;
            overflow: hidden;
        }

        .product-img::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, .3) 0%, transparent 70%);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% {
                transform: translate(-100%, -100%);
            }

            100% {
                transform: translate(100%, 100%);
            }
        }

        .product-img i {
            position: relative;
            z-index: 2;
        }

        .product-info {
            padding: 20px;
        }

        .product-info h6 {
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--dark);
        }

        .price {
            color: var(--blue);
            font-weight: 800;
            font-size: 1.35rem;
        }

        .product-rating {
            font-size: 0.85rem;
            color: #fbbf24;
            margin-top: 10px;
        }

        /* ============ TESTIMONI ============ */
        .testi-section {
            padding: 60px 0;
        }

        .testi-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .testi-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, .1);
        }

        .stars {
            color: #fbbf24;
            font-size: 1.1rem;
            margin-bottom: 15px;
        }

        .testi-card p {
            font-size: 1rem;
            color: var(--gray);
            margin-bottom: 15px;
            font-style: italic;
        }

        .testi-card strong {
            color: var(--dark);
            display: block;
        }

        /* ============ CTA ============ */
        .cta-section {
            padding: 60px 0;
        }

        .cta {
            background: linear-gradient(135deg, var(--blue) 0%, var(--blue-dark) 100%);
            color: white;
            padding: 70px;
            border-radius: 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, .1);
            border-radius: 50%;
        }

        .cta h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }

        .cta>p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            position: relative;
            z-index: 2;
        }

        /* ============ FOOTER ============ */
        footer {
            background: #0f172a;
            color: #cbd5f5;
            padding: 50px 0 20px;
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        footer p {
            margin: 0;
            font-size: 0.95rem;
        }

        /* ============ UTILITIES ============ */
        .container {
            max-width: 1200px;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .search-bar {
                max-width: 100%;
                margin-bottom: 12px;
            }

            .hero-icon {
                display: none;
            }

            .promo {
                padding: 40px 20px;
            }

            .cta {
                padding: 40px 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="ri-shopping-bag-3-line"></i>GadgetMart
            </a>

            <form class="d-none d-lg-block mx-auto" style="flex: 1; max-width: 420px;">
                <input type="text" class="form-control search-bar" placeholder="Cari gadget impian Anda...">
            </form>

            <div class="ms-auto">
                <div class="nav-buttons" id="navButtons">
                    <!-- ✅ BELUM LOGIN: Tampilkan [Masuk] [Daftar] -->
                    @guest
                        <a href="{{ route('login') }}" class="btn-auth btn-login">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-auth btn-register">Daftar</a>
                    @endguest

                    <!-- ✅ SUDAH LOGIN: Tampilkan Profile Dropdown -->
                    @auth
                        <div class="user-profile-wrapper">
                            <div class="user-profile" onclick="toggleDropdown(event)">
                                <!-- Avatar dengan Initial Nama -->
                                <div class="user-avatar">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>

                                <!-- Nama & Role User -->
                                <div>
                                    <div style="font-size: 0.85rem; font-weight: 600; color: var(--dark);">
                                        {{ auth()->user()->name }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--gray);">
                                        @if(auth()->user()->role === 'customer')
                                            Pembeli
                                        @elseif(auth()->user()->role === 'seller')
                                            Penjual
                                        @else
                                            {{ ucfirst(auth()->user()->role) }}
                                        @endif
                                    </div>
                                </div>
                                <i class="ri-arrow-down-s-line"></i>
                            </div>

                            <!-- DROPDOWN MENU -->
                            <div class="dropdown-menu-custom" id="dropdownMenu">
                                <a href="/profile" class="dropdown-item-custom">
                                    <i class="ri-user-line" style="font-size: 1.1rem;"></i> Profil Saya
                                </a>

                                @if(auth()->user()->role === 'customer')
                                    <a href="/customer/addresses" class="dropdown-item-custom">
                                        <i class="ri-map-pin-line" style="font-size: 1.1rem;"></i> Alamat Saya
                                    </a>
                                    <a href="#" class="dropdown-item-custom">
                                        <i class="ri-shopping-bag-line" style="font-size: 1.1rem;"></i> Pembelian Saya
                                    </a>
                                    <a href="#" class="dropdown-item-custom">
                                        <i class="ri-heart-line" style="font-size: 1.1rem;"></i> Wishlist
                                    </a>
                                @elseif(auth()->user()->role === 'seller')
                                    <a href="#" class="dropdown-item-custom">
                                        <i class="ri-dashboard-line" style="font-size: 1.1rem;"></i> Dashboard Seller
                                    </a>
                                    <a href="#" class="dropdown-item-custom">
                                        <i class="ri-inbox-line" style="font-size: 1.1rem;"></i> Pesanan
                                    </a>
                                @endif

                                <a href="#" class="dropdown-item-custom">
                                    <i class="ri-settings-3-line" style="font-size: 1.1rem;"></i> Pengaturan
                                </a>

                                <!-- LOGOUT FORM -->
                                <form action="{{ route('logout') }}" method="POST" style="display: none;" id="logoutForm">
                                    @csrf
                                </form>

                                <!-- LOGOUT BUTTON -->
                                <button class="dropdown-item-custom logout" onclick="handleLogout(event)">
                                    <i class="ri-logout-box-line" style="font-size: 1.1rem;"></i> Keluar
                                </button>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 hero-content">
                    <div class="badge-feature">
                        <i class="ri-check-line" style="margin-right: 5px;"></i>Produk Original Terverifikasi
                    </div>
                    <h1>Marketplace Gadget Terlengkap Indonesia</h1>
                    <p>Dapatkan ribuan produk elektronik original dengan harga terbaik, seller terverifikasi, dan
                        pengiriman super cepat ke seluruh nusantara.</p>
                    <a href="#produk" class="btn btn-hero btn-hero-light">
                        <i class="ri-shopping-cart-line"></i> Belanja Sekarang
                    </a>
                </div>
                <div class="col-md-6 hero-icon">
                    <i class="ri-shopping-bag-3-line"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- CATEGORY -->
    <section class="container category-section">
        <div class="row g-4">
            <div class="col-md-2 col-sm-6">
                <div class="category-box">
                    <i class="ri-smartphone-line"></i>
                    <p>Smartphone</p>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="category-box">
                    <i class="ri-computer-line"></i>
                    <p>Laptop</p>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="category-box">
                    <i class="ri-headphone-line"></i>
                    <p>Audio</p>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="category-box">
                    <i class="ri-gamepad-line"></i>
                    <p>Gaming</p>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="category-box">
                    <i class="ri-tv-line"></i>
                    <p>Smart TV</p>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="category-box">
                    <i class="ri-plug-line"></i>
                    <p>Aksesoris</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PROMO -->
    <section class="container promo-section">
        <div class="promo">
            <h2>🔥 Promo Spesial Mingguan</h2>
            <p>Diskon hingga 40% untuk produk pilihan terbaik dari seller verified</p>
            <a href="#" class="btn btn-light btn-hero" style="color: var(--blue);">
                <i class="ri-fire-line"></i> Lihat Promo Terbatas
            </a>
        </div>
    </section>

    <!-- PRODUCTS -->
    <section class="container products-section" id="produk">
        <h3 class="section-title">Produk Terlaris Minggu Ini</h3>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="product-card">
                    <div class="product-img"><i class="ri-smartphone-line"></i></div>
                    <div class="product-info">
                        <h6>iPhone 15 Pro Max</h6>
                        <div class="price">Rp 16.500.000</div>
                        <div class="product-rating">⭐⭐⭐⭐⭐ (2.4K reviews)</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="product-card">
                    <div class="product-img"><i class="ri-computer-line"></i></div>
                    <div class="product-info">
                        <h6>MacBook Air M3</h6>
                        <div class="price">Rp 22.900.000</div>
                        <div class="product-rating">⭐⭐⭐⭐⭐ (1.8K reviews)</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="product-card">
                    <div class="product-img"><i class="ri-headphone-line"></i></div>
                    <div class="product-info">
                        <h6>AirPods Pro 2</h6>
                        <div class="price">Rp 3.499.000</div>
                        <div class="product-rating">⭐⭐⭐⭐⭐ (3.2K reviews)</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="product-card">
                    <div class="product-img"><i class="ri-gamepad-line"></i></div>
                    <div class="product-info">
                        <h6>PlayStation 5</h6>
                        <div class="price">Rp 6.799.000</div>
                        <div class="product-rating">⭐⭐⭐⭐⭐ (5.1K reviews)</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONI -->
    <section class="container testi-section">
        <h3 class="section-title">Ribuan Pelanggan Puas</h3>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testi-card">
                    <div class="stars">⭐⭐⭐⭐⭐</div>
                    <p>"Barang original, pengiriman super cepat! Sesuai dengan foto dan deskripsi. Puas banget belanja
                        di sini."</p>
                    <strong>Andi Wijaya</strong>
                    <small style="color: var(--gray);">Jakarta, Indonesia</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testi-card">
                    <div class="stars">⭐⭐⭐⭐⭐</div>
                    <p>"Seller terpercaya, harga masuk akal, dan pelayanan customer service yang responsif.
                        Recommended!"</p>
                    <strong>Sinta Permata</strong>
                    <small style="color: var(--gray);">Surabaya, Indonesia</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testi-card">
                    <div class="stars">⭐⭐⭐⭐⭐</div>
                    <p>"Platform yang user-friendly, mudah mencari produk, dan banyak pilihan dari berbagai seller
                        terpercaya."</p>
                    <strong>Budi Santoso</strong>
                    <small style="color: var(--gray);">Bandung, Indonesia</small>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="container cta-section">
        <div class="cta">
            <h2>💼 Ingin Menjual Produkmu?</h2>
            <p>Bergabunglah dengan ribuan seller sukses di GadgetMart. Mudah, cepat, dan menguntungkan!</p>
            <a href="#" class="btn btn-light btn-hero">
                <i class="ri-store-2-line"></i> Daftar Sebagai Seller
            </a>
        </div>
    </section>

    <footer>
        <div class="container text-center">
            <p>© 2026 GadgetMart • Marketplace Gadget Terlengkap Indonesia</p>
            <p style="font-size: 0.85rem; margin-top: 10px;">Kami Berkomitmen Menyediakan Produk Original dengan Harga
                Terbaik</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ============ SIMULASI LOGIN ============
        // Ganti dengan kondisi login yang sebenarnya dari server
        let isLoggedIn = false;
        let currentUser = {
            name: "Andi Wijaya",
            initial: "AW",
            role: "Pembeli"
        };

        // Fungsi untuk mengecek status login (ambil dari server/session)
        function checkLoginStatus() {
            // Cek dari localStorage (untuk demo)
            const userSession = localStorage.getItem('userSession');
            if (userSession) {
                isLoggedIn = true;
                const userData = JSON.parse(userSession);
                currentUser = userData;
                updateNavbar();
            }
        }

        // Update navbar berdasarkan status login
        function updateNavbar() {
            const authButtons = document.getElementById('authButtons');
            const userProfile = document.getElementById('userProfile');

            if (isLoggedIn) {
                authButtons.style.display = 'none';
                userProfile.style.display = 'block';
                document.getElementById('userName').textContent = currentUser.name;
                document.getElementById('userInitial').textContent = currentUser.initial;
            } else {
                authButtons.style.display = 'flex';
                userProfile.style.display = 'none';
            }
        }

        // Toggle dropdown menu
        function toggleDropdown(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('dropdownMenu');
            dropdown.classList.toggle('show');
        }

        // Tutup dropdown saat klik di luar
        document.addEventListener('click', function () {
            const dropdown = document.getElementById('dropdownMenu');
            dropdown.classList.remove('show');
        });

        // Fungsi Logout
        function logout() {
            isLoggedIn = false;
            localStorage.removeItem('userSession');
            updateNavbar();

            // Tampilkan notifikasi logout
            showNotification('Anda telah berhasil keluar. Sampai jumpa!', 'success');

            // Redirect setelah 1.5 detik
            setTimeout(() => {
                window.location.href = '/';
            }, 1500);
        }

        // Fungsi navigasi
        function goToProfile() {
            window.location.href = '/profile';
        }

        function goToPurchases() {
            window.location.href = '/purchases';
        }

        function goToWishlist() {
            window.location.href = '/wishlist';
        }

        function goToSettings() {
            window.location.href = '/settings';
        }

        // Fungsi notifikasi (opsional)
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            background: ${type === 'success' ? '#10b981' : '#ef4444'};
            color: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,.2);
            z-index: 2000;
            animation: slideInRight 0.3s ease;
            font-weight: 500;
        `;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Simulasi login (untuk testing)
        function simulateLogin() {
            const userData = {
                name: "Andi Wijaya",
                initial: "AW",
                role: "Pembeli"
            };
            localStorage.setItem('userSession', JSON.stringify(userData));
            isLoggedIn = true;
            updateNavbar();
            showNotification('Login berhasil! Selamat datang, Andi!', 'success');
        }

        // Cek status login saat halaman dimuat
        window.addEventListener('DOMContentLoaded', function () {
            checkLoginStatus();

            // Uncomment baris dibawah untuk simulasi login
            // simulateLogin();
        });

        // Event listener untuk tombol login & register
        document.querySelectorAll('.btn-login, .btn-register').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                if (this.classList.contains('btn-register')) {
                    // Simulasi register
                    simulateLogin();
                } else {
                    // Simulasi login
                    simulateLogin();
                }
            });
        });
    </script>

    <style>
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(100px);
            }
        }
    </style>

</body>

</html>
