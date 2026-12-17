@extends('layouts.auth')
@section('title', 'Ringkasan')
@section('content')
<h1>Ringkasan</h1>
<p>Selamat datang, {{ auth()->user()->name }}.</p>
<p>Akun: {{ ['customer' => 'Pelanggan', 'merchant' => 'Merchant', 'admin' => 'Admin'][$role] }}</p>
@if ($role === 'customer')<p><a href="{{ route('customer.profile') }}">Profil saya</a></p>@endif
@if ($role === 'admin')<p><a href="{{ route('admin.business') }}">Verifikasi bisnis</a></p>@endif
@if ($role === 'merchant')<p><a href="{{ route('merchant.profile') }}">Profil merchant</a></p>@endif
<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
@endsection
