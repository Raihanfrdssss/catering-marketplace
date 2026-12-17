<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateMerchantProfileRequest;
use App\Http\Requests\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MerchantProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('merchant.profile', ['profile' => $request->user()->merchantProfile]);
    }

    public function update(UpdateMerchantProfileRequest $request): RedirectResponse
    {
        $request->user()->merchantProfile()->updateOrCreate([], $request->validated());

        return redirect()->route('merchant.profile')->with('status', 'Profil merchant berhasil disimpan.');
    }

    public function password(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update(['password' => $request->validated('password')]);

        return redirect()->route('merchant.profile')->with('status', 'Kata sandi berhasil diperbarui.');
    }
}
