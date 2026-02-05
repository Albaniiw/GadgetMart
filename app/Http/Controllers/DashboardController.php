<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Redirect ke dashboard yang sesuai dengan role user
     *
     * Flow:
     * Admin         → Admin Dashboard (/admin/dashboard)
     * Seller        → Seller Dashboard (/seller/dashboard)
     * Staff/Courier → Staff Dashboard (/staff/dashboard)
     * Customer      → Customer Dashboard (/customer/dashboard - landing page products)
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('home');
        }

        // Admin Dashboard
        if ($user->isAdmin()) {
            return view('admin.dashboard');
        }

        // Seller Dashboard
        if ($user->isSeller()) {
            if (!$user->is_approved) {
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', '⏳ Akun seller Anda sedang menunggu persetujuan admin.');
            }
            return view('dashboard.seller');
        }

        // Logistic Staff & Courier Dashboard
        if ($user->isLogisticStaff() || $user->isCourier()) {
            return view('staff.dashboard');
        }

        // Customer Dashboard (Landing Page dengan Products)
        if ($user->isCustomer()) {
            $products = \App\Models\Product::where('is_approved', true)
                ->with('category', 'store')
                ->paginate(12);

            return view('home', compact('products'));
        }

        // Fallback
        return abort(403, 'Role tidak dikenali');
    }
}
