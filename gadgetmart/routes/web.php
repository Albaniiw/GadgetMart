<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\StaffAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LogisticStaffController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerAddressController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ComplaintController;
use Illuminate\Support\Facades\Route;

/**
 * ============================================
 * PUBLIC ROUTES (No Authentication Required)
 * ============================================
 */

/**
 * Home/Landing Page
 * Accessible oleh siapa saja
 */
Route::get('/', function () {
    return view('home');
})->name('home');

/**
 * Product Browsing (Public)
 * Customer bisa lihat produk tanpa login
 */
Route::get('/products', [ProductController::class, 'index'])->name('products.public.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.public.show');

/**
 * ============================================
 * AUTHENTICATION ROUTES (Guest Only)
 * ============================================
 * Routes ini hanya accessible jika user belum login
 */

Route::middleware('guest')->group(function () {

    // ==========================================
    // CUSTOMER & SELLER LOGIN/REGISTER
    // ==========================================

    /**
     * Register Page
     * Customer & Seller bisa daftar di sini
     */
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    /**
     * Login Page (Customer & Seller)
     * Email + Password login
     */
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    /**
     * Phone Verification Routes
     * Setelah register, customer/seller harus verifikasi nomor telepon
     */
    Route::get('/verify-phone', [AuthController::class, 'showPhoneVerifyForm'])->name('phone.verify-form');
    Route::post('/verify-phone', [AuthController::class, 'verifyPhone'])->name('phone.verify');
    Route::post('/resend-verification', [AuthController::class, 'resendVerificationCode'])->name('verification.resend');

    /**
     * Forgot & Reset Password Routes
     * Untuk customer/seller yang lupa password
     */
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    // ==========================================
    // ADMIN LOGIN (Separate Portal)
    // ==========================================

    /**
     * Admin Login
     * Akses khusus untuk admin saja
     * Admin adalah user dengan role = 'admin'
     */
    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');

    // ==========================================
    // STAFF & COURIER LOGIN (Separate Portal)
    // ==========================================

    /**
     * Staff & Courier Login
     * Akses untuk logistic staff dan courier
     * Mereka dibuat oleh admin, bukan self-register
     */
    Route::get('/staff/login', [StaffAuthController::class, 'showLogin'])->name('staff.login');
    Route::post('/staff/login', [StaffAuthController::class, 'login'])->name('staff.login.post');
});

/**
 * ============================================
 * AUTHENTICATED ROUTES (Auth Required)
 * ============================================
 * Semua routes di bawah ini memerlukan user sudah login
 */

