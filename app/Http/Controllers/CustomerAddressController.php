<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerAddressRequest;
use App\Models\CustomerAddress;
use App\Services\CustomerAddressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomerAddressController extends Controller
{
    public function index(Request $request): View
    {
        return view('customer.addresses.index', ['addresses' => $request->user()->addresses()->orderByDesc('is_default')->get(), 'canAdd' => $request->user()->customerProfile?->account_type === 'business' || ! $request->user()->addresses()->exists()]);
    }

    public function store(CustomerAddressRequest $request, CustomerAddressService $service): RedirectResponse
    {
        $service->create($request->user(), $request->validated());

        return redirect()->route('customer.addresses.index')->with('status', 'Alamat berhasil disimpan.');
    }

    public function edit(CustomerAddress $address): View
    {
        Gate::authorize('update', $address);

        return view('customer.addresses.edit', compact('address'));
    }

    public function update(CustomerAddressRequest $request, CustomerAddress $address, CustomerAddressService $service): RedirectResponse
    {
        Gate::authorize('update', $address);
        $service->update($address, $request->validated());

        return redirect()->route('customer.addresses.index')->with('status', 'Alamat berhasil diperbarui.');
    }

    public function setDefault(Request $request, CustomerAddress $address, CustomerAddressService $service): RedirectResponse
    {
        Gate::authorize('update', $address);
        $service->setDefault($request->user(), $address);

        return redirect()->route('customer.addresses.index')->with('status', 'Alamat utama diperbarui.');
    }
}
