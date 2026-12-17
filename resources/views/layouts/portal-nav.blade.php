<nav class="portal-nav" aria-label="Navigasi portal">
    <a href="{{ route(auth()->user()->role.'.dashboard') }}" @if(request()->routeIs(auth()->user()->role.'.dashboard')) aria-current="page" @endif>Ringkasan</a>
    @if(auth()->user()->role === 'customer')
        <a href="{{ route('customer.profile') }}" @if(request()->routeIs('customer.profile')) aria-current="page" @endif>Profil</a>
        <a href="{{ route('customer.addresses.index') }}" @if(request()->routeIs('customer.addresses.*')) aria-current="page" @endif>Alamat pengiriman</a>
        <a href="{{ route('customer.business') }}" @if(request()->routeIs('customer.business')) aria-current="page" @endif>Pengajuan bisnis</a>
        @if(auth()->user()->customerProfile?->account_type === 'business')<a href="{{ route('customer.business-profile') }}" @if(request()->routeIs('customer.business-profile')) aria-current="page" @endif>Profil bisnis</a>@endif
    @elseif(auth()->user()->role === 'merchant')
        <a href="{{ route('merchant.packages.index') }}" @if(request()->routeIs('merchant.packages.*')) aria-current="page" @endif>Paket katering</a>
        <a href="{{ route('merchant.profile') }}" @if(request()->routeIs('merchant.profile')) aria-current="page" @endif>Profil merchant</a>
    @elseif(auth()->user()->role === 'admin')
        <a href="{{ route('admin.categories') }}" @if(request()->routeIs('admin.categories*')) aria-current="page" @endif>Kategori makanan</a>
        <a href="{{ route('admin.business') }}" @if(request()->routeIs('admin.business')) aria-current="page" @endif>Verifikasi bisnis</a>
    @endif
</nav>
