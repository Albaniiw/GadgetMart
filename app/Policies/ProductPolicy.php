<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Product;

class ProductPolicy
{

    public function view(User $user, Product $product): bool
    {
        return true; // Everyone can view products
    }

    public function create(User $user): bool
    {
        return $user->role === 'seller' && $user->store;
    }

    public function update(User $user, Product $product): bool
    {
        return $user->id === $product->store->user_id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->id === $product->store->user_id;
    }
}
