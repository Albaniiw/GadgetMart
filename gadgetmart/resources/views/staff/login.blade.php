<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Staff & Courier Login - GadgetMart</title>
    <link rel="shortcut icon" href="{{ asset('sofbox/documentation/assets/images/favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/typography.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/responsive.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">
    <style>
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 12px 20px;
            border-radius: 4px;
            margin-bottom: 20px;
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
        .staff-badge {
            background: #17a2b8;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 15px;
        }
        .login-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }
        .login-tabs button {
            background: none;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            font-weight: 600;
            color: #999;
            position: relative;
        }
        .login-tabs button.active {
            color: #17a2b8;
        }
        .login-tabs button.active::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            right: 0;
            height: 2px;
            background: #17a2b8;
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
                        <div class="staff-badge">
                            <i class="ri-car-line mr-2"></i>LOGISTIK & KURIR
                        </div>
                        <h1 class="mb-0">Login</h1>
                        <p>Masukkan email dan password yang telah diberikan untuk mengakses akun Anda.</p>

                        {{-- Display Error Messages --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Display Session Messages --}}
                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('staff.login.post') }}" class="mt-4">
                            @csrf
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control mb-0 @error('email') is-invalid @enderror"
                                       id="email" name="email" placeholder="Masukkan email"
                                       value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control mb-0 @error('password') is-invalid @enderror"
                                       id="password" name="password" placeholder="Masukkan password" required>
                                @error('password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-inline-block w-100">
                                <div class="custom-control custom-checkbox d-inline-block mt-2 pt-1">
                                    <input type="checkbox" class="custom-control-input" id="remember"
                                           name="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="remember">Ingat saya</label>
                                </div>
                                <button type="submit" class="btn btn-info float-right">
                                    <i class="ri-login-box-line mr-2"></i>Masuk
                                </button>
                            </div>

                            <div class="sign-info mt-4">
                                <a href="{{ route('home') }}" class="dark-color d-inline-block line-height-2">
                                    <i class="ri-arrow-left-line mr-2"></i>Kembali ke Home
                                </a>
                            </div>

                            <div class="alert alert-info mt-4">
                                <small>
                                    <strong>Catatan:</strong> Akun Anda dibuat oleh admin atau logistic staff.
                                    Password telah dikirim ke email Anda.
                                </small>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-sm-6 text-center">
                    <div class="sign-in-detail text-white" style="background: linear-gradient(135deg, #17a2b8 0%, #0c5460 100%); min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                        <div style="font-size: 5rem; margin-bottom: 20px;">
                            <i class="ri-car-line"></i>
                        </div>
                        <h3 class="mb-4">GadgetMart Logistik</h3>
                        <div class="text-center" style="max-width: 300px;">
                            <div class="mb-4">
                                <i class="ri-inbox-line" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                                <h5 class="text-white">Kelola Pesanan</h5>
                                <p>Terima, kelola, dan kirim pesanan dengan mudah melalui dashboard.</p>
                            </div>
                            <div class="mb-4">
                                <i class="ri-map-pin-line" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                                <h5 class="text-white">Tracking Real-time</h5>
                                <p>Pantau lokasi pengiriman dan update status pesanan secara real-time.</p>
                            </div>
                            <div>
                                <i class="ri-bar-chart-line" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                                <h5 class="text-white">Laporan Performa</h5>
                                <p>Lihat statistik pengiriman dan performa Anda dalam satu dashboard.</p>
                            </div>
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
    <script src="{{ asset('sofbox/html/js/custom.js') }}"></script>
</body>
</html>
