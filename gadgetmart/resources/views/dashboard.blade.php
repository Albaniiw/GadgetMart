@extends('layouts.sofbox')

@section('title', 'Dashboard - GadgetMart')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h3><i class="ri-dashboard-line"></i> Dashboard</h3>
        <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>
    </div>
</div>

@if(Auth::user()->role === 'customer')
    <div class="row">
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-primary">
                        <i class="ri-shopping-cart-line"></i>
                    </div>
                    <span class="float-right line-height-6">Total Pesanan</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ Auth::user()->orders->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-success">
                        <i class="ri-check-double-line"></i>
                    </div>
                    <span class="float-right line-height-6">Pesanan Selesai</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ Auth::user()->orders->where('status', 'delivered')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-warning">
                        <i class="ri-map-pin-line"></i>
                    </div>
                    <span class="float-right line-height-6">Alamat</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ Auth::user()->customerAddresses->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-danger">
                        <i class="ri-chat-3-line"></i>
                    </div>
                    <span class="float-right line-height-6">Keluhan</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ Auth::user()->complaints->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="iq-card">
                <div class="iq-card-header d-flex justify-content-between">
                    <div class="iq-header-title">
                        <h4 class="card-title">Pesanan Terbaru</h4>
                    </div>
                </div>
                <div class="iq-card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No Invoice</th>
                                    <th>Toko</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(Auth::user()->orders->latest()->take(5) as $order)
                                    <tr>
                                        <td><strong>{{ $order->invoice_number }}</strong></td>
                                        <td>{{ $order->store->store_name }}</td>
                                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                        <td>
                                            @switch($order->status)
                                                @case('pending_payment')
                                                    <span class="badge badge-warning text-white">Menunggu Bayar</span>
                                                    @break
                                                @case('paid')
                                                    <span class="badge badge-info">Dibayar</span>
                                                    @break
                                                @case('delivered')
                                                    <span class="badge badge-success">Terkirim</span>
                                                    @break
                                                @default
                                                    <span class="badge badge-secondary">{{ $order->status }}</span>
                                            @endswitch
                                        </td>
                                        <td>{{ $order->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">
                                                <i class="ri-eye-line"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada pesanan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@elseif(Auth::user()->role === 'seller')
    <div class="row">
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-primary">
                        <i class="ri-product-hunt-line"></i>
                    </div>
                    <span class="float-right line-height-6">Total Produk</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ Auth::user()->store->products->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-success">
                        <i class="ri-shopping-cart-line"></i>
                    </div>
                    <span class="float-right line-height-6">Pesanan Masuk</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ Auth::user()->store->orders->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-warning">
                        <i class="ri-time-line"></i>
                    </div>
                    <span class="float-right line-height-6">Pending Payment</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ Auth::user()->store->orders->where('status', 'pending_payment')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-danger">
                        <i class="ri-check-line"></i>
                    </div>
                    <span class="float-right line-height-6">Terkirim</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ Auth::user()->store->orders->where('status', 'delivered')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

@elseif(Auth::user()->role === 'admin')
    <div class="row">
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-primary">
                        <i class="ri-user-line"></i>
                    </div>
                    <span class="float-right line-height-6">Total User</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ \App\Models\User::count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-success">
                        <i class="ri-store-line"></i>
                    </div>
                    <span class="float-right line-height-6">Toko Aktif</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ \App\Models\Store::where('is_active', true)->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-warning">
                        <i class="ri-shopping-cart-line"></i>
                    </div>
                    <span class="float-right line-height-6">Total Pesanan</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ \App\Models\Order::count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body pb-0">
                    <div class="rounded-circle iq-card-icon iq-bg-danger">
                        <i class="ri-alert-line"></i>
                    </div>
                    <span class="float-right line-height-6">Keluhan</span>
                    <div class="clearfix"></div>
                    <div class="text-center">
                        <h2 class="mb-0">{{ \App\Models\Complaint::where('status', 'open')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
