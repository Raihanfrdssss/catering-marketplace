@extends('layouts.portal')
@section('title', 'Kelola paket')
@section('content')
<p><a href="{{ route('merchant.packages.index') }}">Kembali ke paket</a></p><h1>Kelola paket</h1>
@if($errors->any())<div class="error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@if($package->archived_at)<p>Paket telah diarsipkan.</p>@else
<form method="POST" action="{{ route('merchant.packages.update', $package) }}">@csrf @method('PATCH')
@include('merchant.packages.fields')<button type="submit">Simpan perubahan</button></form>
<details><summary>Arsipkan paket</summary><p>Paket tidak dapat digunakan untuk pengajuan baru. Data historis tetap disimpan.</p><form method="POST" action="{{ route('merchant.packages.archive', $package) }}">@csrf<button type="submit">Ya, arsipkan paket</button></form></details>
@endif
@endsection
