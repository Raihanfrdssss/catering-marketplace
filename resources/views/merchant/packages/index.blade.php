@extends('layouts.portal')
@section('title', 'Paket katering')
@section('content')
<h1>Paket katering</h1>
@if(session('status'))<p role="status">{{ session('status') }}</p>@endif
@if($errors->any())<div class="error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@forelse($packages as $item)
<section><h2>{{ $item->name }}</h2><p>Rp{{ number_format($item->price_per_portion, 0, ',', '.') }} / porsi — {{ $item->archived_at ? 'Diarsipkan' : ($item->active ? 'Aktif' : 'Nonaktif') }}</p><p>{{ $item->description }}</p>
@unless($item->archived_at)<a href="{{ route('merchant.packages.edit', $item) }}">Kelola paket</a>@endunless</section>
@empty<p>Belum ada paket katering. Tambahkan paket pertama Anda.</p>@endforelse
{{ $packages->links() }}
<h2>Tambah paket</h2><form method="POST" action="{{ route('merchant.packages.store') }}">@csrf
@include('merchant.packages.fields', ['package' => null])<button type="submit">Simpan paket</button></form>
@endsection
