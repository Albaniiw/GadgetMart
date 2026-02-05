<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'GadgetMart - E-Commerce Gadget')</title>
    <link rel="shortcut icon" href="{{ asset('sofbox/documentation/assets/favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset('sofbox/documentation/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/documentation/assets/css/typography.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/documentation/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('sofbox/documentation/assets/css/responsive.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">
</head>

<body>
    <!-- Sidebar -->
    <div class="iq-sidebar">
        <div class="iq-sidebar-logo d-flex justify-content-between">
            <a href="{{ route('home') }}">
                <img src="{{ asset('sofbox/documentation/assets/images/logo.png') }}" class="img-fluid" alt="">
                <span>GadgetMart</span>
            </a>
            <div class="iq-menu-bt align-self-center">
                <div class="wrapper-menu">
                    <div class="line-menu half start"></div>
                    <div class="line-menu"></div>
                    <div class="line-menu half end"></div>
                </div>
            </div>
        </div>
        <div id="sidebar-scrollbar">
            <nav class="iq-sidebar-menu">
                <ul id="iq-sidebar-toggle" class="iq-menu">
                    <li class="iq-menu-title"><i class="ri-separator"></i><span>MAIN</span></li>

                    @auth
                        @if(Auth::user()->role === 'customer')
                            <li>
                                <a href="{{ route('dashboard') }}" class="iq-waves-effect">
                                    <i class="ri-home-4-line"></i><span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('products.index') }}" class="iq-waves-effect">
                                    <i class="ri-shopping-bag-line"></i><span>Belanja</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('orders.index') }}" class="iq-waves-effect">
                                    <i class="ri-shopping-cart-line"></i><span>Pesanan Saya</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('customer-addresses.index') }}" class="iq-waves-effect">
                                    <i class="ri-map-pin-line"></i><span>Alamat</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('complaints.index') }}" class="iq-waves-effect">
                                    <i class="ri-chat-3-line"></i><span>Keluhan</span>
                                </a>
                            </li>

                        @elseif(Auth::user()->role === 'seller')
                            <li>
                                <a href="{{ route('dashboard') }}" class="iq-waves-effect">
                                    <i class="ri-home-4-line"></i><span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('products.index') }}" class="iq-waves-effect">
                                    <i class="ri-product-hunt-line"></i><span>Produk Saya</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('products.create') }}" class="iq-waves-effect">
                                    <i class="ri-add-line"></i><span>Tambah Produk</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('orders.index') }}" class="iq-waves-effect">
                                    <i class="ri-inbox-line"></i><span>Pesanan Masuk</span>
                                </a>
                            </li>

                        @elseif(Auth::user()->role === 'admin')
                            <li>
                                <a href="{{ route('dashboard') }}" class="iq-waves-effect">
                                    <i class="ri-home-4-line"></i><span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('complaints.index') }}" class="iq-waves-effect">
                                    <i class="ri-alert-line"></i><span>Keluhan</span>
                                </a>
                            </li>
                        @endif
                    @endauth

                    <li class="iq-menu-title"><i class="ri-separator"></i><span>AKUN</span></li>
                    @guest
                        <li>
                            <a href="{{ route('login') }}" class="iq-waves-effect">
                                <i class="ri-login-box-line"></i><span>Login</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="iq-waves-effect">
                                <i class="ri-user-add-line"></i><span>Register</span>
                            </a>
                        </li>
                    @endguest
                </ul>
            </nav>
        </div>
    </div>

    <!-- Wrapper -->
    <div class="wrapper">
        <!-- TOP Navbar -->
        <div class="iq-top-navbar">
            <div class="iq-navbar-custom">
                <div class="iq-sidebar-logo">
                    <div class="top-logo">
                        <a href="{{ route('home') }}" class="logo">
                            <img src="{{ asset('sofbox/documentation/assets/images/logo.png') }}" class="img-fluid" alt="">
                            <span>GadgetMart</span>
                        </a>
                    </div>
                </div>

                <nav class="navbar navbar-expand-lg navbar-light p-0">
                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent">
                        <i class="ri-menu-3-line"></i>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ml-auto navbar-list">
                            @auth
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                        data-toggle="dropdown">
                                        <i class="ri-user-line"></i> {{ Auth::user()->name }}
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                                            <i class="ri-dashboard-line mr-2"></i>Dashboard
                                        </a>
                                        <hr class="dropdown-divider">
                                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="ri-logout-box-line mr-2"></i>Logout
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                                </li>
                            @endauth
                        </ul>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Page Content -->
        <div id="content-page" class="content-page">
            <div class="container-fluid">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white iq-footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="#">Privacy Policy</a></li>
                        <li class="list-inline-item"><a href="#">Terms of Use</a></li>
                    </ul>
                </div>
                <div class="col-lg-6 text-right">
                    Copyright 2026 <a href="#">GadgetMart</a> All Rights Reserved.
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset(path: 'sofbox/documentation/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('sofbox/documentation/assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('sofbox/documentation/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('sofbox/documentation/assets/js/custom.js') }}"></script>
    @stack('scripts')
</body>

</html>
