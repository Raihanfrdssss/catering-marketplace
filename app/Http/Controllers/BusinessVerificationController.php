<?php

namespace App\Http\Controllers;

use App\Http\Requests\RejectBusinessVerificationRequest;
use App\Http\Requests\SubmitBusinessVerificationRequest;
use App\Models\BusinessVerification;
use App\Services\BusinessVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusinessVerificationController extends Controller
{
    public function customerIndex(Request $request): View
    {
        return view('customer.business-verification', ['application' => BusinessVerification::where('user_id', $request->user()->id)->latest('id')->first(), 'isBusiness' => $request->user()->customerProfile?->account_type === 'business']);
    }

    public function store(SubmitBusinessVerificationRequest $request, BusinessVerificationService $service): RedirectResponse
    {
        $service->submit($request->user(), $request->safe()->except('document'), $request->file('document'));

        return redirect()->route('customer.business')->with('status', 'Pengajuan telah diterima untuk diperiksa.');
    }

    public function adminIndex(): View
    {
        return view('admin.business-verifications', ['applications' => BusinessVerification::with('user')->latest('id')->paginate(20)]);
    }

    public function approve(Request $request, BusinessVerification $application, BusinessVerificationService $service): RedirectResponse
    {
        $service->decide($application, $request->user(), true);

        return redirect()->route('admin.business')->with('status', 'Pengajuan disetujui.');
    }

    public function reject(RejectBusinessVerificationRequest $request, BusinessVerification $application, BusinessVerificationService $service): RedirectResponse
    {
        $service->decide($application, $request->user(), false, $request->validated('reason'));

        return redirect()->route('admin.business')->with('status', 'Pengajuan ditolak.');
    }
}
