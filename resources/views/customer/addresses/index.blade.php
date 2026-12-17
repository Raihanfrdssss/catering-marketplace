@extends('layouts.portal')
@section('title', 'Alamat pengiriman')
@section('content')
<p><a href="{{ route('customer.profile') }}">Kembali ke profil</a></p><h1>Alamat pengiriman</h1>
@if (session('status'))<p role="status">{{ session('status') }}</p>@endif
@if ($errors->any())<div class="error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@forelse ($addresses as $item)
<section><h2>{{ $item->label }} @if ($item->is_default)<small>(utama)</small>@endif</h2><p>{{ $item->full_address }}</p><a href="{{ route('customer.addresses.edit', $item) }}">Ubah alamat</a></section>
@if (!$item->is_default)<form method="POST" action="{{ route('customer.addresses.default', $item) }}">@csrf<button type="submit">Jadikan alamat utama</button></form>@endif
@empty <p>Belum ada alamat tersimpan.</p> @endforelse
@if ($canAdd)
<h2>Tambah alamat</h2><form method="POST" action="{{ route('customer.addresses.store') }}">@csrf
@include('customer.addresses.fields', ['address' => null])<button type="submit">Simpan alamat</button></form>
@endif
@endsection
