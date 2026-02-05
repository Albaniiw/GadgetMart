<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>GadgetMart - Belanja Gadget Terlengkap & Terpercaya</title>
    <link rel="shortcut icon" href="{{ asset('sofbox/documentation/assets/images/favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/typography.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/responsive.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Navbar */
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2563eb !important;
        }

        .navbar-brand img {
            max-width: 40px;
            margin-right: 10px;
        }

        /* Portal Buttons */
        .portal-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-portal {
            padding: 8px 16px;
            font-size: 0.9rem;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-customer {
            background: #2563eb;
            color: white;
            border: none;
        }

        .btn-customer:hover {
            background: #1e40af;
            color: white;
            text-decoration: none;
        }

        .btn-admin {
            background: #dc3545;
            color: white;
            border: none;
        }

        .btn-admin:hover {
            background: #c82333;
            color: white;
            text-decoration: none;
        }

        .btn-staff {
            background: #17a2b8;
            color: white;
            border: none;
        }

        .btn-staff:hover {
            background: #0c5460;
            color: white;
            text-decoration: none;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 80px 0;
            margin-bottom: 60px;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .hero-buttons .btn {
            padding: 12px 30px;
            font-size: 1rem;
            margin-right: 15px;
            margin-bottom: 10px;
        }

        .btn-primary-custom {
            background: white;
            color: #2563eb;
            border: none;
            font-weight: 600;
        }

        .btn-primary-custom:hover {
            background: #f0f4ff;
            color: #2563eb;
        }

        .btn-outline-custom {
            border: 2px solid white;
            color: white;
            font-weight: 600;
        }

        .btn-outline-custom:hover {
            background: white;
            color: #2563eb;
        }

        /* Features Section */
        .features-section {
            padding: 60px 0;
            background: white;
        }

        .feature-card {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            transition: all 0.3s;
            background: #f8f9fa;
        }

        .feature-card:hover {
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 3rem;
            color: #2563eb;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1a1a1a;
        }

        .feature-card p {
            color: #666;
            margin: 0;
            line-height: 1.6;
        }

        /* Categories Section */
        .categories-section {
            padding: 60px 0;
            background: white;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 50px;
            text-align: center;
            color: #1a1a1a;
        }

        .category-card {
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
            border: 1px solid #e0e0e0;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .category-card:hover {
            border-color: #2563eb;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.15);
            transform: translateY(-5px);
        }

        .category-image {
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }

        .category-info {
            padding: 20px;
            text-align: center;
        }

        .category-info h4 {
            font-weight: 600;
            margin-bottom: 5px;
            color: #1a1a1a;
        }

        .category-info p {
            color: #999;
            font-size: 0.9rem;
            margin: 0;
        }

        /* Portal Section */
        .portal-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
        }

        .portal-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .portal-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }

        .portal-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            display: block;
        }

        .portal-card.customer-portal {
            color: #2563eb;
        }

        .portal-card.customer-portal .portal-icon {
            color: #2563eb;
        }

        .portal-card.customer-portal .portal-btn {
            background: #2563eb;
            color: white;
        }

        .portal-card.customer-portal .portal-btn:hover {
            background: #1e40af;
            color: white;
        }

        .portal-card.admin-portal {
            color: #dc3545;
        }

        .portal-card.admin-portal .portal-icon {
            color: #dc3545;
        }

        .portal-card.admin-portal .portal-btn {
            background: #dc3545;
            color: white;
        }

        .portal-card.admin-portal .portal-btn:hover {
            background: #c82333;
            color: white;
        }

        .portal-card.staff-portal {
            color: #17a2b8;
        }

        .portal-card.staff-portal .portal-icon {
            color: #17a2b8;
        }

        .portal-card.staff-portal .portal-btn {
            background: #17a2b8;
            color: white;
        }

        .portal-card.staff-portal .portal-btn:hover {
            background: #0c5460;
            color: white;
        }

        .portal-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .portal-card p {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .portal-btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        /* Benefits Section */
        .benefits-section {
            padding: 60px 0;
            background: white;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .benefit-icon {
            width: 60px;
            height: 60px;
            background: #f0f4ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #2563eb;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .benefit-content h4 {
            font-weight: 600;
            margin-bottom: 5px;
            color: #1a1a1a;
        }

        .benefit-content p {
            color: #666;
            margin: 0;
            line-height: 1.6;
        }

        /* Footer */
        .footer-custom {
            background: #1a1a1a;
            color: white;
            padding: 60px 0 20px;
        }

        .footer-section h4 {
            font-weight: 600;
            margin-bottom: 20px;
            color: white;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section ul li a {
            color: #999;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section ul li a:hover {
            color: #2563eb;
        }

        .footer-bottom {
            border-top: 1px solid #333;
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
            color: #999;
        }

        @media (max-width: 768px) {
            .portal-buttons {
                flex-wrap: wrap;
                gap: 5px;
            }

            .btn-portal {
                padding: 6px 12px;
                font-size: 0.8rem;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-section {
                padding: 50px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="ri-shopping-bag-line"></i> GadgetMart
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#portals">Portal Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Keunggulan</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link" style="border: none; background: none; padding: 0.5rem 0;">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item portal-buttons">
                            <a href="{{ route('login') }}" class="btn-portal btn-customer">
                                <i class="ri-user-line"></i>Customer
                            </a>
                            <a href="{{ route('admin.login') }}" class="btn-portal btn-admin">
                                <i class="ri-shield-admin-line"></i>Admin
                            </a>
                            <a href="{{ route('staff.login') }}" class="btn-portal btn-staff">
                                <i class="ri-car-line"></i>Logistik
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1>Belanja Gadget Terbaik Dengan Harga Terjangkau</h1>
                    <p>Temukan koleksi gadget terlengkap dari brand ternama dunia. Aman, terpercaya, dan pengiriman cepat ke seluruh Indonesia.</p>
                    <div class="hero-buttons">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-primary-custom">
                                <i class="ri-user-add-line mr-2"></i>Mulai Berbelanja
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-custom">
                                <i class="ri-login-box-line mr-2"></i>Masuk
                            </a>
                        @else
                            <a href="{{ route('products.public.index') }}" class="btn btn-primary-custom">
                                <i class="ri-shopping-bag-line mr-2"></i>Jelajahi Produk
                            </a>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-custom">
                                <i class="ri-dashboard-line mr-2"></i>Dashboard
                            </a>
                        @endguest
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div style="font-size: 5rem; color: white; opacity: 0.8;">
                        <i class="ri-shopping-cart-line"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portal Section -->
    <section class="portal-section" id="portals">
        <div class="container">
            <h2 class="section-title">Pilih Portal Login Anda</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="portal-card customer-portal">
                        <i class="ri-user-line portal-icon"></i>
                        <h3>Customer & Seller</h3>
                        <p>Portal untuk pelanggan yang ingin berbelanja atau penjual yang ingin berjualan gadget di platform kami.</p>
                        <a href="{{ route('login') }}" class="portal-btn">
                            <i class="ri-login-box-line mr-2"></i>Login
                        </a>
                        <br><br>
                        <small style="color: #666;">Belum punya akun? <a href="{{ route('register') }}" style="color: #2563eb;">Daftar sekarang</a></small>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="portal-card admin-portal">
                        <i class="ri-shield-admin-line portal-icon"></i>
                        <h3>Admin Panel</h3>
                        <p>Portal khusus untuk administrator yang mengelola seluruh aspek platform GadgetMart.</p>
                        <a href="{{ route('admin.login') }}" class="portal-btn">
                            <i class="ri-login-box-line mr-2"></i>Login Admin
                        </a>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="portal-card staff-portal">
                        <i class="ri-car-line portal-icon"></i>
                        <h3>Logistik & Kurir</h3>
                        <p>Portal untuk logistic staff dan kurir yang mengelola pengiriman pesanan di GadgetMart.</p>
                        <a href="{{ route('staff.login') }}" class="portal-btn">
                            <i class="ri-login-box-line mr-2"></i>Login Logistik
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container">
            <h2 class="section-title">Mengapa Pilih GadgetMart?</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="ri-check-double-line"></i>
                        </div>
                        <h3>Produk Terjamin</h3>
                        <p>Semua produk dijamin 100% original dan bergaransi resmi dari brand.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="ri-truck-line"></i>
                        </div>
                        <h3>Pengiriman Cepat</h3>
                        <p>Kami bekerja sama dengan kurir terpercaya untuk pengiriman tepat waktu.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="ri-shield-check-line"></i>
                        </div>
                        <h3>Pembayaran Aman</h3>
                        <p>Berbagai metode pembayaran aman dengan teknologi enkripsi terkini.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-3">
                    <h4>Tentang GadgetMart</h4>
                    <p style="color: #999;">Platform e-commerce terpercaya untuk kebutuhan gadget dan elektronik Anda.</p>
                </div>
                <div class="col-md-3">
                    <div class="footer-section">
                        <h4>Portal</h4>
                        <ul>
                            <li><a href="{{ route('login') }}">Customer & Seller</a></li>
                            <li><a href="{{ route('admin.login') }}">Admin</a></li>
                            <li><a href="{{ route('staff.login') }}">Logistik & Kurir</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="footer-section">
                        <h4>Bantuan</h4>
                        <ul>
                            <li><a href="#">Kebijakan Privasi</a></li>
                            <li><a href="#">Syarat & Ketentuan</a></li>
                            <li><a href="#">Hubungi Kami</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="footer-section">
                        <h4>Ikuti Kami</h4>
                        <ul>
                            <li><a href="#">Facebook</a></li>
                            <li><a href="#">Instagram</a></li>
                            <li><a href="#">Twitter</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 GadgetMart. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('sofbox/html/js/jquery.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/popper.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/custom.js') }}"></script>
</body>
</html>
