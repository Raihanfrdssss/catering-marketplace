@extends('layouts.portal')
@section('title', 'Verifikasi bisnis')
@section('content')
<p><a href="{{ route('admin.dashboard') }}">Kembali ke ringkasan</a></p><h1>Verifikasi bisnis</h1>
@if (session('status'))<p role="status">{{ session('status') }}</p>@endif
@if ($errors->any())<div class="error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@forelse ($applications as $application)
<section><h2>{{ $application->submitted_data['organization_name'] }}</h2>
<p>Pemohon: {{ $application->user->name }} ({{ $application->user->email }})</p>
<p>Jenis: {{ $application->submitted_data['organization_type'] }}<br>Alamat: {{ $application->submitted_data['address'] }}<br>Penanggung jawab: {{ $application->submitted_data['contact_name'] }}<br>Telepon: {{ $application->submitted_data['telephone'] }}<br>Email organisasi: {{ $application->submitted_data['company_email'] }}</p>
<p>Status: {{ ['pending' => 'Menunggu pemeriksaan', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$application->status] }}</p>
@if ($application->document_path)<p><a href="{{ route('business.document', $application) }}">Unduh dokumen pendukung</a></p>@endif
@if ($application->decision_reason)<p>Alasan: {{ $application->decision_reason }}</p>@endif
@if ($application->status === 'pending')
<form method="POST" action="{{ route('admin.business.approve', $application) }}">@csrf<button type="submit">Setujui</button></form>
<form method="POST" action="{{ route('admin.business.reject', $application) }}">@csrf<label for="reason-{{ $application->id }}">Alasan penolakan</label><input id="reason-{{ $application->id }}" name="reason" required><button type="submit">Tolak</button></form>
@endif</section><hr>
@empty<p>Belum ada pengajuan.</p>@endforelse
{{ $applications->links() }}
@endsection
