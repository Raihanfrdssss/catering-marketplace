<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCustomerProfileRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Services\CustomerProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('customer.profile', ['user' => $request->user()->load('customerProfile')]);
    }

    public function update(UpdateCustomerProfileRequest $request, CustomerProfileService $service): RedirectResponse
    {
        $service->update($request->user(), $request->validated());

        return redirect()->route('customer.profile')->with('status', 'Profil berhasil disimpan.');
    }

    public function password(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update(['password' => $request->validated('password')]);

        return redirect()->route('customer.profile')->with('status', 'Kata sandi berhasil diperbarui.');
    }
}
