<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Store;
use App\Models\CustomerAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $orders = Order::with('user', 'store', 'customerAddress', 'payment', 'shipment')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } elseif ($user->role === 'seller') {
            // Seller hanya melihat pesanan di toko mereka
            $store = $user->store;
            $orders = Order::where('store_id', $store->id)
                ->with('user', 'customerAddress', 'payment', 'shipment')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } else {
            // Customer melihat pesanan mereka sendiri
            $orders = Order::where('user_id', $user->id)
                ->with('store', 'customerAddress', 'payment', 'shipment')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();

        if ($user->role !== 'customer') {
            return back()->with('error', 'Hanya customer yang bisa membuat pesanan!');
        }

        $stores = Store::where('is_active', true)->get();
        $addresses = $user->addresses->where('is_active', true)->get();

        if ($addresses->isEmpty()) {
            return back()->with('error', 'Tambahkan alamat pengiriman terlebih dahulu!');
        }

        return view('orders.create', compact('stores', 'addresses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'customer') {
            return back()->with('error', 'Hanya customer yang bisa membuat pesanan!');
        }

        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'customer_address_id' => 'required|exists:customer_addresses,id',
            'subtotal' => 'required|integer|min:1',
            'shipping_cost' => 'required|integer|min:0',
            'total' => 'required|integer|min:1',
        ]);

        $validated['user_id'] = $user->id;
        $validated['invoice_number'] = 'INV-' . time() . '-' . $user->id;
        $validated['status'] = 'pending_payment';

        Order::create($validated);

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $user = Auth::user();

        // Authorization
        if ($user->role === 'customer' && $user->id !== $order->user_id) {
            return back()->with('error', 'Anda tidak berhak melihat pesanan ini!');
        } elseif ($user->role === 'seller' && $user->store->id !== $order->store_id) {
            return back()->with('error', 'Anda tidak berhak melihat pesanan ini!');
        }

        $order->load('user', 'store', 'customerAddress', 'items.product', 'payment', 'shipment', 'complaint');

        return view('orders.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $user = Auth::user();

        // Only admin and seller can update status
        if ($user->role === 'customer') {
            return back()->with('error', 'Anda tidak berhak mengubah status pesanan!');
        }

        if ($user->role === 'seller' && $user->store->id !== $order->store_id) {
            return back()->with('error', 'Anda tidak berhak mengubah pesanan ini!');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending_payment,paid,packed,shipped,delivered,cancelled'
        ]);

        $order->update($validated);

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    /**
     * Cancel order
     */
    public function cancel(Order $order)
    {
        $user = Auth::user();

        // Only customer and seller can cancel
        if ($user->role === 'customer' && $user->id !== $order->user_id) {
            return back()->with('error', 'Anda tidak berhak membatalkan pesanan ini!');
        } elseif ($user->role === 'seller' && $user->store->id !== $order->store_id) {
            return back()->with('error', 'Anda tidak berhak membatalkan pesanan ini!');
        }

        // Can only cancel if not shipped
        if (in_array($order->status, ['shipped', 'delivered'])) {
            return back()->with('error', 'Tidak bisa membatalkan pesanan yang sudah dikirim!');
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Pesanan berhasil dibatalkan!');
    }
}
