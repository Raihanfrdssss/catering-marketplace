<?php

namespace App\Http\Controllers;

use App\Models\BusinessVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BusinessDocumentController extends Controller
{
    public function show(Request $request, BusinessVerification $application): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' || ($user->role === 'customer' && $user->id === $application->user_id), 403);
        abort_unless($application->document_path && Storage::disk('local')->exists($application->document_path), 404);

        return Storage::disk('local')->download($application->document_path, 'dokumen-verifikasi.'.$this->extension($application->document_path), ['X-Content-Type-Options' => 'nosniff']);
    }

    private function extension(string $path): string
    {
        return pathinfo($path, PATHINFO_EXTENSION);
    }
}
