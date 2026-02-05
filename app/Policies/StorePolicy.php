<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Store;

class StorePolicy
{

    public function view(User $user, Store $store): bool
    {
        return true; // Everyone can view stores
    }

    public function create(User $user): bool
    {
        return $user->role === 'seller' && !$user->store;
    }

    public function update(User $user, Store $store): bool
    {
        return $user->id === $store->user_id;
    }

    public function delete(User $user, Store $store): bool
    {
        return $user->id === $store->user_id && $user->role === 'admin';
    }
}
