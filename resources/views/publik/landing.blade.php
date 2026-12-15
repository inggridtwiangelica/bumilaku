@extends('layouts.publik')
@section('title', $situs['nama'].' | Pemesanan Komoditas Hasil Bumi')

@section('konten')
<section class="hero" id="tentang">
    <div class="wadah hero-isi">
        <div>
            <h1>Tentang Bumi<span>Laku</span></h1>
            <p>BumiLaku adalah platform pemesanan komoditas hasil bumi, bekerja sama dengan Wenda sebagai pemasok daun salam skala grosir hingga tonase.</p>
            @if($situs['deskripsi'])<p>{{ $situs['deskripsi'] }}</p>@endif
            <div class="keunggulan">
                <div><i class="bi bi-shield-check"></i> Stok Harian Transparan</div>
                <div><i class="bi bi-lightning-charge-fill"></i> Pemesanan Tanpa Menunggu Balasan Chat</div>
                <div><i class="bi bi-box-seam"></i> Status Pesanan Bisa Dilacak</div>
            </div>
        </div>
        <div class="hero-foto">
            @if($situs['foto'])
                <img src="{{ asset('storage/'.$situs['foto']) }}" alt="Foto usaha">
            @else
                <div class="foto-kosong"><i class="bi bi-flower1"></i></div>
            @endif
        </div>
    </div>
</section>

<section class="seksi" id="penawaran">
    <div class="wadah">
        <h2 class="seksi-judul">Penawaran</h2>
        <p class="seksi-sub">Komoditas hasil bumi berkualitas, langsung dari sumbernya.</p>

        <div class="grid-kom">
            @forelse($komoditas as $k)
                @php
                    $dataVarian = $k->varian->map(fn ($v) => [
                        'id' => $v->id,
                        'label' => $v->jenis_label,
                        'harga' => (int) $v->harga_per_kg,
                        'stok' => (float) $v->stok_kg,
                    ])->values();
                @endphp
                <div class="kartu-kom" data-varian="{{ json_encode($dataVarian) }}">
                    <div class="kom-foto">
                        @if($k->foto)
                            <img src="{{ asset('storage/'.$k->foto) }}" alt="{{ $k->nama }}">
                        @else
                            <div class="kosong"><i class="bi bi-flower2"></i></div>
                        @endif
                        <span class="badge-stok js-badge"></span>
                    </div>
                    <div class="kom-isi">
                        <h3>{{ $k->nama }}</h3>
                        <div class="chips">
                            @foreach($k->varian as $v)
                                <button type="button" class="chip">{{ $v->jenis_label }}</button>
                            @endforeach
                        </div>
                        <div class="kom-info">
                            <span><i class="bi bi-tag-fill"></i> <strong class="js-harga"></strong></span>
                            <span><i class="bi bi-box-seam"></i> Stok: <strong class="js-stok"></strong></span>
                        </div>
                        <a href="#" class="btn btn-hijau js-tombol">Pesan Sekarang</a>
                    </div>
                </div>
            @empty
                <p style="grid-column:1/-1;text-align:center;color:var(--abu)">Belum ada komoditas yang ditawarkan.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="wadah">
    <div class="cta">
        <h2>Pesan Sekarang, Dapatkan Komoditas Hasil Bumi Berkualitas!</h2>
        <a href="{{ route('pesan.form') }}" class="btn btn-terang">Pesan Sekarang <i class="bi bi-arrow-right"></i></a>
    </div>
</section>

<section class="seksi" id="pertanyaan">
    <div class="wadah">
        <h2 class="seksi-judul">Pertanyaan</h2>
        <p class="seksi-sub">Temukan jawaban dari pertanyaan yang sering diajukan.</p>
        <div class="faq-grid">
            <div>
                <details class="faq" open>
                    <summary>Bagaimana cara memesan di BumiLaku?</summary>
                    <p>Klik tombol "Pesan Sekarang", isi nama dan nomor WA, pilih komoditas, varian, dan jumlah, lalu pilih metode pembayaran dan unggah bukti pembayaran. Pesanan diproses setelah pembayaran dikonfirmasi admin.</p>
                </details>
                <details class="faq">
                    <summary>Apakah bisa memesan dalam jumlah besar?</summary>
                    <p>Bisa. Untuk pesanan lebih dari 1.000 kg (1 ton), Anda dapat memilih pembayaran DP 50% atau bayar penuh.</p>
                </details>
                <details class="faq">
                    <summary>Berapa lama proses pengiriman?</summary>
                    <p>[ISI JAWABAN]</p>
                </details>
                <details class="faq">
                    <summary>Bagaimana cara melacak pesanan?</summary>
                    <p>Buka menu "Lacak Pesanan", lalu masukkan kode pesanan dan nomor WA yang Anda gunakan saat memesan.</p>
                </details>
            </div>
            <div class="wa-kartu">
                <i class="bi bi-whatsapp"></i>
                <p>Ada pertanyaan lain?<br>Tanya via WhatsApp</p>
                <a href="{{ $situs['wa_link'] }}" target="_blank" rel="noopener" class="btn btn-hijau btn-blok"><i class="bi bi-whatsapp"></i> {{ $situs['no_wa'] }}</a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const BATAS_MENIPIS = 100; // kg, ubah sesuai kebutuhan
    const URL_PESAN = @json(route('pesan.form'));

    document.querySelectorAll('.kartu-kom').forEach(function (kartu) {
        const varian = JSON.parse(kartu.dataset.varian);
        const chips = kartu.querySelectorAll('.chip');
        const harga = kartu.querySelector('.js-harga');
        const stok = kartu.querySelector('.js-stok');
        const badge = kartu.querySelector('.js-badge');
        const tombol = kartu.querySelector('.js-tombol');

        function pilih(i) {
            const v = varian[i];
            chips.forEach(function (c, j) { c.classList.toggle('aktif', i === j); });
            harga.textContent = v.harga > 0 ? 'Rp ' + v.harga.toLocaleString('id-ID') + ' / kg' : 'Hubungi kami';
            stok.textContent = v.stok.toLocaleString('id-ID') + ' kg';

            let kelas = 'tersedia', teks = 'Tersedia';
            if (v.stok <= 0) { kelas = 'habis'; teks = 'Habis'; }
            else if (v.stok < BATAS_MENIPIS) { kelas = 'menipis'; teks = 'Stok Menipis'; }
            badge.className = 'badge-stok js-badge ' + kelas;
            badge.textContent = teks;

            const bisa = v.stok > 0 && v.harga > 0;
            tombol.classList.toggle('btn-nonaktif', !bisa);
            tombol.textContent = v.stok <= 0 ? 'Stok Habis' : (v.harga <= 0 ? 'Segera Hadir' : 'Pesan Sekarang');
            tombol.href = bisa ? URL_PESAN + '?varian=' + v.id : '#';
        }

        chips.forEach(function (c, i) { c.addEventListener('click', function () { pilih(i); }); });
        pilih(0);
    });
</script>
@endpush