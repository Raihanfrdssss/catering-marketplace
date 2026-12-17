<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class CustomerProfileService
{
    public function update(User $user, array $data): void
    {
        DB::transaction(function () use ($user, $data): void {
            $user->update(['name' => $data['name'], 'email' => $data['email']]);
            $user->customerProfile()->updateOrCreate([], ['telephone' => $data['telephone'] ?? null]);
        });
    }
}
