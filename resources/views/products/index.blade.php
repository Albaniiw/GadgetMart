@extends('layouts.sofbox')

@section('title', 'Produk - GadgetMart')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h3><i class="ri-product-hunt-line"></i> Daftar Produk</h3>
        </div>
        @if(Auth::check() && Auth::user()->role === 'seller')
            <div class="col-md-4 text-right">
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="ri-add-line"></i> Tambah Produk
                </a>
            </div>
        @endif
    </div>

    <div class="row">
        @forelse($products as $product)
            <div class="col-md-3 mb-4">
                <div class="iq-card iq-card-block iq-card-stretch iq-card-height h-100">
                    <div class="iq-card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($product->description, 60) }}</p>
                        <div class="mb-2">
                            <span class="badge badge-success">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @if($product->category)
                                <span class="badge badge-info">{{ $product->category->name }}</span>
                            @endif
                        </div>
                        <p class="card-text small">
                            <strong>Toko:</strong> {{ $product->store->store_name }}<br>
                            <strong>Stok:</strong>
                            <span class="badge {{ $product->stock > 0 ? 'badge-success' : 'badge-danger' }}">
                                {{ $product->stock }}
                            </span>
                        </p>
                    </div>
                    <div class="iq-card-footer border-top">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-primary w-100 mb-2">
                            <i class="ri-eye-line"></i> Lihat Detail
                        </a>
                        @if(Auth::check() && Auth::user()->can('update', $product))
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning w-100 mb-2">
                                <i class="ri-edit-line"></i> Edit
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Yakin?')">
                                    <i class="ri-delete-bin-line"></i> Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Tidak ada produk</div>
            </div>
        @endforelse
    </div>
@endsection
