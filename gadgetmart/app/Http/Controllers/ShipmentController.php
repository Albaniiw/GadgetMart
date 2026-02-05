<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentController extends Controller
{
    /**
     * Display a listing of shipments
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $shipments = Shipment::with('order.user', 'order.store', 'courier')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } elseif ($user->role === 'courier') {
            // Courier hanya melihat pengiriman mereka
            $shipments = Shipment::where('courier_id', $user->id)
                ->with('order.user', 'order.store')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } elseif ($user->role === 'logistic_staff') {
            $shipments = Shipment::with('order.user', 'order.store', 'courier')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } else {
            // Customer melihat pengiriman pesanan mereka
            $shipments = Shipment::whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
                ->with('order.store', 'courier')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        return view('shipments.index', compact('shipments'));
    }

    /**
     * Show shipment detail
     */
    public function show(Shipment $shipment)
    {
        $user = Auth::user();

        // Authorization
        if ($user->role === 'customer' && $user->id !== $shipment->order->user_id) {
            return back()->with('error', 'Anda tidak berhak melihat pengiriman ini!');
        } elseif ($user->role === 'courier' && $user->id !== $shipment->courier_id) {
            return back()->with('error', 'Anda tidak berhak melihat pengiriman ini!');
        }

        $shipment->load('order.user', 'order.store', 'order.customerAddress', 'histories.warehouse', 'courier');

        return view('shipments.show', compact('shipment'));
    }

    /**
     * Update shipment status
     */
    public function updateStatus(Request $request, Shipment $shipment)
    {
        $user = Auth::user();

        // Only courier and logistic staff can update
        if (!in_array($user->role, ['courier', 'logistic_staff', 'admin'])) {
            return back()->with('error', 'Anda tidak berhak mengubah status pengiriman!');
        }

        if ($user->role === 'courier' && $user->id !== $shipment->courier_id) {
            return back()->with('error', 'Anda tidak berhak mengubah pengiriman ini!');
        }

        $validated = $request->validate([
            'status' => 'required|in:waiting_pickup,in_transit,arrived_dc,out_for_delivery,delivered,returned',
            'description' => 'required|string|max:255',
        ]);

        // Update shipment status
        $shipment->update(['status' => $validated['status']]);

        // Update picked_at if picking up
        if ($validated['status'] === 'in_transit' && !$shipment->picked_at) {
            $shipment->update(['picked_at' => now()]);
        }

        // Update delivered_at if delivered
        if ($validated['status'] === 'delivered' && !$shipment->delivered_at) {
            $shipment->update(['delivered_at' => now()]);
        }

        // Add history
        ShipmentHistory::create([
            'shipment_id' => $shipment->id,
            'user_id' => $user->id,
            'status' => $validated['status'],
            'description' => $validated['description'],
        ]);

        return back()->with('success', 'Status pengiriman berhasil diperbarui!');
    }

    /**
     * Scan barcode
     */
    public function scanBarcode(Request $request)
    {
        $validated = $request->validate([
            'barcode' => 'required|string',
        ]);

        $shipment = Shipment::where('barcode', $validated['barcode'])->first();

        if (!$shipment) {
            return back()->with('error', 'Barcode tidak ditemukan!');
        }

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Pengiriman ditemukan!');
    }

    /**
     * Get shipment history
     */
    public function history(Shipment $shipment)
    {
        $user = Auth::user();

        if ($user->role === 'customer' && $user->id !== $shipment->order->user_id) {
            return back()->with('error', 'Anda tidak berhak melihat pengiriman ini!');
        }

        $shipment->load('histories.warehouse', 'histories.user');

        return view('shipments.history', compact('shipment'));
    }
}
