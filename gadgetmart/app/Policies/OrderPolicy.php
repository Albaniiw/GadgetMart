<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{

    public function view(User $user, Order $order): bool
    {
        // Customer can view their own orders
        if ($user->id === $order->user_id) {
            return true;
        }

        // Seller can view orders for their store
        if ($user->role === 'seller' && $user->id === $order->store->user_id) {
            return true;
        }

        // Admin can view all orders
        if ($user->role === 'admin') {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'customer';
    }

    public function update(User $user, Order $order): bool
    {
        // Customer can update pending_payment orders
        if ($user->id === $order->user_id && $order->status === 'pending_payment') {
            return true;
        }

        // Seller can update their orders (packed, shipped, etc)
        if ($user->role === 'seller' && $user->id === $order->store->user_id) {
            return true;
        }

        return false;
    }

    public function cancel(User $user, Order $order): bool
    {
        // Customer can cancel pending_payment orders
        if ($user->id === $order->user_id && $order->status === 'pending_payment') {
            return true;
        }

        return false;
    }
}
