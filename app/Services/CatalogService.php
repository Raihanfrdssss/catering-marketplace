<?php

namespace App\Services;

use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CatalogService
{
    public function createPackage(User $user, array $data): void
    {
        $merchant = $user->merchantProfile;
        if (! $merchant) {
            throw ValidationException::withMessages(['profile' => 'Lengkapi profil merchant terlebih dahulu.']);
        }
        DB::transaction(function () use ($merchant, $data, $user): void {
            $package = $merchant->packages()->create($data);
            $this->log($user, $package, 'package.created', null);
        });
    }

    public function updatePackage(User $user, Package $package, array $data): void
    {
        DB::transaction(function () use ($user, $package, $data): void {
            $package = Package::query()->lockForUpdate()->findOrFail($package->id);
            if ($package->archived_at) {
                throw ValidationException::withMessages(['package' => 'Paket telah diarsipkan.']);
            }
            $before = $package->only(['name', 'description', 'price_per_portion', 'active']);
            $package->update($data);
            $this->log($user, $package, 'package.updated', $before);
        });
    }

    public function archivePackage(User $user, Package $package): void
    {
        DB::transaction(function () use ($user, $package): void {
            $package = Package::query()->lockForUpdate()->findOrFail($package->id);
            if (! $package->archived_at) {
                $before = $package->only(['name', 'description', 'price_per_portion', 'active']);
                $package->forceFill(['active' => false, 'archived_at' => now()])->save();
                $this->log($user, $package, 'package.archived', $before);
            }
        });
    }

    private function log(User $user, Package $package, string $action, ?array $before): void
    {
        DB::table('activity_logs')->insert([
            'actor_id' => $user->id, 'action' => $action, 'resource_type' => 'package', 'resource_id' => $package->id,
            'before_values' => $before === null ? null : json_encode($before, JSON_THROW_ON_ERROR),
            'after_values' => json_encode($package->only(['name', 'description', 'price_per_portion', 'active', 'archived_at']), JSON_THROW_ON_ERROR),
            'result' => 'succeeded', 'occurred_at' => now(),
        ]);
    }
}
