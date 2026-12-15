@extends('layouts.dashboard')
@section('title', 'Stok Harian')
@section('judul', 'Stok Harian')

@section('konten')
@php $warnaJenis = ['basah' => 'hijau', 'kering_matahari' => 'kuning', 'oven' => 'ungu']; @endphp
@include('partials.errors')

<div class="toolbar">
    <span class="badge hijau" style="font-size:15px;padding:8px 16px"><i class="bi bi-calendar3"></i> {{ now()->translatedFormat('d F Y') }}</span>
</div>

<form method="POST" action="{{ route('stok.simpan') }}" class="card">
    @csrf @method('PUT')
    <div class="tabel-wadah">
        <table class="tabel">
            <thead>
                <tr><th>Komoditas</th><th>Varian</th><th>Stok Saat Ini</th><th>Ubah Stok</th><th>Terakhir Diperbarui</th></tr>
            </thead>
            <tbody>
                @forelse($varian as $v)
                    <tr>
                        <td>{{ $v->komoditas->nama }}</td>
                        <td><span class="badge {{ $warnaJenis[$v->jenis] }}">{{ $v->jenis_label }}</span></td>
                        <td>{{ rtrim(rtrim(number_format($v->stok_kg, 2, ',', '.'), '0'), ',') }} kg</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px">
                                <input type="number" name="stok[{{ $v->id }}]" class="input" style="width:140px" step="any" min="0" placeholder="Stok baru">
                                <span>kg</span>
                            </div>
                        </td>
                        <td>{{ $v->stok_diperbarui_at ? $v->stok_diperbarui_at->format('d/m/Y H:i') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="kosong">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="bantu" style="margin:12px 0">Isi hanya baris yang ingin diubah. Angka yang diisi menggantikan stok saat ini.</p>
    <div style="text-align:right"><button type="submit" class="btn btn-hijau"><i class="bi bi-save"></i> Simpan Stok</button></div>
</form>
@endsection