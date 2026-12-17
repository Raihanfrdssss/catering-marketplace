@extends('layouts.auth')
@section('title', 'Buat akun')
@section('content')
<h1>Buat akun</h1>
@if ($errors->any())<div class="error" role="alert"><p>Periksa kembali isian Anda.</p><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('register') }}">@csrf
    <fieldset><legend>Jenis akun</legend>
        <label><input type="radio" name="role" value="customer" @checked(old('role', 'customer') === 'customer')> Pelanggan</label>
        <label><input type="radio" name="role" value="merchant" @checked(old('role') === 'merchant')> Merchant</label>
    </fieldset>
    <label for="name">Nama</label><input id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
    <label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
    <label for="password">Kata sandi</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
    <label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
    <button type="submit">Daftar</button>
</form><p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
