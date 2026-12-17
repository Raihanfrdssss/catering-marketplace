<?php

namespace App\Policies;

use App\Models\CustomerAddress;
use App\Models\User;

class CustomerAddressPolicy
{
    public function update(User $user, CustomerAddress $address): bool
    {
        return $user->role === 'customer' && $address->user_id === $user->id;
    }
}
