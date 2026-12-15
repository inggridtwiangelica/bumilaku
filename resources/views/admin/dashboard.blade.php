@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('judul', 'Dashboard')

@section('konten')
@php
    $kartu = [
        'menunggu_konfirmasi' => ['Menunggu Konfirmasi', 'bi-calendar-check', 'kuning'],
        'diproses' => ['Diproses', 'bi-gear-fill', 'biru'],
        'dikirim' => ['Dikirim', 'bi-truck', 'ungu'],
        'selesai' => ['Selesai', 'bi-check-lg', 'hijau'],
    ];
@endphp

<div class="grid-4">
    @foreach($kartu as $kunci => [$label, $ikon, $warna])
        <div class="card stat">
            <div class="stat-ikon {{ $warna }}"><i class="bi {{ $ikon }}"></i></div>
            <div>
                <div class="stat-label">{{ $label }}</div>
                <div class="stat-angka">{{ $jumlahStatus[$kunci] }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <h2 class="card-judul">Pesanan Menunggu Konfirmasi Pembayaran</h2>
    <table class="tabel">
        <thead>
            <tr>
                <th>Kode Pesanan</th><th>Nama Pembeli</th><th>Total</th>
                <th>Tipe Bayar</th><th>Metode</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menungguBayar as $p)
                <tr>
                    <td>#{{ $p->kode }}</td>
                    <td>{{ $p->nama_pembeli }}</td>
                    <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $p->tipe_bayar === 'dp' ? 'kuning' : 'biru' }}">{{ $p->tipe_bayar === 'dp' ? 'DP 50%' : 'Penuh' }}</span></td>
                    <td>{{ ucfirst($p->metode) }}</td>
                    <td><a href="{{ url('/pesanan/'.$p->id) }}" class="btn btn-hijau">Periksa</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="kosong">Belum ada pesanan yang menunggu konfirmasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection