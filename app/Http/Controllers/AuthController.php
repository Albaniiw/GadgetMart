<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * =========================
     * SHOW LOGIN FORMS
     * =========================
     */

    public function showUserLogin()
    {
        if (Auth::check() && in_array(Auth::user()->role, ['customer', 'seller'])) {
            return redirect()->route('dashboard');
        }

        Auth::logout();
        return view('auth.login');
    }

    public function showAdminLogin()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('dashboard');
        }

        Auth::logout();
        return view('admin.login');
    }

    public function showStaffLogin()
    {
        if (Auth::check() && in_array(Auth::user()->role, ['logistic_staff', 'courier'])) {
            return redirect()->route('dashboard');
        }

        Auth::logout();
        return view('staff.login');
    }

    /**
     * =========================
     * LOGIN (ALL PORTAL)
     * =========================
     */

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'portal' => 'required|in:user,admin,staff',
        ]);

        if (!Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            return back()->with('error', 'Email atau password salah.');
        }

        $user = Auth::user();

        // USER PORTAL
        if ($request->portal === 'user') {
            if (!in_array($user->role, ['customer', 'seller'])) {
                return $this->reject($request, 'Portal ini hanya untuk customer & seller.');
            }

            if (!$user->email_verified_at) {
                Auth::logout();
                return redirect()->route('otp.form')
                    ->with('email', $user->email)
                    ->with('error', 'Verifikasi OTP dulu.');
            }

            if ($user->role === 'seller' && !$user->is_approved) {
                return $this->reject($request, 'Akun seller belum disetujui admin.');
            }
        }

        // ADMIN PORTAL
        if ($request->portal === 'admin' && $user->role !== 'admin') {
            return $this->reject($request, 'Portal ini hanya untuk admin.');
        }

        // STAFF PORTAL
        if (
            $request->portal === 'staff' &&
            !in_array($user->role, ['logistic_staff', 'courier'])
        ) {
            return $this->reject($request, 'Portal ini hanya untuk staff.');
        }

        $user->update(['last_login_at' => now()]);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Login berhasil. Selamat datang ' . $user->name);
    }

    /**
     * =========================
     * REGISTER (CUSTOMER & SELLER)
     * =========================
     */

    public function showRegister()
    {
        if (Auth::check())
            return redirect()->route('dashboard');
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'customer',
            'is_approved' => true,
        ]);

        // ⛔ JANGAN LOGIN DI SINI
        // Auth::login($user); ❌ HAPUS

        $this->sendOtp($user);

        return redirect()->route('otp.form')
            ->with('email', $user->email);
    }

    /**
     * =========================
     * OTP VERIFICATION
     * =========================
     */

    public function showOtpForm()
    {
        if (!session('email')) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp', [
            'email' => session('email')
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        if ($user->otp_code !== $request->otp) {
            return back()->with('error', 'OTP salah.');
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return back()->with('error', 'OTP sudah kadaluarsa.');
        }

        // ✅ VERIFIKASI EMAIL
        $user->email_verified_at = now();
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        Auth::login($user);

        return redirect()->route('home')
            ->with('success', 'Email berhasil diverifikasi 🎉');
    }

    public function resendOtp(Request $request)
    {
        $user = User::where('email', session('email'))->first();

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        $this->sendOtp($user);

        return back()->with('success', 'OTP dikirim ulang.');
    }

    /**
     * =========================
     * LOGOUT
     * =========================
     */

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('home');
    }

    /**
     * =========================
     * HELPERS
     * =========================
     */

    private function reject(Request $request, string $message)
    {
        Auth::logout();
        $request->session()->invalidate();

        return back()
            ->withInput($request->only('email', 'remember'))
            ->with('error', $message);
    }

    private function sendOtp(User $user)
    {
        $otp = rand(100000, 999999);

        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        Mail::raw(
            "Kode OTP GadgetMart kamu: $otp\nBerlaku 5 menit.",
            function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Kode OTP GadgetMart');
            }
        );
    }
}
