<!doctype html>
<html lang="id">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>Daftar - GadgetMart</title>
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
         .role-selection {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 15px 0 25px 0;
         }
         .role-option {
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
         }
         .role-option:hover {
            border-color: #2563eb;
            background: #f0f4ff;
         }
         .role-option.active {
            border-color: #2563eb;
            background: #2563eb;
            color: white;
         }
         .role-option input {
            display: none;
         }
         .role-option i {
            display: block;
            font-size: 2rem;
            margin-bottom: 8px;
         }
         .role-option label {
            display: block;
            font-weight: 600;
            cursor: pointer;
            margin: 0;
            font-size: 0.9rem;
         }
         @media (max-width: 576px) {
            .role-selection {
               grid-template-columns: 1fr;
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
        <!-- Sign up Start -->
        <section class="sign-in-page bg-white">
            <div class="container-fluid p-0">
                <div class="row no-gutters">
                    <div class="col-sm-6 align-self-center">
                        <div class="sign-in-from">
                            <h1 class="mb-0">Daftar</h1>
                            <p>Buat akun baru untuk mulai berbelanja di GadgetMart.</p>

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

                            <form method="POST" action="{{ route('register') }}" class="mt-4">
                                @csrf
                                <div class="form-group">
                                    <label for="name">Nama Lengkap</label>
                                    <input type="text" class="form-control mb-0 @error('name') is-invalid @enderror"
                                           id="name" name="name" placeholder="Masukkan nama lengkap"
                                           value="{{ old('name') }}" required autofocus>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control mb-0 @error('email') is-invalid @enderror"
                                           id="email" name="email" placeholder="Masukkan email"
                                           value="{{ old('email') }}" required>
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Daftar Sebagai</label>
                                    <div class="role-selection">
                                        <div class="role-option @if(old('role') == 'customer') active @endif" data-role="customer">
                                            <input type="radio" name="role" value="customer" id="role-customer"
                                                   @if(old('role') == 'customer' || !old('role')) checked @endif>
                                            <i class="ri-user-line"></i>
                                            <label for="role-customer">Pembeli</label>
                                        </div>
                                        <div class="role-option @if(old('role') == 'seller') active @endif" data-role="seller">
                                            <input type="radio" name="role" value="seller" id="role-seller"
                                                   @if(old('role') == 'seller') checked @endif>
                                            <i class="ri-store-line"></i>
                                            <label for="role-seller">Penjual</label>
                                        </div>
                                        <div class="role-option @if(old('role') == 'courier') active @endif" data-role="courier">
                                            <input type="radio" name="role" value="courier" id="role-courier"
                                                   @if(old('role') == 'courier') checked @endif>
                                            <i class="ri-truck-line"></i>
                                            <label for="role-courier">Kurir</label>
                                        </div>
                                    </div>
                                    @error('role')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" class="form-control mb-0 @error('password') is-invalid @enderror"
                                           id="password" name="password" placeholder="Masukkan password (minimal 8 karakter)"
                                           required>
                                    @error('password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password_confirmation">Konfirmasi Password</label>
                                    <input type="password" class="form-control mb-0 @error('password_confirmation') is-invalid @enderror"
                                           id="password_confirmation" name="password_confirmation"
                                           placeholder="Konfirmasi password" required>
                                    @error('password_confirmation')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="d-inline-block w-100">
                                    <div class="custom-control custom-checkbox d-inline-block mt-2 pt-1">
                                        <input type="checkbox" class="custom-control-input" id="customCheck1" required>
                                        <label class="custom-control-label" for="customCheck1">Saya setuju dengan <a href="#">Syarat dan Ketentuan</a></label>
                                    </div>
                                    <button type="submit" class="btn btn-primary float-right">Daftar</button>
                                </div>
                                <div class="sign-info">
                                    <span class="dark-color d-inline-block line-height-2">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></span>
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
                                    <i class="ri-user-add-line" style="font-size: 4rem; margin-bottom: 15px;"></i>
                                    <h4 class="mb-1 text-white">Daftar Mudah</h4>
                                    <p>Proses pendaftaran yang sederhana dan cepat hanya dalam beberapa langkah mudah.</p>
                                </div>
                                <div class="item">
                                    <i class="ri-star-line" style="font-size: 4rem; margin-bottom: 15px;"></i>
                                    <h4 class="mb-1 text-white">Banyak Pilihan</h4>
                                    <p>Dapatkan akses ke ribuan produk gadget terbaru dan terbaik dari brand ternama.</p>
                                </div>
                                <div class="item">
                                    <i class="ri-gift-line" style="font-size: 4rem; margin-bottom: 15px;"></i>
                                    <h4 class="mb-1 text-white">Penawaran Spesial</h4>
                                    <p>Nikmati diskon, promosi, dan penawaran eksklusif untuk member baru kami.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Sign up END -->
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

      <script>
         // Role selector functionality
         document.querySelectorAll('.role-option').forEach(option => {
            option.addEventListener('click', function() {
               document.querySelectorAll('.role-option').forEach(o => o.classList.remove('active'));
               this.classList.add('active');
               this.querySelector('input[type="radio"]').checked = true;
            });
         });
      </script>
   </body>
</html>
