@extends('layouts.portal')
@section('title', 'Ubah alamat')
@section('content')
<p><a href="{{ route('customer.addresses.index') }}">Kembali ke alamat</a></p><h1>Ubah alamat</h1>
@if ($errors->any())<div class="error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('customer.addresses.update', $address) }}">@csrf @method('PATCH')
@include('customer.addresses.fields')<button type="submit">Simpan perubahan</button></form>
@endsection
