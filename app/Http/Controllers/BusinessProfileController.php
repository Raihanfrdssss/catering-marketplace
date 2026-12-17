<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateBusinessProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusinessProfileController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless($request->user()->customerProfile?->account_type === 'business', 403);

        return view('customer.business-profile', ['profile' => $request->user()->businessProfile()->firstOrFail()]);
    }

    public function update(UpdateBusinessProfileRequest $request): RedirectResponse
    {
        $request->user()->businessProfile()->firstOrFail()->update($request->validated());

        return redirect()->route('customer.business-profile')->with('status', 'Profil bisnis berhasil disimpan.');
    }
}
