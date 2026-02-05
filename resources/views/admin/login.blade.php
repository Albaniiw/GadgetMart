<!doctype html>
<html lang="id">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Login - GadgetMart</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('sofbox/documentation/assets/images/favicon.ico') }}" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/bootstrap.min.css') }}">
    <!-- Typography CSS -->
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/typography.css') }}">
    <!-- Style CSS -->
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/style.css') }}">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/responsive.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">
    <style>
        .sign-in-detail {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%) !important;
        }

        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 12px 20px;
            border-radius: 4px;
            margin-bottom: 20px;
            animation: slideDown 0.3s ease;
        }

        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 12px 20px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
        }

        .back-button {
            display: inline-block;
            color: #666;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            color: #333;
            transform: translateX(-5px);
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
    </style>
</head>
<body>
    <!-- loader Start -->
    <div id="loading">
        <div id="loading-center">
            <div class="loader">
                <div class="cube">
                    <div class="sides">
                        <div class="top"></div>
                        <div class="right"></div>
                        <div class="bottom"></div>
                        <div class="left"></div>
                        <div class="front"></div>
                        <div class="back"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- loader END -->

    <!-- Sign in Start -->
    <section class="sign-in-page bg-white">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
                <div class="col-sm-6 align-self-center">
                    <div class="sign-in-from">
                        <a href="{{ route('home') }}" class="back-button">
                            <i class="ri-arrow-left-line"></i> Kembali
                        </a>

                        <h1 class="mb-0">Admin Login</h1>
                        <p>Masukkan email dan password untuk mengakses admin panel.</p>

                        {{-- Display Error Messages --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>⚠️ Terjadi Kesalahan:</strong>
                                <ul style="margin: 5px 0 0 20px;">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Display Session Messages --}}
                        @if (session('error'))
                            <div class="alert alert-danger">
                                <strong>❌ Error:</strong> {{ session('error') }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success">
                                <strong>✅ Sukses:</strong> {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.login') }}" class="mt-4">
                            @csrf
                            <input type="hidden" name="portal" value="admin">


                            <div class="form-group">
                                <label for="email">📧 Email</label>
                                <input
                                    type="email"
                                    class="form-control mb-0 @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    placeholder="Masukkan email admin"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                >
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">🔐 Password</label>
                                <input
                                    type="password"
                                    class="form-control mb-0 @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    required
                                >
                                @error('password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-inline-block w-100">
                                <div class="custom-control custom-checkbox d-inline-block mt-2 pt-1">
                                    <input
                                        type="checkbox"
                                        class="custom-control-input"
                                        id="remember"
                                        name="remember"
                                        {{ old('remember') ? 'checked' : '' }}
                                    >
                                    <label class="custom-control-label" for="remember">Ingat saya</label>
                                </div>
                                <button type="submit" class="btn btn-primary float-right">🚀 Masuk Admin</button>
                            </div>
                        </form>

                        <div class="sign-info">
                            <span class="dark-color d-inline-block line-height-2">
                                Bukan admin? <a href="{{ route('home') }}">Kembali ke home</a>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 text-center">
                    <div class="sign-in-detail text-white" style="min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                        <a class="sign-in-logo mb-5" href="{{ route('home') }}">
                            <img src="{{ asset('sofbox/documentation/assets/images/logo-white.png') }}" class="img-fluid" alt="logo" style="max-width: 120px;">
                        </a>

                        <div class="owl-carousel" data-autoplay="true" data-loop="true" data-nav="false" data-dots="true" data-items="1" data-items-laptop="1" data-items-tab="1" data-items-mobile="1" data-items-mobile-sm="1" data-margin="0">
                            <div class="item">
                                <i class="ri-shield-admin-line" style="font-size: 4rem; margin-bottom: 15px;"></i>
                                <h4 class="mb-1 text-white">🔐 Keamanan Tinggi</h4>
                                <p>Hanya admin yang dapat mengakses panel ini. Portal ini dilindungi dengan validasi role ketat.</p>
                            </div>

                            <div class="item">
                                <i class="ri-dashboard-line" style="font-size: 4rem; margin-bottom: 15px;"></i>
                                <h4 class="mb-1 text-white">📊 Dashboard Admin</h4>
                                <p>Kelola seller, kategori, staff, dan kurir dari satu dashboard terpadu.</p>
                            </div>

                            <div class="item">
                                <i class="ri-user-settings-line" style="font-size: 4rem; margin-bottom: 15px;"></i>
                                <h4 class="mb-1 text-white">👥 Manajemen User</h4>
                                <p>Approve seller, kelola staff dan kurir dengan mudah dan efisien.</p>
                            </div>

                            <div class="item">
                                <i class="ri-bar-chart-line" style="font-size: 4rem; margin-bottom: 15px;"></i>
                                <h4 class="mb-1 text-white">📈 Analitik Lengkap</h4>
                                <p>Pantau statistik penjualan, transaksi, dan performa sistem secara real-time.</p>
                            </div>
                        </div>

                        <div style="margin-top: 40px; text-align: center; opacity: 0.8;">
                            <p style="font-size: 0.9rem;">
                                ⚠️ <strong>Untuk Akses Admin Saja</strong><br>
                                Jika Anda bukan admin, gunakan portal yang sesuai dengan role Anda.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Sign in END -->

    <!-- Optional JavaScript -->
    <script src="{{ asset('sofbox/html/js/jquery.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/popper.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/jquery.appear.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/countdown.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/wow.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/apexcharts.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/slick.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/select2.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/smooth-scrollbar.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/chart-custom.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/custom.js') }}"></script>
</body>
</html>
