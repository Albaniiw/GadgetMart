<!doctype html>
<html lang="id">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'GadgetMart Admin Dashboard')</title>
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
    <!-- Remixicon CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">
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

    <!-- Wrapper Start -->
    <div class="wrapper">
        <!-- Sidebar Start -->
        <div class="iq-sidebar">
            <div class="iq-sidebar-logo d-flex justify-content-between">
                <a href="{{ route('dashboard') }}">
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
                        <!-- MENU UTAMA -->
                        <li class="iq-menu-title"><i class="ri-separator"></i><span>Menu Utama</span></li>
                        <li class="active">
                            <a href="{{ route('dashboard') }}" class="iq-waves-effect"><i
                                    class="ri-home-4-line"></i><span>Dashboard</span></a>
                        </li>

                        <!-- MANAJEMEN PENGGUNA -->
                        <li>
                            <a href="#users" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false">
                                <i class="ri-user-line"></i><span>Pengguna</span><i
                                    class="ri-arrow-right-s-line iq-arrow-right"></i>
                            </a>
                            {{-- <ul id="users" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                <li><a href="{{ route('users.index') ?? '#' }}">Daftar Pengguna</a></li>
                                <li><a href="{{ route('users.create') ?? '#' }}">Tambah Pengguna</a></li>
                            </ul> --}}
                        </li>

                        <!-- MANAJEMEN PRODUK -->
                        <li>
                            <a href="#products" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false">
                                <i class="ri-shopping-cart-line"></i><span>Produk</span><i
                                    class="ri-arrow-right-s-line iq-arrow-right"></i>
                            </a>
                            <ul id="products" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                <li><a href="{{ route('products.index') ?? '#' }}">Daftar Produk</a></li>
                                <li><a href="{{ route('products.create') ?? '#' }}">Tambah Produk</a></li>
                            </ul>
                        </li>

                        <!-- MANAJEMEN PESANAN -->
                        <li>
                            <a href="#orders" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false">
                                <i class="ri-file-list-line"></i><span>Pesanan</span><i
                                    class="ri-arrow-right-s-line iq-arrow-right"></i>
                            </a>
                            <ul id="orders" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                <li><a href="{{ route('orders.index') ?? '#' }}">Daftar Pesanan</a></li>
                                <li><a href="#">Pesanan Pending</a></li>
                                <li><a href="#">Pesanan Selesai</a></li>
                            </ul>
                        </li>

                        <!-- MANAJEMEN TOKO -->
                        <li>
                            <a href="#stores" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false">
                                <i class="ri-store-line"></i><span>Toko</span><i
                                    class="ri-arrow-right-s-line iq-arrow-right"></i>
                            </a>
                            <ul id="stores" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                <li><a href="{{ route('stores.index') ?? '#' }}">Daftar Toko</a></li>
                                <li><a href="#">Toko Tertangguh</a></li>
                            </ul>
                        </li>

                        <!-- MANAJEMEN PENGIRIMAN -->
                        <li>
                            <a href="#shipments" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false">
                                <i class="ri-truck-line"></i><span>Pengiriman</span><i
                                    class="ri-arrow-right-s-line iq-arrow-right"></i>
                            </a>
                            <ul id="shipments" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                <li><a href="{{ route('shipments.index') ?? '#' }}">Daftar Pengiriman</a></li>
                                <li><a href="#">Pengiriman Aktif</a></li>
                            </ul>
                        </li>

                        <!-- LAPORAN -->
                        <li class="iq-menu-title"><i class="ri-separator"></i><span>Laporan</span></li>
                        <li>
                            <a href="#reports" class="iq-waves-effect collapsed" data-toggle="collapse"
                                aria-expanded="false">
                                <i class="ri-bar-chart-line"></i><span>Analisis</span><i
                                    class="ri-arrow-right-s-line iq-arrow-right"></i>
                            </a>
                            <ul id="reports" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                                <li><a href="#">Laporan Penjualan</a></li>
                                <li><a href="#">Laporan Pengunjung</a></li>
                                <li><a href="#">Laporan Pendapatan</a></li>
                            </ul>
                        </li>

                        <!-- PENGATURAN -->
                        <li class="iq-menu-title"><i class="ri-separator"></i><span>Pengaturan</span></li>
                        <li>
                            <a href="#" class="iq-waves-effect"><i class="ri-settings-line"></i><span>Pengaturan
                                    Sistem</span></a>
                        </li>
                    </ul>
                </nav>
                <div class="p-3"></div>
            </div>
        </div>
        <!-- Sidebar END -->

        <!-- TOP Nav Bar -->
        <div class="iq-top-navbar">
            <div class="iq-navbar-custom">
                <div class="iq-sidebar-logo">
                    <div class="top-logo">
                        <a href="{{ route('dashboard') }}" class="logo">
                            <img src="{{ asset('sofbox/documentation/assets/images/logo.png') }}" class="img-fluid"
                                alt="">
                            <span>GadgetMart</span>
                        </a>
                    </div>
                </div>
                <div class="navbar-breadcrumb">
                    <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
                    <nav aria-label="breadcrumb">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">@yield('breadcrumb', 'Dashboard')
                            </li>
                        </ul>
                    </nav>
                </div>
                <nav class="navbar navbar-expand-lg navbar-light p-0">
                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <i class="ri-menu-3-line"></i>
                    </button>
                    <div class="iq-menu-bt align-self-center">
                        <div class="wrapper-menu">
                            <div class="line-menu half start"></div>
                            <div class="line-menu"></div>
                            <div class="line-menu half end"></div>
                        </div>
                    </div>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ml-auto navbar-list">
                            <!-- Search -->
                            <li class="nav-item">
                                <a class="search-toggle iq-waves-effect" href="#"><i class="ri-search-line"></i></a>
                                <form action="#" class="search-box">
                                    <input type="text" class="text search-input" placeholder="Cari..." />
                                </form>
                            </li>

                            <!-- Notifications -->
                            <li class="nav-item">
                                <a href="#" class="iq-waves-effect" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="ri-notification-3-line"></i>
                                    <span class="bg-primary rounded-circle text-white iq-notification-count">3</span>
                                </a>
                                <div class="iq-dropdown-menu dropdown-menu">
                                    <div class="iq-dropdown-title">Notifikasi</div>
                                    <a href="#" class="iq-dropdown-link">
                                        <span class="bg-success rounded-circle"><i
                                                class="ri-checkbox-circle-line"></i></span>
                                        Pesanan baru masuk
                                    </a>
                                    <a href="#" class="iq-dropdown-link">
                                        <span class="bg-danger rounded-circle"><i class="ri-alert-line"></i></span>
                                        Pembayaran pending
                                    </a>
                                    <a href="#" class="iq-dropdown-link">
                                        <span class="bg-warning rounded-circle"><i
                                                class="ri-error-warning-line"></i></span>
                                        Stock produk habis
                                    </a>
                                    <div class="iq-dropdown-footer">Lihat semua notifikasi</div>
                                </div>
                            </li>

                            <!-- Messages -->
                            <li class="nav-item">
                                <a href="#" class="iq-waves-effect" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="ri-mail-line"></i>
                                    <span class="bg-primary rounded-circle text-white iq-notification-count">5</span>
                                </a>
                                <div class="iq-dropdown-menu dropdown-menu">
                                    <div class="iq-dropdown-title">Pesan</div>
                                    <a href="#" class="iq-dropdown-link">
                                        Admin mendapat pesan dari customer
                                    </a>
                                    <a href="#" class="iq-dropdown-link">
                                        Penjual mengirim laporan bulanan
                                    </a>
                                    <div class="iq-dropdown-footer">Lihat semua pesan</div>
                                </div>
                            </li>

                            <!-- User Profile Dropdown -->
                            <li class="nav-item">
                                <a href="#" class="iq-waves-effect" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <img class="img-radius img-30 rounded-circle"
                                        src="{{ asset('sofbox/html/images/user/user-image.png') }}" alt="User Image">
                                </a>
                                <div class="iq-dropdown-menu dropdown-menu dropdown-menu-right">
                                    <div class="iq-dropdown-title">{{ Auth::user()->name ?? 'Admin' }}</div>
                                    <a href="#" class="iq-dropdown-link">
                                        <i class="ri-user-line mr-2"></i>Profil
                                    </a>
                                    <a href="#" class="iq-dropdown-link">
                                        <i class="ri-settings-line mr-2"></i>Pengaturan
                                    </a>
                                    <div class="iq-dropdown-divider"></div>
                                    <a href="{{ route('logout') }}" class="iq-dropdown-link"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="ri-logout-box-r-line mr-2"></i>Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <!-- TOP Nav Bar END -->

        <!-- Content Wrapper Start -->
        <div class="iq-content-wrapper">
            <div class="main-content">
                @yield('content')
            </div>
        </div>
        <!-- Content Wrapper END -->
    </div>
    <!-- Wrapper END -->

    <!-- Footer -->
    <footer class="bg-white iq-footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="#">Kebijakan Privasi</a></li>
                        <li class="list-inline-item"><a href="#">Syarat Layanan</a></li>
                    </ul>
                </div>
                <div class="col-lg-6 text-right">
                    Copyright 2025 <a href="#">GadgetMart</a> All Rights Reserved.
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer END -->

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

    @stack('scripts')
</body>

</html>
