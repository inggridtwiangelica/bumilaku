@extends('layouts.dashboard')
@section('title', 'Detail Pesanan')
@section('judul', 'Detail Pesanan')

@section('konten')
@php
    $urut = array_keys(\App\Models\Pesanan::STATUS);
    $idx = array_search($pesanan->status, $urut);
    $ikon = ['menunggu_konfirmasi' => 'bi-hourglass-split', 'diproses' => 'bi-gear-fill', 'dikirim' => 'bi-truck', 'selesai' => 'bi-check-lg'];
    $labelJenis = ['penuh' => 'Pembayaran Penuh', 'dp' => 'DP 50%', 'pelunasan' => 'Pelunasan 50%'];
    $warnaBayar = ['menunggu' => 'kuning', 'dikonfirmasi' => 'hijau', 'ditolak' => 'merah'];
    $labelBayar = ['menunggu' => 'Menunggu Konfirmasi', 'dikonfirmasi' => 'Dikonfirmasi', 'ditolak' => 'Ditolak'];
@endphp
@include('partials.errors')

<div class="toolbar">
    <a href="{{ route('pesanan.index') }}" class="btn btn-hijau"><i class="bi bi-arrow-left"></i> Kembali</a>
    <span>Pesanan &gt; <strong>#{{ $pesanan->kode }}</strong></span>
</div>

