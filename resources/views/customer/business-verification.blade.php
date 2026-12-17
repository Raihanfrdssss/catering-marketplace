@extends('layouts.portal')
@section('title', 'Pengajuan akun bisnis')
@section('content')
<p><a href="{{ route('customer.profile') }}">Kembali ke profil</a></p><h1>Pengajuan akun bisnis</h1>
@if (session('status'))<p role="status">{{ session('status') }}</p>@endif
@if ($errors->any())<div class="error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@if ($application?->document_path)<p><a href="{{ route('business.document', $application) }}">Unduh dokumen pengajuan terakhir</a></p>@endif
@if ($isBusiness)<p>Akun bisnis Anda telah diverifikasi.</p>
@elseif ($application?->status === 'pending')<p>Pengajuan sedang diperiksa.</p>
@else
@if ($application?->status === 'rejected')<p>Pengajuan ditolak: {{ $application->decision_reason }}</p>@endif
<form method="POST" action="{{ route('customer.business.store') }}" enctype="multipart/form-data">@csrf
@foreach (['organization_name' => 'Nama organisasi', 'organization_type' => 'Jenis organisasi', 'address' => 'Alamat organisasi', 'contact_name' => 'Nama penanggung jawab', 'telephone' => 'Telepon penanggung jawab', 'company_email' => 'Email organisasi'] as $field => $label)
<label for="{{ $field }}">{{ $label }}</label><input id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" @if ($field === 'company_email') type="email" @endif required>
@endforeach
<label for="document">Dokumen pendukung (opsional)</label><input id="document" name="document" type="file" accept="{{ implode(',', array_map(fn ($extension) => '.'.$extension, config('kami.business_documents.extensions'))) }}"><small>Format: {{ implode(', ', config('kami.business_documents.extensions')) }}; maksimal {{ config('kami.business_documents.max_kilobytes') }} KB.</small>
<button type="submit">Ajukan verifikasi</button></form>
@endif
@endsection
