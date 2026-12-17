<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Kami Catering</title>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>
<a class="skip-link" href="#konten">Langsung ke konten</a>
<div class="shell">
    <aside class="sidebar"><a class="brand" href="{{ route(auth()->user()->role.'.dashboard') }}">Kami Catering</a><p class="role">{{ ['customer' => 'Pelanggan', 'merchant' => 'Merchant', 'admin' => 'Admin'][auth()->user()->role] }}</p>@include('layouts.portal-nav')</aside>
    <div class="portal-content">
        <header class="topbar"><span>{{ auth()->user()->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form></header>
        <details class="mobile-nav"><summary>Menu navigasi</summary>@include('layouts.portal-nav')</details>
        <main id="konten"><div class="card">@yield('content')</div></main>
    </div>
</div>
</body>
</html>
