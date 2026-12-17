@extends('layouts.auth')
@section('title', 'Atur ulang kata sandi')
@section('content')
<h1>Atur ulang kata sandi</h1>
@if ($errors->any())<div class="error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('password.update') }}">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
<label for="password">Kata sandi baru</label><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
<label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
<button type="submit">Simpan kata sandi</button></form>
@endsection
