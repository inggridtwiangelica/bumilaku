@extends('layouts.dashboard')
@section('title', 'Riwayat Transaksi')
@section('judul', 'Riwayat Transaksi')

@section('konten')
@php
    $labelJenis = ['penuh' => 'Penuh', 'dp' => 'DP 50%', 'pelunasan' => 'Pelunasan'];
    $warnaBayar = ['menunggu' => 'kuning', 'dikonfirmasi' => 'hijau', 'ditolak' => 'merah'];
    $labelBayar = ['menunggu' => 'Menunggu Konfirmasi', 'dikonfirmasi' => 'Dikonfirmasi', 'ditolak' => 'Ditolak'];
@endphp
@include('partials.errors')

<form method="GET" class="filter-bar">
    <input type="text" name="q" class="input" placeholder="Cari kode atau nama pembeli" value="{{ $q }}">
    <select name="status" class="input">
        <option value="">Status Pembayaran</option>
        @foreach($labelBayar as $k => $l)
            <option value="{{ $k }}" {{ $status === $k ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
    </select>
    <select name="metode" class="input">
        <option value="">Metode</option>
        <option value="tunai" {{ $metode === 'tunai' ? 'selected' : '' }}>Tunai</option>
        <option value="transfer" {{ $metode === 'transfer' ? 'selected' : '' }}>Transfer</option>
    </select>
    <div class="tanggal-dua">
        <input type="date" name="dari" class="input" value="{{ $dari }}">
        <span>-</span>
        <input type="date" name="sampai" class="input" value="{{ $sampai }}">
    </div>
    <button class="btn btn-hijau" type="submit"><i class="bi bi-funnel"></i> Terapkan</button>
</form>

<div class="card">
    <div class="tabel-wadah">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Kode Pesanan</th><th>Tanggal</th><th>Pembeli</th><th>Tipe Bayar</th><th>Metode</th>
                    <th>Nominal Dibayar</th><th>Status Pembayaran</th><th>Diproses Oleh</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayaran as $b)
                    <tr>
                        <td>#{{ $b->pesanan->kode }}</td>
                        <td>{{ $b->created_at->format('d/m/Y') }}</td>
                        <td>{{ $b->pesanan->nama_pembeli }}</td>
                        <td>{{ $labelJenis[$b->jenis] }}</td>
                        <td>{{ ucfirst($b->pesanan->metode) }}</td>
                        <td>Rp {{ number_format($b->nominal, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $warnaBayar[$b->status] }}">{{ $labelBayar[$b->status] }}</span></td>
                        <td>{{ $b->pengonfirmasi?->name ?? '-' }}</td>
                        <td><a href="{{ route('pesanan.show', $b->pesanan_id) }}" class="btn btn-hijau">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="kosong">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pembayaran->links() }}
</div>
@endsection