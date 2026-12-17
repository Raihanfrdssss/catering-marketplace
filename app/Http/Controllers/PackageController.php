<?php

namespace App\Http\Controllers;

use App\Http\Requests\PackageRequest;
use App\Models\Package;
use App\Services\CatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        return view('merchant.packages.index', ['packages' => Package::whereHas('merchant', fn ($query) => $query->where('user_id', $request->user()->id))->latest('id')->paginate(20)]);
    }

    public function store(PackageRequest $request, CatalogService $service): RedirectResponse
    {
        $service->createPackage($request->user(), $request->validated());

        return redirect()->route('merchant.packages.index')->with('status', 'Paket berhasil dibuat.');
    }

    public function edit(Package $package): View
    {
        Gate::authorize('update', $package);

        return view('merchant.packages.edit', compact('package'));
    }

    public function update(PackageRequest $request, Package $package, CatalogService $service): RedirectResponse
    {
        Gate::authorize('update', $package);
        $service->updatePackage($request->user(), $package, $request->validated());

        return redirect()->route('merchant.packages.index')->with('status', 'Paket berhasil diperbarui.');
    }

    public function archive(Request $request, Package $package, CatalogService $service): RedirectResponse
    {
        Gate::authorize('update', $package);
        $service->archivePackage($request->user(), $package);

        return redirect()->route('merchant.packages.index')->with('status', 'Paket diarsipkan.');
    }
}
