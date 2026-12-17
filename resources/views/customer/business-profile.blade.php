@extends('layouts.portal')
@section('title', 'Profil bisnis')
@section('content')
<p><a href="{{ route('customer.profile') }}">Kembali ke profil</a></p><h1>Profil bisnis</h1>
@if (session('status'))<p role="status">{{ session('status') }}</p>@endif
@if ($errors->any())<div class="error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('customer.business-profile.update') }}">@csrf @method('PATCH')
@foreach (['organization_name' => 'Nama organisasi', 'organization_type' => 'Jenis organisasi', 'address' => 'Alamat organisasi', 'contact_name' => 'Nama penanggung jawab', 'telephone' => 'Telepon penanggung jawab', 'company_email' => 'Email organisasi'] as $field => $label)
<label for="{{ $field }}">{{ $label }}</label><input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $profile->$field) }}" @if ($field === 'company_email') type="email" @endif required>
@endforeach
<button type="submit">Simpan profil bisnis</button></form>
@endsection
