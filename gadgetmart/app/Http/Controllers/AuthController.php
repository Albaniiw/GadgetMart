<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if phone verified
            if (!$user->hasVerifiedPhone) {
                Auth::logout();
                return redirect()->route('phone.verify')
                    ->with('email', $user->email)
                    ->with('error', 'Silakan verifikasi nomor telepon Anda terlebih dahulu.');
            }

            // Check if seller is approved
            if ($user->isSeller && !$user->is_approved) {
                Auth::logout();
                return back()->with('error', 'Akun seller Anda belum disetujui admin.');
            }

            // Update last login
            $user->update(['last_login_at' => now()]);

            // Redirect based on role
            if ($user->isAdmin) {
                return redirect()->route('dashboard')->with('success', 'Login berhasil!');
            } elseif ($user->isSeller) {
                return redirect()->route('dashboard')->with('success', 'Selamat datang seller!');
            } elseif ($user->isCourier) {
                return redirect()->route('shipments.index')->with('success', 'Selamat datang kurir!');
            } elseif ($user->isLogisticStaff) {
                return redirect()->route('shipments.index')->with('success', 'Selamat datang staff!');
            } else {
                // Customer
                return redirect()->route('dashboard')->with('success', 'Login berhasil!');
            }
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'Email atau password salah.');
    }

    /**
     * Show the register form
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    /**
     * Handle register request
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|regex:/^(\+62|62|0)[0-9]{9,12}$/', // Indonesia phone format
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:customer,seller',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_verified' => false,
            'is_approved' => $validated['role'] === 'seller' ? false : true, // Seller belum approved
        ]);

        // Generate verification code
        $code = $user->generatePhoneVerificationCode();

        // TODO: Send SMS dengan code
        // Twilio::message($validated['phone'], "Kode verifikasi Anda: $code");

        return redirect()->route('phone.verify-form')
            ->with('email', $user->email)
            ->with('phone', $user->phone)
            ->with('success', 'Registrasi berhasil! Masukkan kode verifikasi yang dikirim ke nomor Anda.');
    }

    /**
     * Show phone verification form
     */
    public function showPhoneVerifyForm()
    {
        $email = session('email');
        $phone = session('phone');

        if (!$email || !$phone) {
            return redirect()->route('register');
        }

        return view('auth.verify-phone', compact('email', 'phone'));
    }

    /**
     * Verify phone with code
     */
    public function verifyPhone(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|numeric|digits:4',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user->verifyPhoneWithCode($validated['code'])) {
            return back()->with('error', 'Kode verifikasi salah atau sudah kadaluarsa.');
        }

        // For seller, show pending approval message
        if ($user->isSeller()) {
            return redirect()->route('login')
                ->with('success', 'Email terverifikasi! Akun Anda sedang menunggu approval dari admin.');
        }

        // Auto login untuk customer
        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Verifikasi berhasil! Selamat datang ' . $user->name);
    }

    /**
     * Resend verification code
     */
    public function resendVerificationCode(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($user->hasVerifiedPhone()) {
            return back()->with('error', 'Nomor telepon Anda sudah terverifikasi.');
        }

        // Generate new code
        $code = $user->generatePhoneVerificationCode();

        // TODO: Send SMS dengan code baru
        // Twilio::message($user->phone, "Kode verifikasi Anda: $code");

        return back()->with('success', 'Kode verifikasi baru telah dikirim ke nomor Anda.');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil.');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();
        $token = Str::random(60);

        $user->update(['reset_token' => $token]);

        return back()->with('success', 'Link reset password telah dikirim ke email Anda.');
    }

    /**
     * Show reset password form
     */
    public function showResetPassword($token)
    {
        $user = User::where('reset_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Token tidak valid atau sudah kadaluarsa.');
        }

        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Handle reset password request
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('reset_token', $request->token)->first();

        if (!$user) {
            return back()->with('error', 'Token tidak valid.');
        }

        $user->update([
            'password' => Hash::make($request->password),
            'reset_token' => null,
        ]);

        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login dengan password baru.');
    }
}
