@extends('layouts.dashboard')
@section('title', 'Rekap Penjualan')
@section('judul', 'Rekap Penjualan')

@section('konten')
@include('partials.errors')

<div class="toolbar">
    @foreach(['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $k => $label)
        <a class="tab {{ $periode === $k ? 'aktif' : '' }}"
           href="{{ route('rekap.index', ['periode' => $k, 'dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()]) }}">{{ $label }}</a>
    @endforeach

    <form method="GET" class="tanggal-dua" style="margin-left:auto">
        <input type="hidden" name="periode" value="{{ $periode }}">
        <input type="date" name="dari" class="input" style="width:auto" value="{{ $dari->toDateString() }}">
        <span>-</span>
        <input type="date" name="sampai" class="input" style="width:auto" value="{{ $sampai->toDateString() }}">
        <button class="btn btn-hijau" type="submit">Terapkan</button>
    </form>
</div>

<div class="grid-3">
    <div class="card stat">
        <div class="stat-ikon hijau"><i class="bi bi-cash-stack"></i></div>
        <div><div class="stat-label">Total Penjualan</div><div class="stat-angka" style="font-size:24px">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div></div>
    </div>
    <div class="card stat">
        <div class="stat-ikon hijau"><i class="bi bi-check-circle-fill"></i></div>
        <div><div class="stat-label">Pesanan Selesai</div><div class="stat-angka">{{ $jumlahSelesai }}</div></div>
    </div>
    <div class="card stat">
        <div class="stat-ikon hijau"><i class="bi bi-box-seam-fill"></i></div>
        <div><div class="stat-label">Total Volume</div><div class="stat-angka" style="font-size:24px">{{ rtrim(rtrim(number_format($totalVolume, 2, ',', '.'), '0'), ',') }} kg</div></div>
    </div>
</div>

<div class="grid-2" style="align-items:start">
    <div class="card">
        <h2 class="card-judul"><i class="bi bi-bar-chart-fill"></i> Penjualan per Periode</h2>
        <div class="batang-wadah">
            @forelse($grup as $g)
                <div class="batang" title="Rp {{ number_format($g['total'], 0, ',', '.') }}">
                    <span class="nilai">{{ number_format($g['total'] / 1000, 0, ',', '.') }} rb</span>
                    <div class="isi" style="height: {{ $maks > 0 ? round($g['total'] / $maks * 170) : 0 }}px"></div>
                    <small>{{ $g['label'] }}</small>
                </div>
            @empty
                <p style="color:var(--abu);margin:auto">Belum ada penjualan pada rentang ini.</p>
            @endforelse
        </div>
        <p class="bantu" style="margin-top:12px">Data dihitung dari pesanan berstatus Selesai. Angka batang dalam ribu rupiah (rb).</p>
    </div>

    <div class="card">
        <h2 class="card-judul"><i class="bi bi-box-seam-fill"></i> Penjualan per Komoditas</h2>
        <div class="tabel-wadah">
            <table class="tabel">
                <thead><tr><th>Komoditas</th><th>Varian</th><th>Volume (kg)</th><th>Total Penjualan</th></tr></thead>
                <tbody>
                    @forelse($perKomoditas as $r)
                        <tr>
                            <td>{{ $r['komoditas'] }}</td>
                            <td>{{ $r['varian'] }}</td>
                            <td>{{ rtrim(rtrim(number_format($r['volume'], 2, ',', '.'), '0'), ',') }} kg</td>
                            <td>Rp {{ number_format($r['total'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="kosong">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection