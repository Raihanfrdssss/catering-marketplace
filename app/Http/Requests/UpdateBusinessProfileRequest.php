<?php

namespace App\Http\Requests;

class UpdateBusinessProfileRequest extends BusinessVerificationRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'customer' && $this->user()->customerProfile?->account_type === 'business';
    }
}
