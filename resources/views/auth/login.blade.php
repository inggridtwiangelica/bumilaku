<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | BumiLaku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="login-wrap">
    <div class="login-box">
        <div class="login-kiri">
            <div>Hasil Bumi,<br>untuk <strong>Masa Depan</strong></div>
        </div>
        <div class="login-kanan">
            <div class="brand"><i class="bi bi-flower1"></i>&nbsp;Bumi<span>Laku</span></div>
            <h2>Masuk ke Dashboard</h2>
            <p class="sub">Khusus admin dan Wenda</p>

            <form method="POST" action="{{ route('login.proses') }}">
                @csrf
                <div class="form-group">
                    <input type="email" name="email" class="input" placeholder="Email" value="{{ old('email') }}" required autofocus>
                    @error('email')<div class="error-teks">{{ $message }}</div>@enderror
                </div>
                <div class="form-group pw-wrap">
                    <input type="password" name="password" id="password" class="input" placeholder="Password" required>
                    <button type="button" id="toggle-pw" aria-label="Tampilkan password"><i class="bi bi-eye-slash"></i></button>
                    @error('password')<div class="error-teks">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-hijau btn-blok">Masuk</button>
            </form>
        </div>
    </div>
</div>
<script>
    document.getElementById('toggle-pw').addEventListener('click', function () {
        const input = document.getElementById('password');
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        this.innerHTML = tampil ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
    });
</script>
</body>
</html>