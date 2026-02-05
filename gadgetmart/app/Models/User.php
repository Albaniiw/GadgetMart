<?php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'is_verified',
        'is_approved',
        'phone_verified_at',
        'phone_verification_code',
        'phone_code_expires_at',
        'remember_token',
        'reset_token',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'reset_token',
        'phone_verification_code',
    ];

    protected $casts = [
        'phone_verified_at' => 'datetime',
        'phone_code_expires_at' => 'datetime',
        'is_verified' => 'boolean',
        'is_approved' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    // ===================================
    // RELATIONSHIPS
    // ===================================

    public function store()
    {
        return $this->hasOne(Store::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function customerAddresses()
    {
        return $this->hasMany(CustomerAddress::class);
    }

    public function productReviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function storeReviews()
    {
        return $this->hasMany(StoreReview::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function logisticStaff()
    {
        return $this->hasOne(LogisticStaff::class);
    }

    public function courierShipments()
    {
        return $this->hasMany(Shipment::class, 'courier_id');
    }

    public function shipmentHistories()
    {
        return $this->hasMany(ShipmentHistory::class);
    }

    // ===================================
    // PHONE VERIFICATION METHODS
    // ===================================

    /**
     * Generate phone verification code (4 digits)
     */
    public function generatePhoneVerificationCode()
    {
        $code = rand(1000, 9999); // 4 digit code
        $this->update([
            'phone_verification_code' => $code,
            'phone_code_expires_at' => now()->addMinutes(10), // Valid 10 menit
        ]);
        return $code;
    }

    /**
     * Verify phone with code
     */
    public function verifyPhoneWithCode($code)
    {
        // Check if code matches
        if ($this->phone_verification_code != $code) {
            return false;
        }

        // Check if code expired
        if ($this->phone_code_expires_at < now()) {
            return false;
        }

        // Mark as verified
        $this->update([
            'phone_verified_at' => now(),
            'is_verified' => true,
            'phone_verification_code' => null,
            'phone_code_expires_at' => null,
        ]);

        return true;
    }

    /**
     * Check if phone is verified
     */
    public function hasVerifiedPhone(): bool
    {
        return !is_null($this->phone_verified_at) && $this->is_verified;
    }

    /**
     * Mark phone as verified
     */
    public function markPhoneAsVerified()
    {
        $this->update([
            'phone_verified_at' => now(),
            'is_verified' => true,
        ]);
    }

    // ===================================
    // SELLER APPROVAL METHODS
    // ===================================

    /**
     * Check if seller is approved
     */
    public function isApprovedSeller(): bool
    {
        return $this->isSeller() && $this->is_approved;
    }

    /**
     * Approve seller (admin only)
     */
    public function approveSeller()
    {
        if ($this->isSeller()) {
            $this->update(['is_approved' => true]);
        }
    }

    /**
     * Reject seller (admin only)
     */
    public function rejectSeller()
    {
        if ($this->isSeller()) {
            $this->update(['is_approved' => false]);
        }
    }

    // ===================================
    // ROLE CHECK METHODS
    // ===================================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isCourier(): bool
    {
        return $this->role === 'courier';
    }

    public function isLogisticStaff(): bool
    {
        return $this->role === 'logistic_staff';
    }

    public function canAccessAdmin(): bool
    {
        return in_array($this->role, ['admin', 'seller', 'logistic_staff', 'courier']);
    }

    public function canAccessDashboard(): bool
    {
        // Customer & approved seller bisa akses dashboard
        if ($this->isCustomer()) {
            return $this->hasVerifiedPhone();
        }

        if ($this->isSeller()) {
            return $this->hasVerifiedPhone() && $this->is_approved;
        }

        // Admin, staff, courier bisa akses (dibuat oleh admin/staff)
        return in_array($this->role, ['admin', 'logistic_staff', 'courier']);
    }

    // ===================================
    // ADDRESS METHODS
    // ===================================

    public function getDefaultAddress()
    {
        return $this->customerAddresses()
            ->where('is_default', true)
            ->where('is_active', true)
            ->first();
    }

    public function getActiveAddresses()
    {
        return $this->customerAddresses()
            ->where('is_active', true)
            ->get();
    }

    // ===================================
    // STATISTICS METHODS
    // ===================================

    public function getAverageRating(): float
    {
        if ($this->isCustomer()) {
            $totalReviews = $this->productReviews()->count() + $this->storeReviews()->count();

            if ($totalReviews === 0) {
                return 0;
            }

            $productRating = $this->productReviews()->avg('rating') ?? 0;
            $storeRating = $this->storeReviews()->avg('rating') ?? 0;
            $productCount = $this->productReviews()->count();
            $storeCount = $this->storeReviews()->count();

            return ($productRating * $productCount + $storeRating * $storeCount) / $totalReviews;
        }

        return 0;
    }

    public function getTotalOrdersCount(): int
    {
        return $this->orders()->count();
    }

    public function getCompletedOrdersCount(): int
    {
        return $this->orders()->whereIn('status', ['delivered'])->count();
    }

    public function getPendingOrdersCount(): int
    {
        return $this->orders()->whereIn('status', ['pending_payment', 'paid', 'packed', 'shipped'])->count();
    }

    public function getStoreRating(): float
    {
        if (!$this->isSeller()) {
            return 0;
        }

        return $this->store?->reviews()->avg('rating') ?? 0;
    }

    public function getTotalSpent(): int
    {
        if (!$this->isCustomer()) {
            return 0;
        }

        return $this->orders()->where('status', '!=', 'cancelled')->sum('total');
    }

    public function getCompletedDeliveries(): int
    {
        if (!$this->isCourier()) {
            return 0;
        }

        return $this->courierShipments()->where('status', 'delivered')->count();
    }

    public function getOngoingDeliveries(): int
    {
        if (!$this->isCourier()) {
            return 0;
        }

        return $this->courierShipments()->whereIn('status', ['waiting_pickup', 'in_transit', 'out_for_delivery'])->count();
    }
}
