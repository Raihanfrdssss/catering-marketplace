@extends('layouts.portal')
@section('title', 'Profil pelanggan')
@section('content')
<p><a href="{{ route('customer.dashboard') }}">Kembali ke ringkasan</a></p>
<h1>Profil pelanggan</h1>
<p><a href="{{ route('customer.addresses.index') }}">Kelola alamat pengiriman</a></p>
<p>Jenis akun: {{ $user->customerProfile?->account_type === 'business' ? 'Bisnis' : 'Individu' }}</p>
<p><a href="{{ route('customer.business') }}">Pengajuan akun bisnis</a></p>
@if ($user->customerProfile?->account_type === 'business')<p><a href="{{ route('customer.business-profile') }}">Ubah profil bisnis</a></p>@endif
@if (session('status'))<p role="status">{{ session('status') }}</p>@endif
@if ($errors->any())<div class="error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('customer.profile.update') }}">@csrf @method('PATCH')
<label for="name">Nama</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
<label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
<label for="telephone">Telepon</label><input id="telephone" type="tel" name="telephone" value="{{ old('telephone', $user->customerProfile?->telephone) }}" autocomplete="tel">
<button type="submit">Simpan profil</button></form>
<h2>Ubah kata sandi</h2>
<form method="POST" action="{{ route('customer.password.update') }}">@csrf @method('PUT')
<label for="current_password">Kata sandi saat ini</label><input id="current_password" type="password" name="current_password" required autocomplete="current-password">
<label for="password">Kata sandi baru</label><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
<label for="password_confirmation">Ulangi kata sandi baru</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
<button type="submit">Ubah kata sandi</button></form>
@endsection
