@extends('layouts.app')

@section('title', 'Dashboard Admin - GadgetMart')

@section('page-title', 'Dashboard Admin')

@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="container-fluid">
        <!-- PAGE HEADER -->
        <div class="page-title-box d-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-0">Dashboard Admin</h4>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ri-check-line mr-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        <!-- STATISTICS CARDS -->
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <div class="iq-icon-box rounded-circle iq-bg-primary">
                            <i class="ri-user-3-line"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="mb-0">Total Pengguna</h6>
                            <h4 class="mb-0">{{ $totalUsers ?? 2547 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <div class="iq-icon-box rounded-circle iq-bg-success">
                            <i class="ri-shopping-cart-line"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="mb-0">Total Produk</h6>
                            <h4 class="mb-0">{{ $totalProducts ?? 1284 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <div class="iq-icon-box rounded-circle iq-bg-info">
                            <i class="ri-file-list-line"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="mb-0">Total Pesanan</h6>
                            <h4 class="mb-0">{{ $totalOrders ?? 3847 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <div class="iq-icon-box rounded-circle iq-bg-warning">
                            <i class="ri-bank-card-line"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="mb-0">Total Pendapatan</h6>
                            <h4 class="mb-0">Rp 125M</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHARTS -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Grafik Penjualan</h5>
                        <button class="btn btn-sm btn-light">Export</button>
                    </div>
                    <div class="card-body">
                        <canvas id="salesChart" height="80"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Distribusi Kategori</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="categoryChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- RECENT ORDERS TABLE -->
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Pesanan Terbaru</h5>
                        <a href="{{ route('orders.index') ?? '#' }}" class="btn btn-sm btn-primary">
                            <i class="ri-arrow-right-line mr-1"></i>Lihat Semua
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID Pesanan</th>
                                        <th>Pelanggan</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>#ORD-001</strong></td>
                                        <td>Budi Santoso</td>
                                        <td>28/01/2025</td>
                                        <td>Rp 1.250.000</td>
                                        <td><span class="badge badge-success">Dikonfirmasi</span></td>
                                        <td><a href="#" class="btn btn-sm btn-info"><i class="ri-eye-line"></i></a></td>
                                    </tr>
                                    <tr>
                                        <td><strong>#ORD-002</strong></td>
                                        <td>Siti Nurhaliza</td>
                                        <td>27/01/2025</td>
                                        <td>Rp 850.000</td>
                                        <td><span class="badge badge-warning">Pending</span></td>
                                        <td><a href="#" class="btn btn-sm btn-info"><i class="ri-eye-line"></i></a></td>
                                    </tr>
                                    <tr>
                                        <td><strong>#ORD-003</strong></td>
                                        <td>Ahmad Wijaya</td>
                                        <td>26/01/2025</td>
                                        <td>Rp 2.100.000</td>
                                        <td><span class="badge badge-info">Diproses</span></td>
                                        <td><a href="#" class="btn btn-sm btn-info"><i class="ri-eye-line"></i></a></td>
                                    </tr>
                                    <tr>
                                        <td><strong>#ORD-004</strong></td>
                                        <td>Rina Kusuma</td>
                                        <td>25/01/2025</td>
                                        <td>Rp 750.000</td>
                                        <td><span class="badge badge-success">Terkirim</span></td>
                                        <td><a href="#" class="btn btn-sm btn-info"><i class="ri-eye-line"></i></a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOP SELLERS & PRODUCTS -->
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Top Penjual</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Toko</th>
                                        <th>Penjualan</th>
                                        <th>Rating</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Elektronik Jaya</td>
                                        <td><strong>150 unit</strong></td>
                                        <td><i class="ri-star-fill text-warning"></i> 4.8</td>
                                    </tr>
                                    <tr>
                                        <td>GadgetPro Store</td>
                                        <td><strong>128 unit</strong></td>
                                        <td><i class="ri-star-fill text-warning"></i> 4.6</td>
                                    </tr>
                                    <tr>
                                        <td>Tech Paradise</td>
                                        <td><strong>105 unit</strong></td>
                                        <td><i class="ri-star-fill text-warning"></i> 4.4</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Produk Terlaris</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Terjual</th>
                                        <th>Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>iPhone 15 Pro</td>
                                        <td><strong>456</strong></td>
                                        <td><span class="badge badge-success">125</span></td>
                                    </tr>
                                    <tr>
                                        <td>Samsung Galaxy S24</td>
                                        <td><strong>389</strong></td>
                                        <td><span class="badge badge-warning">45</span></td>
                                    </tr>
                                    <tr>
                                        <td>AirPods Pro</td>
                                        <td><strong>267</strong></td>
                                        <td><span class="badge badge-danger">8</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
        // Sales Chart
        var ctx = document.getElementById('salesChart').getContext('2d');
        var salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Penjualan',
                    data: [12, 19, 8, 16, 13, 10, 15, 18, 14, 20, 22, 25],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Category Chart
        var ctx2 = document.getElementById('categoryChart').getContext('2d');
        var categoryChart = new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Elektronik', 'Aksesoris', 'Audio', 'Gaming'],
                datasets: [{
                    data: [35, 25, 20, 20],
                    backgroundColor: [
                        '#3b82f6',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endpush
