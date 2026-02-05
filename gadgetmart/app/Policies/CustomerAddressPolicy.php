<?php
namespace App\Policies;

use App\Models\User;
use App\Models\CustomerAddress;

class CustomerAddressPolicy
{

    public function view(User $user, CustomerAddress $address): bool
    {
        return $user->id === $address->user_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'customer';
    }

    public function update(User $user, CustomerAddress $address): bool
    {
        return $user->id === $address->user_id;
    }

    public function delete(User $user, CustomerAddress $address): bool
    {
        return $user->id === $address->user_id;
    }
}
