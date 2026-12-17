@extends('layouts.auth')
@section('title', 'Lupa kata sandi')
@section('content')
<h1>Lupa kata sandi</h1>
<p>Masukkan email akun Anda untuk menerima tautan pemulihan.</p>
@if (session('status'))<p role="status">{{ session('status') }}</p>@endif
@if ($errors->any())<div class="error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('password.email') }}">@csrf
<label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
<button type="submit">Kirim tautan pemulihan</button></form>
<p><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
@endsection
