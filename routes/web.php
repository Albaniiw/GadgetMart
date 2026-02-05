<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerAddressController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ComplaintController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

/*
|--------------------------------------------------------------------------
| GUEST (LOGIN / REGISTER / OTP)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // LOGIN USER
    Route::get('/login', [AuthController::class, 'showUserLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->defaults('portal', 'user');

    // REGISTER
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // ADMIN LOGIN
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->defaults('portal', 'admin');

    // STAFF LOGIN
    Route::get('/staff/login', [AuthController::class, 'showStaffLogin'])->name('staff.login');
    Route::post('/staff/login', [AuthController::class, 'login'])->defaults('portal', 'staff');

    // OTP
    Route::get('/verify-otp', [AuthController::class, 'showOtpForm'])->name('otp.form');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('otp.resend');
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| PROTECTED (AUTH ONLY – OTP SUDAH VALID)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    | SELLER
    */
    Route::resource('stores', StoreController::class);
    Route::resource('products', ProductController::class);

    /*
    | CUSTOMER
    */
    Route::resource('addresses', CustomerAddressController::class);

    Route::resource('orders', OrderController::class)->except(['edit', 'update', 'destroy']);
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    /*
    | PAYMENT
    */
    Route::prefix('payments')->name('payment.')->group(function () {
        Route::get('/order/{order}', [PaymentController::class, 'show'])->name('show');
        Route::post('/order/{order}/create-snap-token', [PaymentController::class, 'createSnapToken'])->name('create-snap-token');
        Route::post('/callback', [PaymentController::class, 'callback'])->name('callback');
        Route::get('/finish', [PaymentController::class, 'finish'])->name('finish');
        Route::get('/error', [PaymentController::class, 'error'])->name('error');
        Route::get('/pending', [PaymentController::class, 'pending'])->name('pending');
    });

    /*
    | SHIPMENT
    */
    Route::resource('shipments', ShipmentController::class)->only(['index', 'show']);
    Route::post('/shipments/scan-barcode', [ShipmentController::class, 'scanBarcode'])->name('shipments.scan');

    /*
    | REVIEW
    */
    Route::post('/reviews/products', [ReviewController::class, 'storeProductReview'])->name('reviews.products.store');
    Route::post('/reviews/stores', [ReviewController::class, 'storeStoreReview'])->name('reviews.stores.store');

    /*
    | COMPLAINT
    */
    Route::resource('complaints', ComplaintController::class)->except(['edit', 'update', 'destroy']);
    Route::post('/complaints/{complaint}/respond', [ComplaintController::class, 'respond'])->name('complaints.respond');
    Route::post('/complaints/{complaint}/resolve', [ComplaintController::class, 'resolve'])->name('complaints.resolve');
});
