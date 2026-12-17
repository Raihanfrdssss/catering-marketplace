@extends('layouts.portal')
@section('title', 'Kategori makanan')
@section('content')
<h1>Kategori makanan</h1>
@if(session('status'))<p role="status">{{ session('status') }}</p>@endif
@if($errors->any())<div class="error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@forelse($categories as $category)
<section><h2>{{ $category->name }}</h2><form method="POST" action="{{ route('admin.categories.update', $category) }}">@csrf @method('PATCH')
<label for="name-{{ $category->id }}">Nama kategori</label><input id="name-{{ $category->id }}" name="name" value="{{ $category->name }}" required maxlength="255">
<label for="slug-{{ $category->id }}">Kode URL kategori</label><input id="slug-{{ $category->id }}" name="slug" value="{{ $category->slug }}" required pattern="[a-z0-9]+(-[a-z0-9]+)*">
<input type="hidden" name="active" value="0"><label><input type="checkbox" name="active" value="1" @checked($category->active)> Aktif</label><button type="submit">Simpan kategori</button></form></section>
@empty<p>Belum ada kategori makanan.</p>@endforelse
{{ $categories->links() }}
<h2>Tambah kategori</h2><form method="POST" action="{{ route('admin.categories.store') }}">@csrf
<label for="new-name">Nama kategori</label><input id="new-name" name="name" required maxlength="255">
<label for="new-slug">Kode URL kategori</label><input id="new-slug" name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="masakan-jawa">
<input type="hidden" name="active" value="0"><label><input type="checkbox" name="active" value="1" checked> Aktif</label><button type="submit">Tambah kategori</button></form>
@endsection
