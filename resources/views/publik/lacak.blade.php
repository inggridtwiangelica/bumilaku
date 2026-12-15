@extends('layouts.publik')
@section('title', 'Lacak Pesanan | BumiLaku')

@section('konten')
@php
    $dicari = $dicari ?? false;
    $pesanan = $pesanan ?? null;
    $kode = $kode ?? old('kode');
    $no_wa = $no_wa ?? old('no_wa');
    $pesan = $pesan ?? null;

    $urut = array_keys(\App\Models\Pesanan::STATUS);
    $ikon = ['menunggu_konfirmasi' => 'bi-hourglass-split', 'diproses' => 'bi-gear-fill', 'dikirim' => 'bi-truck', 'selesai' => 'bi-check-lg'];
    $labelBayar = ['menunggu' => 'Menunggu Konfirmasi', 'dikonfirmasi' => 'Dikonfirmasi', 'ditolak' => 'Ditolak'];
    $warnaBayar = ['menunggu' => 'kuning', 'dikonfirmasi' => 'hijau', 'ditolak' => 'merah'];
    $labelJenis = ['penuh' => 'Pembayaran Penuh', 'dp' => 'DP 50%', 'pelunasan' => 'Pelunasan 50%'];
@endphp

<section class="judul-halaman"><div class="wadah"><h1>Lacak Pesanan</h1><p>Masukkan kode pesanan dan nomor WA yang Anda gunakan saat memesan.</p></div></section>

<div class="wadah">
    <div class="kartu-tengah">
        @if($errors->any())
            <div class="alert alert-gagal"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        @if($pesan)<div class="alert alert-sukses">{{ $pesan }}</div>@endif

        <form method="POST" action="{{ route('lacak.cari') }}" class="baris-2" style="align-items:start">
            @csrf
            <div class="grup"><input type="text" name="kode" class="input" placeholder="Kode Pesanan (contoh: BL20261208-001)" value="{{ $kode }}" required></div>
            <div class="grup"><input type="tel" name="no_wa" class="input" placeholder="Nomor WA" value="{{ $no_wa }}" required></div>
            <button type="submit" class="btn btn-hijau" style="grid-column:1/-1"><i class="bi bi-search"></i> Lacak</button>
        </form>

        @if($dicari && ! $pesanan)
            <div class="alert alert-gagal" style="margin-top:16px">Pesanan tidak ditemukan. Periksa kembali kode pesanan dan nomor WA.</div>
        @endif

        @if($pesanan)
            @php
                $idx = array_search($pesanan->status, $urut);
                $dp = $pesanan->pembayaran->firstWhere('jenis', 'dp');
                $adaPelunasan = $pesanan->pembayaran->contains('jenis', 'pelunasan');
                $bisaPelunasan = $pesanan->tipe_bayar === 'dp' && $dp && $dp->status === 'dikonfirmasi' && ! $adaPelunasan;
            @endphp

            <div class="tl">
                @foreach(\App\Models\Pesanan::STATUS as $k => $label)
                    @php $i = array_search($k, $urut); @endphp
                    <div class="tl-item {{ $i < $idx ? 'selesai' : ($i === $idx ? 'aktif' : '') }}">
                        <div class="titik"><i class="bi {{ $i < $idx ? 'bi-check-lg' : $ikon[$k] }}"></i></div>
                        {{ $label }}
                    </div>
                @endforeach
            </div>

            @foreach($pesanan->pembayaran->where('status', 'ditolak') as $b)
                <div class="kotak merah">
                    <h3><i class="bi bi-x-circle"></i> {{ $labelJenis[$b->jenis] }} ditolak</h3>
                    <p>{{ $b->catatan_penolakan }}</p>
                    <form method="POST" action="{{ route('lacak.ulang') }}" enctype="multipart/form-data" class="form-unggah">
                        @csrf
                        <input type="hidden" name="kode" value="{{ $pesanan->kode }}">
                        <input type="hidden" name="no_wa" value="{{ $pesanan->no_wa }}">
                        <input type="hidden" name="pembayaran_id" value="{{ $b->id }}">
                        <input type="file" name="bukti" accept=".jpg,.jpeg,.png" required>
                        <button type="submit" class="btn btn-hijau btn-kecil"><i class="bi bi-upload"></i> Unggah Ulang Bukti</button>
                    </form>
                </div>
            @endforeach

            @if($bisaPelunasan)
                <div class="kotak">
                    <h3><i class="bi bi-shield-check"></i> Pelunasan 50%</h3>
                    <p>Sisa pembayaran: <strong>Rp {{ number_format($pesanan->total - $dp->nominal, 0, ',', '.') }}</strong>. Lunasi sebelum pesanan dikirim.</p>
                    @if($pesanan->metode === 'transfer')
                        <p class="kecil">Transfer ke {{ $situs['bank'] }} {{ $situs['no_rekening'] }} a.n. {{ $situs['atas_nama'] }}</p>
                    @endif
                    <form method="POST" action="{{ route('lacak.pelunasan') }}" enctype="multipart/form-data" class="form-unggah">
                        @csrf
                        <input type="hidden" name="kode" value="{{ $pesanan->kode }}">
                        <input type="hidden" name="no_wa" value="{{ $pesanan->no_wa }}">
                        <input type="file" name="bukti" accept=".jpg,.jpeg,.png" required>
                        <button type="submit" class="btn btn-hijau btn-kecil"><i class="bi bi-upload"></i> Unggah Bukti Pelunasan</button>
                    </form>
                </div>
            @endif

            <div class="rincian">
                <div>
                    <h3 style="color:var(--hijau-tua);margin-bottom:6px">Rincian Pesanan</h3>
                    <div>
    <strong>Catatan Pembeli</strong>
    <p>{!! nl2br(e($pesanan->catatan ?: '-')) !!}</p>