<div class="grid-2" style="align-items:start">
    <div>
        <div class="card">
            <h2 class="card-judul"><i class="bi bi-person-circle"></i> Data Pembeli</h2>
            <div class="detail-baris"><span>Nama</span><strong>{{ $pesanan->nama_pembeli }}</strong></div>
            <div class="detail-baris">
                <span>Nomor WA</span>
                <span><strong>{{ $pesanan->no_wa }}</strong>
                    <a href="https://wa.me/{{ $pesanan->no_wa }}" target="_blank" rel="noopener" class="btn btn-hijau" style="margin-left:8px"><i class="bi bi-whatsapp"></i> Hubungi via WA</a>
                </span>
            </div>
        </div>

        <div class="card" style="margin-top:20px">
            <h2 class="card-judul"><i class="bi bi-box-seam"></i> Rincian Pesanan</h2>
            <div class="detail-baris"><span>Komoditas</span><strong>{{ $pesanan->varian->komoditas->nama }}</strong></div>
            <div class="detail-baris"><span>Varian</span><strong>{{ $pesanan->varian->jenis_label }}</strong></div>
            <div class="detail-baris"><span>Jumlah</span><strong>{{ rtrim(rtrim(number_format($pesanan->jumlah_kg, 2, ',', '.'), '0'), ',') }} kg</strong></div>
            <div class="detail-baris"><span>Harga per kg</span><strong>Rp {{ number_format($pesanan->harga_per_kg, 0, ',', '.') }}</strong></div>
            <div class="detail-baris"><span>Ongkos Kirim</span><strong>Rp {{ number_format($pesanan->ongkir ?? 0, 0, ',', '.') }}</strong></div>
            <div class="detail-baris"><span>Total</span><strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong></div>
            <div class="detail-baris"><span>Tanggal Pesan</span><strong>{{ $pesanan->created_at->format('d/m/Y H:i') }}</strong></div>
        </div>
    </div>

    <div>
        @foreach($pesanan->pembayaran->sortBy('id') as $b)
            <div class="card" style="{{ $loop->first ? '' : 'margin-top:20px' }}">
                <h2 class="card-judul"><i class="bi bi-credit-card"></i> {{ $labelJenis[$b->jenis] }}</h2>
                <div class="detail-baris"><span>Tipe Pesanan</span><span class="badge {{ $pesanan->tipe_bayar === 'dp' ? 'kuning' : 'biru' }}">{{ $pesanan->tipe_bayar === 'dp' ? 'DP 50%' : 'Penuh' }}</span></div>
                <div class="detail-baris"><span>Metode</span><strong>{{ ucfirst($pesanan->metode) }}</strong></div>
                <div class="detail-baris"><span>Nominal yang dibayar</span><strong>Rp {{ number_format($b->nominal, 0, ',', '.') }}</strong></div>
                <div class="detail-baris"><span>Status</span><span class="badge {{ $warnaBayar[$b->status] }}">{{ $labelBayar[$b->status] }}</span></div>

                <a href="{{ asset('storage/'.$b->bukti) }}" target="_blank"><img class="bukti-img" src="{{ asset('storage/'.$b->bukti) }}" alt="Bukti pembayaran"></a>

                @if($b->status === 'menunggu')
                    <div class="aksi-bayar">
                        <form method="POST" action="{{ route('pembayaran.konfirmasi', $b) }}">
                            @csrf
                            <button type="submit" class="btn btn-hijau"><i class="bi bi-check-lg"></i> Konfirmasi {{ $b->jenis === 'pelunasan' ? 'Pelunasan' : 'Pembayaran' }}</button>
                        </form>
                        <button type="button" class="btn btn-garis-merah js-tolak" data-action="{{ route('pembayaran.tolak', $b) }}"><i class="bi bi-x-lg"></i> Tolak</button>
                    </div>
                @elseif($b->status === 'dikonfirmasi')
                    <div class="info-konfirmasi"><i class="bi bi-check-circle"></i> Dikonfirmasi pada {{ $b->dikonfirmasi_at?->format('d/m/Y H:i') }} oleh {{ $b->pengonfirmasi?->name ?? '-' }}</div>
                @else
                    <div class="catatan-tolak"><strong>Ditolak</strong> oleh {{ $b->pengonfirmasi?->name ?? '-' }}: {{ $b->catatan_penolakan }}</div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<div class="card" style="margin-top:20px">
    <h2 class="card-judul"><i class="bi bi-clock-history"></i> Status Pesanan</h2>
    <div class="status-panel">
        <div class="timeline">
            @foreach(\App\Models\Pesanan::STATUS as $k => $label)
                @php $i = array_search($k, $urut); @endphp
                <div class="tl-item {{ $i < $idx ? 'selesai' : ($i === $idx ? 'aktif' : '') }}">
                    <div class="titik"><i class="bi {{ $i < $idx ? 'bi-check-lg' : $ikon[$k] }}"></i></div>
                    {{ $label }}
                </div>
            @endforeach
        </div>

        <div class="status-aksi">
            @if($pesanan->status === 'menunggu_konfirmasi')
                <span class="btn btn-nonaktif">Proses Pesanan</span>
                <small>Aktif setelah pembayaran dikonfirmasi</small>
            @elseif($pesanan->status === 'diproses')
                @if($lunas)
                    <form method="POST" action="{{ route('pesanan.status', $pesanan) }}">
                        @csrf
                        <button type="submit" class="btn btn-hijau">Ubah Status ke Dikirim</button>
                    </form>
                @else
                    <span class="btn btn-nonaktif">Ubah Status ke Dikirim</span>
                    <small>Aktif setelah pelunasan dikonfirmasi</small>
                @endif
            @elseif($pesanan->status === 'dikirim')
                <form method="POST" action="{{ route('pesanan.status', $pesanan) }}">
                    @csrf
                    <button type="submit" class="btn btn-hijau">Ubah Status ke Selesai</button>
                </form>
            @else
                <span class="badge hijau">Pesanan selesai</span>
            @endif
        </div>
    </div>
</div>

<div class="modal-latar" id="modalTolak">
    <form class="modal" method="POST" id="formTolak">
        @csrf
        <div class="modal-kepala"><h3>Tolak Pembayaran</h3><button type="button" class="modal-tutup" data-tutup>&times;</button></div>
        <div class="modal-isi">
            <div class="form-group">
                <label>Catatan Penolakan <span style="color:var(--merah)">*</span></label>
                <textarea name="catatan_penolakan" class="input" rows="4" placeholder="Masukkan catatan penolakan..." required></textarea>
                <div class="bantu">Catatan ini akan dilihat pembeli saat melacak pesanan.</div>
            </div>
        </div>
        <div class="modal-kaki">
            <button type="button" class="btn btn-garis" data-tutup>Batal</button>
            <button type="submit" class="btn btn-merah">Tolak Pembayaran</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('modalTolak');
    document.querySelectorAll('.js-tolak').forEach(b => b.addEventListener('click', () => {
        document.getElementById('formTolak').action = b.dataset.action;
        modal.classList.add('buka');
    }));
    document.querySelectorAll('[data-tutup]').forEach(b => b.addEventListener('click', () => modal.classList.remove('buka')));
</script>
@endpush