Route::middleware(['auth'])->group(function () {

    // ==========================================
    // LOGOUT ROUTES (Semua role)
    // ==========================================

    /**
     * Logout untuk customer/seller
     */
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /**
     * Logout untuk admin
     */
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    /**
     * Logout untuk staff/courier
     */
    Route::post('/staff/logout', [StaffAuthController::class, 'logout'])->name('staff.logout');

    /**
     * ==========================================
     * DASHBOARD (Semua role bisa akses)
     * ==========================================
     * Tapi dashboard berbeda-beda sesuai role
     * Lihat app/Http/Controllers/DashboardController
     */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /**
     * ==========================================
     * CUSTOMER ROUTES (Pembeli)
     * ==========================================
     */

    /**
     * Customer Addresses
     * Customer bisa manage alamat pengiriman
     */
    Route::prefix('addresses')->name('customer-addresses.')->group(function () {
        Route::get('/', [CustomerAddressController::class, 'index'])->name('index');           // Lihat semua alamat
        Route::get('/create', [CustomerAddressController::class, 'create'])->name('create');   // Form tambah alamat
        Route::post('/', [CustomerAddressController::class, 'store'])->name('store');          // Simpan alamat baru
        Route::get('/{customerAddress}/edit', [CustomerAddressController::class, 'edit'])->name('edit');     // Form edit
        Route::put('/{customerAddress}', [CustomerAddressController::class, 'update'])->name('update');       // Update alamat
        Route::delete('/{customerAddress}', [CustomerAddressController::class, 'destroy'])->name('destroy');   // Hapus alamat
    });

    /**
     * Orders (Customer & Seller & Admin)
     * Customer membuat pesanan
     * Seller lihat pesanan masuk ke tokonya
     * Admin lihat semua pesanan
     */
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');                          // List pesanan
        Route::get('/create', [OrderController::class, 'create'])->name('create');                  // Form checkout
        Route::post('/', [OrderController::class, 'store'])->name('store');                         // Simpan pesanan baru
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');                     // Detail pesanan
        Route::post('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');         // Batalkan pesanan
        Route::post('/{order}/status', [OrderController::class, 'updateStatus'])->name('updateStatus'); // Update status (seller/admin)
        Route::get('/{order}/payment-confirmation', [OrderController::class, 'paymentConfirmation'])->name('payment-confirmation'); // Konfirmasi pembayaran
    });

    /**
     * Payments (Midtrans Integration)
     * Customer melakukan pembayaran
     */
    Route::prefix('payments')->name('payment.')->group(function () {
        Route::get('/order/{order}', [PaymentController::class, 'show'])->name('show');                           // Show payment page
        Route::post('/order/{order}/create-snap-token', [PaymentController::class, 'createSnapToken'])->name('create-snap-token'); // Buat snap token
        Route::post('/callback', [PaymentController::class, 'callback'])->withoutMiddleware(['auth', 'verified'])->name('callback'); // Midtrans callback
        Route::get('/finish', [PaymentController::class, 'finish'])->name('finish');                 // Success page
        Route::get('/error', [PaymentController::class, 'error'])->name('error');                   // Error page
        Route::get('/pending', [PaymentController::class, 'pending'])->name('pending');              // Pending page
    });

    /**
     * Shipments
     * Customer tracking pesanan
     * Courier update shipment
     * Staff manage shipment
     */
    Route::prefix('shipments')->name('shipments.')->group(function () {
        Route::get('/', [ShipmentController::class, 'index'])->name('index');                   // List shipments
        Route::get('/{shipment}', [ShipmentController::class, 'show'])->name('show');           // Detail shipment/tracking
        Route::post('/{shipment}/status', [ShipmentController::class, 'updateStatus'])->name('updateStatus'); // Update status (courier/staff)
        Route::get('/{shipment}/history', [ShipmentController::class, 'history'])->name('history');           // Riwayat pengiriman
        Route::post('/scan-barcode', [ShipmentController::class, 'scanBarcode'])->name('scan-barcode');       // Scan barcode
    });

    /**
     * Reviews
     * Customer bisa memberikan review ke product dan store
     */
    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::post('/products', [ReviewController::class, 'storeProductReview'])->name('products.store');  // Review produk
        Route::post('/stores', [ReviewController::class, 'storeStoreReview'])->name('stores.store');        // Review toko
    });

    /**
     * Complaints
     * Customer bisa buat komplain untuk pesanan
     * Admin bisa respond dan resolve komplain
     */
    Route::prefix('complaints')->name('complaints.')->group(function () {
        Route::get('/', [ComplaintController::class, 'index'])->name('index');                   // List komplain
        Route::get('/create', [ComplaintController::class, 'create'])->name('create');           // Form tambah komplain
        Route::post('/', [ComplaintController::class, 'store'])->name('store');                  // Simpan komplain
        Route::get('/{complaint}', [ComplaintController::class, 'show'])->name('show');          // Detail komplain
        Route::post('/{complaint}/respond', [ComplaintController::class, 'respond'])->name('respond');   // Admin respond
        Route::post('/{complaint}/resolve', [ComplaintController::class, 'resolve'])->name('resolve');   // Admin resolve
        Route::post('/{complaint}/close', [ComplaintController::class, 'close'])->name('close');         // Tutup komplain
    });

    /**
     * ==========================================
     * SELLER ROUTES (Penjual)
     * ==========================================
     * Seller bisa manage toko dan produk mereka
     */

    /**
     * Stores
     * Seller manage toko mereka
     * Note: Authorization di controller, seller hanya bisa manage toko mereka sendiri
     */
    Route::prefix('stores')->name('stores.')->group(function () {
        Route::get('/', [StoreController::class, 'index'])->name('index');                 // List toko (seller hanya lihat toko mereka)
        Route::get('/create', [StoreController::class, 'create'])->name('create');         // Form buat toko baru
        Route::post('/', [StoreController::class, 'store'])->name('store');                // Simpan toko baru
        Route::get('/{store}', [StoreController::class, 'show'])->name('show');            // Detail toko
        Route::get('/{store}/edit', [StoreController::class, 'edit'])->name('edit');       // Form edit toko
        Route::put('/{store}', [StoreController::class, 'update'])->name('update');        // Update toko
        Route::delete('/{store}', [StoreController::class, 'destroy'])->name('destroy');   // Hapus toko
    });

    /**
     * Products
     * Seller bisa tambah, edit, hapus produk
     * Admin bisa manage semua produk
     */
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');               // List produk
        Route::get('/create', [ProductController::class, 'create'])->name('create');       // Form tambah produk
        Route::post('/', [ProductController::class, 'store'])->name('store');              // Simpan produk baru
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');   // Form edit produk
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');    // Update produk
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy'); // Hapus produk
    });

    /**
     * ==========================================
     * ADMIN ROUTES (Admin Only)
     * ==========================================
     * Middleware 'can:manage-sellers' dll ada di setiap group
     * Lihat app/Providers/AuthServiceProvider untuk gates
     */

    /**
     * Seller Management
     * Admin bisa approve/reject seller yang baru daftar
     */
    Route::middleware('can:manage-sellers')->group(function () {
        Route::get('/sellers', [SellerController::class, 'index'])->name('sellers.index');           // List seller (pending & approved)
        Route::get('/sellers/{user}', [SellerController::class, 'show'])->name('sellers.show');      // Detail seller
        Route::post('/sellers/{user}/approve', [SellerController::class, 'approve'])->name('sellers.approve');   // Approve seller
        Route::post('/sellers/{user}/reject', [SellerController::class, 'reject'])->name('sellers.reject');      // Reject seller

        /**
         * Categories
         * Admin bisa manage kategori produk
         */
        Route::resource('categories', CategoryController::class); // CRUD kategori (index, create, store, edit, update, destroy)
    });

    /**
     * Logistic Staff Management
     * Admin buat logistic staff baru
     * Staff dibuat oleh admin (bukan self-register)
     */
    Route::middleware('can:manage-staff')->group(function () {
        Route::resource('staff', LogisticStaffController::class); // CRUD logistic staff
    });

    /**
     * Courier Management
     * Admin & Logistic Staff bisa buat courier
     * Logistic staff hanya manage courier di warehouse mereka
     * Admin manage semua courier
     */
    Route::middleware('can:manage-couriers')->group(function () {
        Route::resource('couriers', CourierController::class);                                                    // CRUD courier
        Route::post('couriers/{courier}/reset-password', [CourierController::class, 'resetPassword'])->name('couriers.reset-password');     // Reset password courier
        Route::post('couriers/{courier}/deactivate', [CourierController::class, 'deactivate'])->name('couriers.deactivate');               // Deactivate courier
        Route::get('couriers/{courier}/statistics', [CourierController::class, 'statistics'])->name('couriers.statistics');                // Lihat statistik courier
    });
});

