@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
<h1>Masuk</h1>
@if (session('status'))<p role="status">{{ session('status') }}</p>@endif
@if ($errors->any())<div class="error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('login') }}">@csrf
    <label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
    <label for="password">Kata sandi</label><input id="password" name="password" type="password" required autocomplete="current-password">
    <button type="submit">Masuk</button>
</form><p><a href="{{ route('password.request') }}">Lupa kata sandi?</a></p><p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