</div>
                    <div class="baris"><span>Kode Pesanan</span><strong>#{{ $pesanan->kode }}</strong></div>
                    <div class="baris"><span>Nama</span><strong>{{ $pesanan->nama_pembeli }}</strong></div>
                    <div class="baris"><span>Komoditas</span><strong>{{ $pesanan->varian->komoditas->nama }}</strong></div>
                    <div class="baris"><span>Varian</span><strong>{{ $pesanan->varian->jenis_label }}</strong></div>
                    <div class="baris"><span>Jumlah</span><strong>{{ rtrim(rtrim(number_format($pesanan->jumlah_kg, 2, ',', '.'), '0'), ',') }} kg</strong></div>
                    <div class="baris"><span>Ongkos Kirim</span><strong>Rp {{ number_format($pesanan->ongkir ?? 0, 0, ',', '.') }}</strong></div>
                    <div class="baris"><span>Total</span><strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong></div>
                </div>
                <div>
                    <h3 style="color:var(--hijau-tua);margin-bottom:6px">Rincian Pembayaran</h3>
                    <div class="baris"><span>Tipe</span><strong>{{ $pesanan->tipe_bayar === 'dp' ? 'DP 50%' : 'Penuh' }}</strong></div>
                    <div class="baris"><span>Metode</span><strong>{{ ucfirst($pesanan->metode) }}</strong></div>
                    @foreach($pesanan->pembayaran->sortBy('id') as $b)
                        <div class="baris" style="align-items:center">
                            <span>{{ $labelJenis[$b->jenis] }}<br><small>Rp {{ number_format($b->nominal, 0, ',', '.') }}</small></span>
                            <span style="text-align:right">
                                <span class="badge {{ $warnaBayar[$b->status] }}">{{ $labelBayar[$b->status] }}</span><br>
                                <a href="{{ asset('storage/'.$b->bukti) }}" target="_blank"><img class="thumb-bukti" style="width:56px;height:56px;margin-top:6px;display:inline-block" src="{{ asset('storage/'.$b->bukti) }}" alt="Bukti"></a>
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection