@extends('layouts.publik')
@section('title', 'Pesanan Diterima | BumiLaku')

@section('konten')
@php
    $dp = $pesanan->pembayaran->firstWhere('jenis', 'dp');
    $awal = $pesanan->pembayaran->sortBy('id')->first();
@endphp
<section class="judul-halaman"><div class="wadah"><h1>Pesanan Diterima</h1></div></section>

<div class="wadah">
    <div class="kartu-tengah pusat">
        <div class="ikon-centang"><i class="bi bi-check-lg"></i></div>
        <h2>Pesanan Diterima</h2>
        <p>Menunggu konfirmasi pembayaran dari admin</p>

        <div class="kode-pesanan">
            <span id="kode">#{{ $pesanan->kode }}</span>
            <button type="button" class="btn btn-hijau btn-kecil" id="salinKode"><i class="bi bi-clipboard"></i> Salin</button>
        </div>
        <div class="info-kotak" style="justify-content:center"><i class="bi bi-exclamation-circle"></i> Simpan kode pesanan dan gunakan nomor WA yang sama untuk melacak pesanan.</div>

        <div style="margin-top:16px"><span class="badge kuning"><i class="bi bi-clock"></i> Menunggu Konfirmasi</span></div>

        <div class="rincian">
            <div>
                <div class="baris"><span>Nama</span><strong>{{ $pesanan->nama_pembeli }}</strong></div>
                <div class="baris"><span>Nomor WA</span><strong>{{ $pesanan->no_wa }}</strong></div>
                <div class="baris"><span>Komoditas</span><strong>{{ $pesanan->varian->komoditas->nama }}</strong></div>
                <div class="baris"><span>Varian</span><strong>{{ $pesanan->varian->jenis_label }}</strong></div>
                <div class="baris"><span>Jumlah</span><strong>{{ rtrim(rtrim(number_format($pesanan->jumlah_kg, 2, ',', '.'), '0'), ',') }} kg</strong></div>
            </div>
            <div>
                <div class="baris"><span>Ongkos Kirim</span><strong>Rp {{ number_format($pesanan->ongkir ?? 0, 0, ',', '.') }}</strong></div>
                <div class="baris"><span>Total Harga</span><strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong></div>
                <div class="baris"><span>Pembayaran</span><strong>{{ $pesanan->tipe_bayar === 'dp' ? 'DP 50%' : 'Penuh' }}</strong></div>
                @if($pesanan->tipe_bayar === 'dp' && $dp)
                    <div class="baris"><span>DP dibayar</span><strong>Rp {{ number_format($dp->nominal, 0, ',', '.') }}</strong></div>
                    <div class="baris"><span>Sisa pelunasan</span><strong>Rp {{ number_format($pesanan->total - $dp->nominal, 0, ',', '.') }}</strong></div>
                @endif
                <div class="baris"><span>Metode Pembayaran</span><strong>{{ ucfirst($pesanan->metode) }}</strong></div>
                <div class="baris"><span>Bukti Pembayaran</span>
                    @if($awal)<img class="thumb-bukti" src="{{ asset('storage/'.$awal->bukti) }}" alt="Bukti pembayaran">@endif
                </div>
                @if($pesanan->tipe_bayar === 'dp')
                    <p class="kecil" style="margin-top:8px">Sisa pelunasan dibayar sebelum pesanan dikirim.</p>
                @endif
            </div>
        </div>

        <div class="tombol-baris">
            <a href="{{ route('lacak') }}" class="btn btn-hijau"><i class="bi bi-geo-alt"></i> Lacak Pesanan</a>
            <a href="{{ $situs['wa_link'] }}" target="_blank" rel="noopener" class="btn btn-garis"><i class="bi bi-whatsapp"></i> Hubungi via WhatsApp</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('salinKode').addEventListener('click', function () {
        const tombol = this;
        navigator.clipboard.writeText(@json($pesanan->kode)).then(function () {
            tombol.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
        });
    });
</script>
@endpush