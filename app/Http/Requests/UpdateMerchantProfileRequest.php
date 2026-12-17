<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMerchantProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'merchant';
    }

    public function rules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:255'], 'description' => ['required', 'string', 'max:5000'],
            'contact' => ['required', 'string', 'max:100'], 'address' => ['required', 'string', 'max:5000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'], 'longitude' => ['required', 'numeric', 'between:-180,180'],
            'minimum_portions' => ['required', 'integer', 'min:1', 'max:4294967295'],
        ];
    }
}
