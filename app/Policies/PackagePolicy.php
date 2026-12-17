<?php

namespace App\Policies;

use App\Models\Package;
use App\Models\User;

class PackagePolicy
{
    public function update(User $user, Package $package): bool
    {
        return $user->role === 'merchant' && $package->merchant->user_id === $user->id;
    }
}
