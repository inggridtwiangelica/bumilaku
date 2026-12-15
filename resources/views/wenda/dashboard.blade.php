@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('judul', 'Dashboard')

@section('konten')
@php
    $warnaStatus = [
        'menunggu_konfirmasi' => 'kuning',
        'diproses' => 'biru',
        'dikirim' => 'ungu',
        'selesai' => '',
    ];
    $maksKg = $terlaris->max('total_kg') ?: 0;
@endphp

<div class="grid-2">
    <div class="card stat">
        <div class="stat-ikon hijau"><i class="bi bi-cart-fill"></i></div>
        <div>
            <div class="stat-label">Total Pesanan</div>
            <div class="stat-angka">{{ $totalPesanan }}</div>
        </div>
    </div>
    <div class="card stat">
        <div class="stat-ikon hijau"><i class="bi bi-box-seam-fill"></i></div>
        <div>
            <div class="stat-label">Total Komoditas</div>
            <div class="stat-angka">{{ $totalKomoditas }}</div>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h2 class="card-judul"><i class="bi bi-clock-history"></i> Status Pesanan</h2>
        @foreach(\App\Models\Pesanan::STATUS as $kunci => $label)
            @php $persen = $totalPesanan > 0 ? round($jumlahStatus[$kunci] / $totalPesanan * 100) : 0; @endphp
            <div class="baris-status">
                <div class="atas"><span>{{ $label }}</span><strong>{{ $jumlahStatus[$kunci] }}</strong></div>
                <div class="progres"><div class="{{ $warnaStatus[$kunci] }}" style="width: {{ $persen }}%"></div></div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <h2 class="card-judul"><i class="bi bi-trophy-fill"></i> Komoditas Terlaris</h2>
        @forelse($terlaris as $i => $t)
            @php $persen = $maksKg > 0 ? round($t->total_kg / $maksKg * 100) : 0; @endphp
            <div class="terlaris">
                <span class="no">{{ $i + 1 }}.</span>
                @if($t->foto)
                    <img class="foto" src="{{ asset('storage/'.$t->foto) }}" alt="{{ $t->nama }}">
                @else
                    <div class="foto"><i class="bi bi-image"></i></div>
                @endif
                <div class="isi">
                    <div class="atas" style="display:flex;justify-content:space-between">
                        <span>{{ $t->nama }}</span>
                        <strong>{{ rtrim(rtrim(number_format($t->total_kg, 2, ',', '.'), '0'), ',') }} kg</strong>
                    </div>
                    <div class="progres"><div style="width: {{ $persen }}%"></div></div>
                </div>
            </div>
        @empty
            <p class="kosong" style="color:var(--abu)">Belum ada pesanan yang diproses.</p>
        @endforelse
    </div>
</div>
@endsection