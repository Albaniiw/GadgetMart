<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffAuthController extends Controller
{
    /**
     * Show staff/courier login form
     */
    public function showLogin()
    {
        if (Auth::check() && in_array(Auth::user()->role, ['logistic_staff', 'courier'])) {
            return redirect()->route('dashboard');
        }

        return view('staff.login');
    }

    /**
     * Handle staff/courier login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Check if user exists and is staff or courier
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !in_array($user->role, ['logistic_staff', 'courier'])) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Email atau password salah, atau akun bukan staff/kurir.');
        }

        // Attempt login
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            $user->update(['last_login_at' => now()]);

            $role = $user->isLogisticStaff() ? 'Logistic Staff' : 'Kurir';

            return redirect()->route('dashboard')
                ->with('success', 'Selamat datang ' . $role . ' ' . $user->name . '!');
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'Email atau password salah.');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Logout berhasil.');
    }
}
