<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Complaint;

class ComplaintPolicy
{

    public function view(User $user, Complaint $complaint): bool
    {
        // Customer can view their own complaints
        if ($user->id === $complaint->user_id) {
            return true;
        }

        // Admin can view all complaints
        if ($user->role === 'admin') {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'customer';
    }

    public function respond(User $user, Complaint $complaint): bool
    {
        return $user->role === 'admin';
    }
}
