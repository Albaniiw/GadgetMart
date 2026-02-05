@extends('layouts.app')

@section('title', 'Pesanan - GadgetMart')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-shopping-cart"></i> Daftar Pesanan</h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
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
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->invoice_number }}</strong></td>
                            <td>{{ $order->store->store_name }}</td>
                            <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>
                                @switch($order->status)
                                    @case('pending_payment')
                                        <span class="badge bg-warning">Menunggu Pembayaran</span>
                                        @break
                                    @case('paid')
                                        <span class="badge bg-info">Dibayar</span>
                                        @break
                                    @case('packed')
                                        <span class="badge bg-primary">Dikemas</span>
                                        @break
                                    @case('shipped')
                                        <span class="badge bg-secondary">Dikirim</span>
                                        @break
                                    @case('delivered')
                                        <span class="badge bg-success">Terkirim</span>
                                        @break
                                    @default
                                        <span class="badge bg-danger">{{ $order->status }}</span>
                                @endswitch
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada pesanan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
