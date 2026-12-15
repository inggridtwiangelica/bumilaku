<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BumiLaku')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/publik.css') }}">
</head>
<body>
<header class="nav">
    <div class="wadah nav-isi">
        <a href="{{ route('landing') }}" class="logo"><i class="bi bi-flower1"></i> Bumi<span>Laku</span></a>
        <button class="nav-toggle" id="navToggle" aria-label="Menu"><i class="bi bi-list"></i></button>
        <nav class="nav-menu" id="navMenu">
            <a href="{{ route('landing') }}#tentang">Tentang</a>
            <a href="{{ route('landing') }}#penawaran">Penawaran</a>
            <a href="{{ route('landing') }}#pertanyaan">Pertanyaan</a>
            <a href="{{ route('lacak') }}">Lacak Pesanan</a>
            <a href="{{ route('pesan.form') }}" class="btn btn-hijau">Pesan Sekarang</a>
        </nav>
    </div>
</header>

@yield('konten')

<footer class="footer">
    <div class="wadah footer-isi">
        <div>
            <div class="logo"><i class="bi bi-flower1"></i> Bumi<span>Laku</span></div>
            <p>Hasil Bumi, untuk Masa Depan</p>
        </div>
        <div>
            <h4>Kontak Kami</h4>
            <p><i class="bi bi-telephone-fill"></i> {{ $situs['no_wa'] }}</p>
            <p><i class="bi bi-envelope-fill"></i> {{ $situs['email'] }}</p>
        </div>
        <div>
            <h4>Tautan</h4>
            <div class="footer-tautan">
                <a href="{{ route('landing') }}#tentang">Tentang</a>
                <a href="{{ route('landing') }}#penawaran">Penawaran</a>
                <a href="{{ route('landing') }}#pertanyaan">Pertanyaan</a>
                <a href="{{ route('lacak') }}">Lacak Pesanan</a>
            </div>
        </div>
    </div>
</footer>

<script>
    document.getElementById('navToggle').addEventListener('click', function () {
        document.getElementById('navMenu').classList.toggle('buka');
    });
</script>
@stack('scripts')
</body>
</html>