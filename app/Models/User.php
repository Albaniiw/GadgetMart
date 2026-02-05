<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_approved',
        'is_active',
        'otp_code',
        'otp_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'reset_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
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

    // ===================================
    // EMAIL VERIFICATION METHODS
    // ===================================

    /**
     * Check if email is verified
     */
    public function hasVerifiedEmail(): bool
    {
        return !is_null($this->email_verified_at);
    }

    /**
     * Mark email as verified
     */
    public function markEmailAsVerified()
    {
        $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
        ])->save();
    }

    /**
     * Send email verification notification
     */
    public function sendEmailVerificationNotification()
    {
        // Gunakan notifikasi default Laravel
        $this->notify(new \Illuminate\Auth\Notifications\VerifyEmail);
    }

    // ===================================
    // SELLER APPROVAL METHODS
    // ===================================

    public function isApprovedSeller(): bool
    {
        return $this->isSeller() && $this->is_approved;
    }

    public function approveSeller()
    {
        if ($this->isSeller()) {
            $this->update(['is_approved' => true]);
        }
    }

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

    public function canAccessDashboard(): bool
    {
        // Customer & approved seller bisa akses dashboard
        if ($this->isCustomer()) {
            return $this->hasVerifiedEmail();
        }

        if ($this->isSeller()) {
            return $this->hasVerifiedEmail() && $this->is_approved;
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
