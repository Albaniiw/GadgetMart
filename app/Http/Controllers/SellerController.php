<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerController extends Controller
{
    /**
     * Display list of sellers (admin only)
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user->isAdmin) {
            return back()->with('error', 'Hanya admin yang bisa mengakses halaman ini!');
        }

        // Get sellers with approval status
        $pending = User::where('role', 'seller')
            ->where('is_approved', false)
            ->with('store')
            ->get();

        $approved = User::where('role', 'seller')
            ->where('is_approved', true)
            ->with('store')
            ->paginate(15);

        return view('sellers.index', compact('pending', 'approved'));
    }

    /**
     * Show seller detail
     */
    public function show(User $user)
    {
        $admin = Auth::user();

        if (!$admin->isAdmin) {
            return back()->with('error', 'Hanya admin yang bisa mengakses halaman ini!');
        }

        if ($user->role !== 'seller') {
            return back()->with('error', 'User ini bukan seller!');
        }

        $user->load('store', 'orders', 'storeReviews');

        // Get seller statistics
        $stats = [
            'total_products' => $user->store?->products()->count() ?? 0,
            'total_orders' => $user->orders()->count(),
            'completed_orders' => $user->orders()->where('status', 'delivered')->count(),
            'store_rating' => $user->getStoreRating(),
        ];

        return view('sellers.show', compact('user', 'stats'));
    }

    /**
     * Approve seller (admin only)
     */
    public function approve(User $user)
    {
        $admin = Auth::user();

        if (!$admin->isAdmin) {
            return back()->with('error', 'Hanya admin yang bisa approve seller!');
        }

        if ($user->role !== 'seller') {
            return back()->with('error', 'User ini bukan seller!');
        }

        if (!$user->hasVerifiedPhone()) {
            return back()->with('error', 'Seller belum verifikasi nomor telepon!');
        }

        $user->approveSeller();

        // TODO: Send notification email/SMS ke seller
        // Mail::send('emails.seller-approved', ['user' => $user]);

        return back()->with('success', "Seller '{$user->name}' berhasil disetujui!");
    }

    /**
     * Reject seller (admin only)
     */
    public function reject(Request $request, User $user)
    {
        $admin = Auth::user();

        if (!$admin->isAdmin) {
            return back()->with('error', 'Hanya admin yang bisa reject seller!');
        }

        if ($user->role !== 'seller') {
            return back()->with('error', 'User ini bukan seller!');
        }

        $request->validate([
            'reason' => 'nullable|string|max:255',
        ]);

        $user->rejectSeller();

        // TODO: Send rejection email with reason
        // if ($request->reason) {
        //     Mail::send('emails.seller-rejected', [
        //         'user' => $user,
        //         'reason' => $request->reason
        //     ]);
        // }

        return back()->with('success', "Seller '{$user->name}' berhasil ditolak!");
    }
}
