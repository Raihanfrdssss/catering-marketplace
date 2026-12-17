<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'merchant';
    }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:255'], 'description' => ['required', 'string', 'max:5000'], 'price_per_portion' => ['required', 'integer', 'min:1', 'max:'.PHP_INT_MAX], 'active' => ['required', 'boolean']];
    }
}
