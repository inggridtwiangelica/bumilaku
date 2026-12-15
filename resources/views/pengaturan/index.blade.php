@extends('layouts.dashboard')
@section('title', 'Pengaturan')
@section('judul', 'Pengaturan')

@section('konten')
@include('partials.errors')

<form method="POST" action="{{ route('pengaturan.simpan') }}" enctype="multipart/form-data">
    @csrf

    <div class="card">
        <h2 class="card-judul"><i class="bi bi-building"></i> Profil Perusahaan</h2>
        <div class="form-group">
            <label>Nama Usaha *</label>
            <input type="text" name="nama_usaha" class="input" value="{{ old('nama_usaha', $p['nama_usaha'] ?? '') }}" required>
        </div>
        <div class="form-group">
            <label>Deskripsi Singkat *</label>
            <textarea name="deskripsi" class="input" rows="4" required>{{ old('deskripsi', $p['deskripsi'] ?? '') }}</textarea>
        </div>
        <div class="form-group">
            <label>Foto Usaha</label>
            @if(! empty($p['foto_usaha']))
                <img class="foto-pratinjau" src="{{ asset('storage/'.$p['foto_usaha']) }}" alt="Foto usaha">
            @endif
            <input type="file" name="foto" class="input" accept=".jpg,.jpeg,.png">
            <div class="bantu">Format: JPG, PNG. Maksimal 2MB.</div>
        </div>
    </div>

    <div class="card">
        <h2 class="card-judul"><i class="bi bi-bank"></i> Rekening Pembayaran</h2>
        <div class="form-group"><label>Bank *</label><input type="text" name="bank" class="input" value="{{ old('bank', $p['bank'] ?? '') }}" required></div>
        <div class="form-group"><label>Nomor Rekening *</label><input type="text" name="no_rekening" class="input" value="{{ old('no_rekening', $p['no_rekening'] ?? '') }}" required></div>
        <div class="form-group"><label>Atas Nama *</label><input type="text" name="atas_nama" class="input" value="{{ old('atas_nama', $p['atas_nama'] ?? '') }}" required></div>
    </div>

    <div class="card">
        <h2 class="card-judul"><i class="bi bi-telephone-fill"></i> Kontak</h2>
        <div class="form-group"><label>Nomor WhatsApp *</label><input type="text" name="no_wa" class="input" value="{{ old('no_wa', $p['no_wa'] ?? '') }}" required></div>
        <div class="form-group"><label>Email *</label><input type="email" name="email" class="input" value="{{ old('email', $p['email'] ?? '') }}" required></div>
    </div>

    <div style="text-align:right">
        <button type="submit" class="btn btn-hijau"><i class="bi bi-save"></i> Simpan Perubahan</button>
    </div>
</form>
@endsection