@extends('layouts.dashboard')
@section('title', 'Pesanan')
@section('judul', 'Pesanan')

@section('konten')
@php $warna = ['menunggu_konfirmasi' => 'kuning', 'diproses' => 'biru', 'dikirim' => 'ungu', 'selesai' => 'hijau']; @endphp
@include('partials.errors')

<div class="tabs">
    <a href="{{ route('pesanan.index', array_filter(['q' => $q])) }}" class="tab {{ ! $status ? 'aktif' : '' }}">Semua</a>
    @foreach(\App\Models\Pesanan::STATUS as $k => $label)
        <a href="{{ route('pesanan.index', array_filter(['status' => $k, 'q' => $q])) }}" class="tab {{ $status === $k ? 'aktif' : '' }}">{{ $label }}</a>
    @endforeach
</div>

<form method="GET" class="toolbar">
    @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
    <input type="text" name="q" class="input" placeholder="Cari kode atau nama pembeli" value="{{ $q }}">
    <button class="btn btn-hijau" type="submit"><i class="bi bi-search"></i> Cari</button>
</form>

<div class="card">
    <div class="tabel-wadah">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Kode Pesanan</th><th>Tanggal</th><th>Pembeli</th><th>Komoditas &amp; Varian</th>
                    <th>Jumlah</th><th>Total</th><th>Tipe Bayar</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanan as $p)
                    <tr>
                        <td>#{{ $p->kode }}</td>
                        <td>{{ $p->created_at->format('d/m/Y') }}</td>
                        <td>{{ $p->nama_pembeli }}</td>
                        <td>{{ $p->varian->komoditas->nama }} ({{ $p->varian->jenis_label }})</td>
                        <td>{{ rtrim(rtrim(number_format($p->jumlah_kg, 2, ',', '.'), '0'), ',') }} kg</td>
                        <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $p->tipe_bayar === 'dp' ? 'kuning' : 'biru' }}">{{ $p->tipe_bayar === 'dp' ? 'DP 50%' : 'Penuh' }}</span></td>
                        <td><span class="badge {{ $warna[$p->status] }}">{{ $p->status_label }}</span></td>
                        <td><a href="{{ route('pesanan.show', $p) }}" class="btn btn-hijau">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="kosong">Tidak ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pesanan->links() }}
</div>
@endsection