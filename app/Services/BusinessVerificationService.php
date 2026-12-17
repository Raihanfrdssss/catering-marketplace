<?php

namespace App\Services;

use App\Models\BusinessProfile;
use App\Models\BusinessVerification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BusinessVerificationService
{
    public function submit(User $customer, array $data): void
    {
        DB::transaction(function () use ($customer, $data): void {
            $customer = User::query()->lockForUpdate()->findOrFail($customer->id);
            if ($customer->customerProfile?->account_type === 'business' || BusinessVerification::where('user_id', $customer->id)->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['application' => 'Akun bisnis sudah aktif atau pengajuan masih diperiksa.']);
            }
            BusinessVerification::create(['user_id' => $customer->id, 'submitted_data' => $data, 'status' => 'pending']);
        });
    }

    public function decide(BusinessVerification $application, User $admin, bool $approve, ?string $reason = null): void
    {
        DB::transaction(function () use ($application, $admin, $approve, $reason): void {
            $application = BusinessVerification::query()->lockForUpdate()->findOrFail($application->id);
            if ($application->status !== 'pending') {
                throw ValidationException::withMessages(['application' => 'Pengajuan ini sudah diputuskan.']);
            }
            $customer = User::query()->lockForUpdate()->findOrFail($application->user_id);
            if ($approve) {
                BusinessProfile::updateOrCreate(['user_id' => $customer->id], $application->submitted_data + ['verified_at' => now()]);
                $customer->customerProfile()->updateOrCreate([], ['account_type' => 'business']);
            }
            $application->update(['status' => $approve ? 'approved' : 'rejected', 'reviewer_id' => $admin->id, 'decision_reason' => $reason, 'decided_at' => now()]);
        });
    }
}
