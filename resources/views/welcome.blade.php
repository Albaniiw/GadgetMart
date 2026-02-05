@extends('layouts.app')

@section('title', 'Home - GadgetMart')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="alert alert-info">
            <h4><i class="fas fa-shopping-bag"></i> Selamat datang di GadgetMart</h4>
            <p>Platform e-commerce gadget terpercaya dengan logistik sendiri</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-cube fa-3x text-primary mb-3"></i>
                <h5 class="card-title">{{ \App\Models\Product::count() }} Produk</h5>
                <p class="card-text">Gadget berkualitas tinggi</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-store fa-3x text-success mb-3"></i>
                <h5 class="card-title">{{ \App\Models\Store::where('is_active', true)->count() }} Toko</h5>
                <p class="card-text">Penjual terpercaya</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-shopping-cart fa-3x text-warning mb-3"></i>
                <h5 class="card-title">{{ \App\Models\Order::count() }} Pesanan</h5>
                <p class="card-text">Transaksi berhasil</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-users fa-3x text-info mb-3"></i>
                <h5 class="card-title">{{ \App\Models\User::where('role', 'customer')->count() }} Pelanggan</h5>
                <p class="card-text">Pelanggan setia</p>
            </div>
        </div>
    </div>
</div>

<h3 class="mt-5 mb-4">Produk Terbaru</h3>
<div class="row">
    @forelse(\App\Models\Product::where('is_approved', true)->latest()->take(8)->get() as $product)
        <div class="col-md-3 mb-4">
            <div class="card product-card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($product->description, 60) }}</p>
                    <div class="mb-2">
                        <span class="badge bg-success">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <p class="card-text small">
                        <strong>Toko:</strong> {{ $product->store->store_name }}<br>
                        <strong>Stok:</strong> {{ $product->stock }}
                    </p>
                </div>
                <div class="card-footer bg-white border-top">
                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-primary w-100">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Tidak ada produk tersedia</div>
        </div>
    @endforelse
</div>
@endsection
