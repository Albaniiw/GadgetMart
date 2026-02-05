<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Daftar - GadgetMart</title>

    <link rel="stylesheet" href="{{ asset('sofbox/html/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/typography.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/html/css/responsive.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">

    <style>
        .info-box {
            background: #f0f4ff;
            border-left: 5px solid #2563eb;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            color: #1e40af;
        }
    </style>
</head>

<body>

    <section class="sign-in-page bg-white">
        <div class="container-fluid p-0">
            <div class="row no-gutters">

                <!-- FORM -->
                <div class="col-sm-6 align-self-center">
                    <div class="sign-in-from">

                        <h1 class="mb-2">Daftar Akun</h1>
                        <p>Buat akun untuk mulai berbelanja di GadgetMart.</p>

                        <div class="info-box">
                            Akun yang dibuat di halaman ini akan terdaftar sebagai
                            <b>Pembeli (Customer)</b>.
                        </div>

                        {{-- ERROR --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- ROLE HIDDEN -->
                            <input type="hidden" name="role" value="customer">

                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap"
                                    value="{{ old('name') }}" required>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Masukkan email"
                                    value="{{ old('email') }}" required>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Minimal 8 karakter" required>
                            </div>

                            <div class="form-group">
                                <label>Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Ulangi password" required>
                            </div>

                            <div class="d-inline-block w-100">
                                <button type="submit" class="btn btn-primary float-right">
                                    Daftar
                                </button>
                            </div>

                            <div class="sign-info mt-3">
                                <span>Sudah punya akun?
                                    <a href="{{ route('login') }}">Masuk</a>
                                </span>
                            </div>

                            {{-- <div class="sign-info mt-2">
                                <span>Mau jadi penjual?
                                    <a href="{{ route('seller.register') }}">Daftar sebagai Seller</a>
                                </span>
                            </div> --}}

                        </form>
                    </div>
                </div>

                <!-- SIDE -->
                <div class="col-sm-6 text-center">
                    <div class="sign-in-detail text-white" style="background: linear-gradient(135deg,#2563eb,#1e40af);
                  min-height:100vh;
                  display:flex;
                  align-items:center;
                  justify-content:center;">
                        <div>
                            <i class="ri-shopping-cart-line" style="font-size:4rem"></i>
                            <h3 class="mt-3">Belanja Mudah & Aman</h3>
                            <p>Nikmati ribuan produk gadget terbaik.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script src="{{ asset('sofbox/html/js/jquery.min.js') }}"></script>
    <script src="{{ asset('sofbox/html/js/bootstrap.min.js') }}"></script>

</body>

</html>
