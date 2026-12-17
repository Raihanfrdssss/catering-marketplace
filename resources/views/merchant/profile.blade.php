@extends('layouts.portal')
@section('title', 'Profil merchant')
@section('content')
<p><a href="{{ route('merchant.dashboard') }}">Kembali ke ringkasan</a></p><h1>Profil merchant</h1>
<p>Lengkapi profil untuk memulai onboarding. Persetujuan operasional dan katalog diperlukan sebelum menerima pesanan.</p>
@if (session('status'))<p role="status">{{ session('status') }}</p>@endif
@if ($errors->any())<div class="error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('merchant.profile.update') }}">@csrf @method('PATCH')
@foreach (['business_name' => 'Nama usaha', 'description' => 'Deskripsi usaha', 'contact' => 'Kontak', 'address' => 'Alamat operasional', 'latitude' => 'Lintang lokasi', 'longitude' => 'Bujur lokasi', 'minimum_portions' => 'Minimum porsi'] as $field => $label)
<label for="{{ $field }}">{{ $label }}</label><input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $profile?->$field) }}" @if (in_array($field, ['latitude', 'longitude', 'minimum_portions'])) type="number" step="{{ $field === 'minimum_portions' ? '1' : 'any' }}" @endif required>
@endforeach
<button type="submit">Simpan profil</button></form>
<h2>Ubah kata sandi</h2>
<form method="POST" action="{{ route('merchant.password.update') }}">@csrf @method('PUT')
<label for="current_password">Kata sandi saat ini</label><input id="current_password" type="password" name="current_password" required autocomplete="current-password">
<label for="password">Kata sandi baru</label><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
<label for="password_confirmation">Ulangi kata sandi baru</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
<button type="submit">Ubah kata sandi</button></form>
@endsection
