<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusinessVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'customer';
    }

    public function rules(): array
    {
        return [
            'organization_name' => ['required', 'string', 'max:255'], 'organization_type' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:5000'], 'contact_name' => ['required', 'string', 'max:255'],
            'telephone' => ['required', 'string', 'max:30'], 'company_email' => ['required', 'email', 'max:255'],
        ];
    }
}
