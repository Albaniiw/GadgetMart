<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Cek user role
        $user = Auth::user();

        if ($user->role === 'admin') {
            $data = [
                'totalUsers' => User::count(),
                'totalProducts' => Product::count(),
                'totalOrders' => Order::count(),
            ];

            return view('dashboard.admin.index', $data);
        }

        // Default redirect
        return redirect('/');
    }
}