/**
 * ============================================
 * ROUTE SUMMARY
 * ============================================
 *
 * PUBLIC ROUTES (No Auth):
 * - GET  /                          (Home/Landing Page)
 * - GET  /products                  (Lihat semua produk)
 * - GET  /products/{product}        (Detail produk)
 *
 * GUEST ROUTES (Only guest):
 * - GET  /login, /register          (Customer/Seller login & register)
 * - GET  /verify-phone, POST        (Phone verification)
 * - GET  /forgot-password, POST     (Reset password)
 * - GET  /admin/login, POST         (Admin login)
 * - GET  /staff/login, POST         (Staff/Courier login)
 *
 * AUTHENTICATED ROUTES (Auth required):
 * - Customer: orders, payments, shipments, reviews, complaints, addresses
 * - Seller: stores, products (own only)
 * - Admin: sellers, categories, staff, couriers
 * - Staff/Courier: shipments, couriers (own warehouse)
 *
 * AUTHORIZATION:
 * - Customer/Seller: Verifikasi phone + approval (seller)
 * - Admin: Role = 'admin'
 * - Logistic Staff: Role = 'logistic_staff'
 * - Courier: Role = 'courier'
 *
 * GATES (app/Providers/AuthServiceProvider):
 * - can:manage-sellers (admin only)
 * - can:manage-staff (admin only)
 * - can:manage-couriers (admin & staff)
 *
 * ============================================
 */
