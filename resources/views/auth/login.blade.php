<!doctype html>
<html lang="id">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>Masuk - GadgetMart</title>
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
                            <h1 class="mb-0">Masuk</h1>
                            <p>Masukkan email dan password untuk mengakses akun Anda.</p>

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

                            <form method="POST" action="{{ route('login') }}" class="mt-4">
                                @csrf
                                <input type="hidden" name="portal" value="user">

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
                                    <a href="#" class="float-right">Lupa password?</a>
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
                                    <button type="submit" class="btn btn-primary float-right">Masuk</button>
                                </div>
                                <div class="sign-info">
                                    <span class="dark-color d-inline-block line-height-2">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></span>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-sm-6 text-center">
                        <div class="sign-in-detail text-white" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                            <a class="sign-in-logo mb-5" href="{{ route('home') }}">
                                <img src="{{ asset('sofbox/documentation/assets/images/logo-white.png') }}" class="img-fluid" alt="logo" style="max-width: 120px;">
                            </a>
                            <div class="owl-carousel" data-autoplay="true" data-loop="true" data-nav="false" data-dots="true" data-items="1" data-items-laptop="1" data-items-tab="1" data-items-mobile="1" data-items-mobile-sm="1" data-margin="0">
                                <div class="item">
                                    <i class="ri-shopping-cart-line" style="font-size: 4rem; margin-bottom: 15px;"></i>
                                    <h4 class="mb-1 text-white">Belanja Mudah</h4>
                                    <p>Jelajahi koleksi gadget terlengkap dengan harga terbaik di pasaran.</p>
                                </div>
                                <div class="item">
                                    <i class="ri-shield-check-line" style="font-size: 4rem; margin-bottom: 15px;"></i>
                                    <h4 class="mb-1 text-white">Pembayaran Aman</h4>
                                    <p>Nikmati berbagai metode pembayaran yang aman dan terpercaya untuk Anda.</p>
                                </div>
                                <div class="item">
                                    <i class="ri-truck-line" style="font-size: 4rem; margin-bottom: 15px;"></i>
                                    <h4 class="mb-1 text-white">Pengiriman Cepat</h4>
                                    <p>Produk Anda akan tiba dengan selamat dan tepat waktu ke alamat tujuan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Sign in END -->
      <!-- Optional JavaScript -->
      <!-- jQuery first, then Popper.js, then Bootstrap JS -->
      <script src="{{ asset('sofbox/html/js/jquery.min.js') }}"></script>
      <script src="{{ asset('sofbox/html/js/popper.min.js') }}"></script>
      <script src="{{ asset('sofbox/html/js/bootstrap.min.js') }}"></script>
      <!-- Appear JavaScript -->
      <script src="{{ asset('sofbox/html/js/jquery.appear.js') }}"></script>
      <!-- Countdown JavaScript -->
      <script src="{{ asset('sofbox/html/js/countdown.min.js') }}"></script>
      <!-- Counterup JavaScript -->
      <script src="{{ asset('sofbox/html/js/waypoints.min.js') }}"></script>
      <script src="{{ asset('sofbox/html/js/jquery.counterup.min.js') }}"></script>
      <!-- Wow JavaScript -->
      <script src="{{ asset('sofbox/html/js/wow.min.js') }}"></script>
      <!-- Apexcharts JavaScript -->
      <script src="{{ asset('sofbox/html/js/apexcharts.js') }}"></script>
      <!-- Slick JavaScript -->
      <script src="{{ asset('sofbox/html/js/slick.min.js') }}"></script>
      <!-- Select2 JavaScript -->
      <script src="{{ asset('sofbox/html/js/select2.min.js') }}"></script>
      <!-- Owl Carousel JavaScript -->
      <script src="{{ asset('sofbox/html/js/owl.carousel.min.js') }}"></script>
      <!-- Magnific Popup JavaScript -->
      <script src="{{ asset('sofbox/html/js/jquery.magnific-popup.min.js') }}"></script>
      <!-- Smooth Scrollbar JavaScript -->
      <script src="{{ asset('sofbox/html/js/smooth-scrollbar.js') }}"></script>
      <!-- Chart Custom JavaScript -->
      <script src="{{ asset('sofbox/html/js/chart-custom.js') }}"></script>
      <!-- Custom JavaScript -->
      <script src="{{ asset('sofbox/html/js/custom.js') }}"></script>
   </body>
</html>
