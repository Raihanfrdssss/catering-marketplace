<?php

namespace App\Services;

use App\Models\CustomerAddress;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerAddressService
{
    public function create(User $user, array $data): void
    {
        DB::transaction(function () use ($user, $data): void {
            $user = User::query()->lockForUpdate()->findOrFail($user->id);
            $hasAddress = $user->addresses()->exists();
            if ($hasAddress && $user->customerProfile?->account_type !== 'business') {
                throw ValidationException::withMessages(['address' => 'Akun individu dapat menyimpan satu alamat.']);
            }
            $user->addresses()->create($data + ['is_default' => ! $hasAddress]);
        });
    }

    public function update(CustomerAddress $address, array $data): void
    {
        $address->update($data);
    }
}
