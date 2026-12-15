<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | BumiLaku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body>
@php $isWenda = auth()->user()->role === 'wenda'; @endphp
<div class="app">
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand"><i class="bi bi-flower1"></i> Bumi<span>Laku</span></a>

        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-house-fill"></i> Dashboard</a>
            <a href="{{ url('/pesanan') }}" class="{{ request()->is('pesanan*') ? 'active' : '' }}"><i class="bi bi-cart-fill"></i> Pesanan</a>
            <a href="{{ url('/produk') }}" class="{{ request()->is('produk*') ? 'active' : '' }}"><i class="bi bi-box-seam-fill"></i> Produk &amp; Varian</a>
            <a href="{{ url('/stok') }}" class="{{ request()->is('stok*') ? 'active' : '' }}"><i class="bi bi-bar-chart-fill"></i> Stok Harian</a>
            @if($isWenda)
                <a href="{{ url('/rekap') }}" class="{{ request()->is('rekap*') ? 'active' : '' }}"><i class="bi bi-graph-up-arrow"></i> Rekap Penjualan</a>
                <a href="{{ url('/riwayat') }}" class="{{ request()->is('riwayat*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Riwayat Transaksi</a>
                <a href="{{ url('/akun-admin') }}" class="{{ request()->is('akun-admin*') ? 'active' : '' }}"><i class="bi bi-person-fill"></i> Akun Admin</a>
                <a href="{{ url('/pengaturan') }}" class="{{ request()->is('pengaturan*') ? 'active' : '' }}"><i class="bi bi-gear-fill"></i> Pengaturan</a>
            @endif
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit"><i class="bi bi-box-arrow-left"></i> Keluar</button>
        </form>
    </aside>

    <div class="main">
        <header class="topbar">
            <h1>@yield('judul')</h1>
            <div class="user">
                <span>{{ auth()->user()->name }}</span>
                <span class="role-badge">{{ $isWenda ? 'Wenda (Pemilik)' : 'Admin' }}</span>
            </div>
        </header>

        <section class="content">
            @if(session('sukses'))<div class="alert alert-sukses">{{ session('sukses') }}</div>@endif
            @if(session('gagal'))<div class="alert alert-gagal">{{ session('gagal') }}</div>@endif
            @yield('konten')
        </section>
    </div>
</div>
@stack('scripts')
</body>
</html>