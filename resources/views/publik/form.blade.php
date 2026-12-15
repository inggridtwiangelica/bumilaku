@extends('layouts.publik')
@section('title', 'Form Pemesanan | BumiLaku')

@section('konten')
<section class="judul-halaman">
    <div class="wadah">
        <h1>Form Pemesanan</h1>
        <p>Isi data dan detail pesanan Anda dengan mudah.</p>
    </div>
</section>

<div class="wadah form-grid">
    <form id="formPesan" method="POST" action="{{ route('pesan.simpan') }}" enctype="multipart/form-data" class="kartu-form" novalidate>
        @csrf

        @if($errors->any())
            <div class="alert alert-gagal">
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <h2><i class="bi bi-person-circle"></i> Data Pembeli</h2>
        <p class="kecil">Masukkan nama dan nomor WhatsApp Anda.</p>
        <div class="baris-2">
            <div class="grup"><input type="text" name="nama_pembeli" id="nama" class="input" placeholder="Nama Lengkap *" value="{{ old('nama_pembeli') }}" maxlength="100"></div>
            <div class="grup"><input type="tel" name="no_wa" id="wa" class="input" placeholder="Nomor WA * (contoh: 08xxxxxxxxxx)" value="{{ old('no_wa') }}" inputmode="tel"></div>
        </div>

        <h2><i class="bi bi-box-seam"></i> Pesanan</h2>
        <div class="baris-2">
            <div class="grup">
                <label class="lbl" for="komoditas">Komoditas</label>
                <select id="komoditas" class="input"></select>
            </div>
            <div class="grup">
                <label class="lbl" for="jumlah">Jumlah (kg)</label>
                <input type="number" id="jumlah" name="jumlah_kg" class="input" step="any" min="1" placeholder="0" value="{{ old('jumlah_kg') }}">
            </div>
        </div>
        <div class="grup">
            <label class="lbl">Varian</label>
            <div id="boxVarian" class="chips"></div>
        </div>
        <p class="info-stok" id="infoStok"></p>
        <div class="info-kotak"><i class="bi bi-info-circle"></i> Jika jumlah lebih dari 1.000 kg, Anda dapat memilih opsi pembayaran DP atau Bayar Penuh.</div>

        <div id="blokTipe" hidden>
            <h2><i class="bi bi-credit-card-2-front"></i> Tipe Pembayaran</h2>
            <div class="opsi-grup">
                <label class="opsi">
                    <input type="radio" name="tipe_bayar" value="dp" {{ old('tipe_bayar') === 'dp' ? 'checked' : '' }}>
                    <div><strong>DP 50%</strong><span id="infoDp">-</span></div>
                </label>
                <label class="opsi">
                    <input type="radio" name="tipe_bayar" value="penuh" {{ old('tipe_bayar', 'penuh') === 'penuh' ? 'checked' : '' }}>
                    <div><strong>Bayar Penuh</strong><span>Lakukan pembayaran penuh untuk pesanan Anda.</span></div>
                </label>
            </div>
        </div>

        <h2><i class="bi bi-wallet2"></i> Metode Pembayaran</h2>
        <div class="opsi-grup">
            <label class="opsi">
                <input type="radio" name="metode" value="tunai" {{ old('metode') === 'tunai' ? 'checked' : '' }}>
                <div><strong>Tunai</strong></div>
            </label>
            <label class="opsi">
                <input type="radio" name="metode" value="transfer" {{ old('metode') === 'transfer' ? 'checked' : '' }}>
                <div><strong>Transfer</strong></div>
            </label>
        </div>
        <div class="kartu-rekening" id="kartuRekening" hidden>
            <div>
                <div><i class="bi bi-bank"></i> {{ $situs['bank'] }}</div>
                <div class="no">{{ $situs['no_rekening'] }}</div>
                <div>a.n. {{ $situs['atas_nama'] }}</div>
                <div>Nominal yang harus dibayar: <strong id="rekNominal">Rp 0</strong></div>
            </div>
            <button type="button" class="btn btn-garis btn-kecil" id="salinRek"><i class="bi bi-clipboard"></i> Salin</button>
        </div>

        <h2><i class="bi bi-cloud-arrow-up"></i> <span id="labelBukti">Unggah Bukti Pembayaran</span></h2>
        <label class="dropzone" id="dropzone" for="bukti">
            <i class="bi bi-cloud-upload"></i>
            Drag &amp; drop gambar di sini<br>atau klik untuk memilih file<br><small>(JPG, PNG, maksimal 5MB)</small>
        </label>
        <input type="file" name="bukti" id="bukti" class="sr" accept=".jpg,.jpeg,.png">
        <div class="preview" id="preview" hidden>
            <img id="previewImg" alt="Pratinjau bukti">
            <button type="button" class="btn btn-garis btn-kecil" id="hapusFile"><i class="bi bi-trash"></i> Hapus</button>
        </div>

        <div class="mb-3">
    <label for="catatan">Catatan Pesanan (opsional)</label>
    <textarea id="catatan" name="catatan" rows="3" maxlength="500"
        placeholder="Contoh: kemasan karung 50 kg, kirim sebelum Jumat">{{ old('catatan') }}</textarea>
    @error('catatan')
        <small style="color: #b91c1c">{{ $message }}</small>
    @enderror
</div>
        <div style="margin-top:22px">
            <button type="submit" class="btn btn-hijau btn-blok" id="btnKirim" disabled><i class="bi bi-send"></i> Kirim Pesanan</button>
        </div>
    </form>

    <aside class="ringkasan">
        <div class="ringkasan-kepala"><i class="bi bi-flower1"></i> Ringkasan Pesanan</div>
        <div class="ringkasan-isi">
            <h3 id="rKom">-</h3>
            <p class="kecil" id="rVarian">-</p>
            <div class="rbaris"><span>Jumlah</span><strong id="rJumlah">0 kg</strong></div>
            <div class="rbaris"><span>Harga per kg</span><strong id="rHarga">-</strong></div>
            <div class="rbaris"><span>Ongkos Kirim</span><strong id="rOngkir">Rp 0</strong></div>
            <div class="rtotal"><span>Total Harga</span><span id="rTotal">Rp 0</span></div>
            <div class="rbaris"><span>Tipe Pembayaran</span><strong id="rTipe">Penuh</strong></div>
            <div class="rbaris"><span>Metode Pembayaran</span><strong id="rMetode">-</strong></div>
            <div class="rbaris"><span>Dibayar sekarang</span><strong id="rBayar">Rp 0</strong></div>
            <div class="rbaris" id="rBarisSisa" hidden><span>Sisa pelunasan</span><strong id="rSisa">Rp 0</strong></div>
            <div class="info-kotak" style="margin-top:14px"><i class="bi bi-info-circle"></i> Pastikan detail pesanan sudah benar sebelum mengirim.</div>
        </div>
    </aside>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const DATA = @json($data);
    const AWAL = @json($varianAwal ? (int) $varianAwal : null);
    const BATAS = 1000;
    const TARIF_DASAR = 10000;
    const BATAS_DASAR_KG = 5;
    const TAMBAHAN_PER_KG = 4000;
    const REKENING = @json($situs['no_rekening']);

    const $ = function (id) { return document.getElementById(id); };
    const rp = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };
    const nilai = function (nama) { const e = document.querySelector('input[name=' + nama + ']:checked'); return e ? e.value : null; };
    const hitungOngkir = function (kg) {
        if (!kg || kg <= 0) return 0;
        const kgBulat = Math.ceil(kg);
        if (kgBulat <= BATAS_DASAR_KG) return TARIF_DASAR;
        return TARIF_DASAR + ((kgBulat - BATAS_DASAR_KG) * TAMBAHAN_PER_KG);
    };

    const selKom = $('komoditas'), boxVarian = $('boxVarian'), inJumlah = $('jumlah'), inFile = $('bukti');
    let varianId = null;

    function komoditasAktif() { return DATA.find(function (k) { return String(k.id) === selKom.value; }); }
    function varianAktif() {
        const k = komoditasAktif();
        return k ? (k.varian.find(function (v) { return v.id === varianId; }) || null) : null;
    }

    function isiVarian() {
        const k = komoditasAktif();
        if (!k) { boxVarian.innerHTML = ''; return; }
        boxVarian.innerHTML = k.varian.map(function (v) {
            return '<label class="chip"><input type="radio" name="varian_id" value="' + v.id + '"' + (v.id === varianId ? ' checked' : '') + '><span>' + v.label + '</span></label>';
        }).join('');
    }

    function hitung() {
        const k = komoditasAktif(), v = varianAktif();
        const jumlah = parseFloat(inJumlah.value) || 0;
        const ongkir = jumlah >= 1 ? hitungOngkir(jumlah) : 0;
        const subtotal = v ? Math.round(v.harga * jumlah) : 0;
        const total = subtotal + ongkir;
        const besar = jumlah > BATAS;
        const tipe = besar ? (nilai('tipe_bayar') || 'penuh') : 'penuh';
        const dp = Math.floor(total / 2);
        const bayar = (besar && tipe === 'dp') ? dp : total;
        const metode = nilai('metode');

        $('blokTipe').hidden = !besar;
        $('infoDp').textContent = 'Bayar DP ' + rp(dp) + ', sisa pelunasan ' + rp(total - dp);

        $('rKom').textContent = k ? k.nama : '-';
        $('rVarian').textContent = v ? v.label : '-';
        $('rJumlah').textContent = jumlah.toLocaleString('id-ID') + ' kg';
        $('rHarga').textContent = v ? rp(v.harga) : '-';
        $('rOngkir').textContent = rp(ongkir);
        $('rTotal').textContent = rp(total);
        $('rTipe').textContent = tipe === 'dp' ? 'DP 50%' : 'Penuh';
        $('rMetode').textContent = metode === 'tunai' ? 'Tunai' : (metode === 'transfer' ? 'Transfer' : '-');
        $('rBayar').textContent = rp(bayar);
        $('rBarisSisa').hidden = !(besar && tipe === 'dp');
        $('rSisa').textContent = rp(total - dp);

        $('kartuRekening').hidden = metode !== 'transfer';
        $('rekNominal').textContent = rp(bayar);
        $('labelBukti').textContent = metode === 'transfer' ? 'Unggah bukti transfer'
            : (metode === 'tunai' ? 'Unggah bukti pembayaran tunai' : 'Unggah Bukti Pembayaran');

        const info = $('infoStok');
        let stokOk = false;
        if (v) {
            if (v.harga <= 0) {
                info.textContent = 'Harga varian ini belum ditetapkan.';
                info.classList.add('error');
            } else if (jumlah > v.stok) {
                info.textContent = 'Jumlah melebihi stok. Stok tersedia: ' + v.stok.toLocaleString('id-ID') + ' kg';
                info.classList.add('error');
            } else {
                info.textContent = 'Stok tersedia: ' + v.stok.toLocaleString('id-ID') + ' kg';
                info.classList.remove('error');
                stokOk = true;
            }
        } else { info.textContent = ''; }

        const lengkap = $('nama').value.trim() !== '' && $('wa').value.trim() !== ''
            && v && stokOk && jumlah >= 1 && metode && inFile.files.length > 0;
        $('btnKirim').disabled = !lengkap;
    }

    // inisialisasi
    if (!DATA.length) {
        $('infoStok').textContent = 'Belum ada komoditas yang bisa dipesan.';
        return;
    }
    selKom.innerHTML = DATA.map(function (k) { return '<option value="' + k.id + '">' + k.nama + '</option>'; }).join('');
    const awalKom = DATA.find(function (k) { return k.varian.some(function (v) { return v.id === AWAL; }); }) || DATA[0];
    selKom.value = awalKom.id;
    varianId = awalKom.varian.some(function (v) { return v.id === AWAL; }) ? AWAL : awalKom.varian[0].id;
    isiVarian();
    hitung();

    selKom.addEventListener('change', function () {
        varianId = komoditasAktif().varian[0].id;
        isiVarian();
        hitung();
    });
    boxVarian.addEventListener('change', function (e) { varianId = parseInt(e.target.value, 10); hitung(); });
    $('formPesan').addEventListener('input', hitung);
    $('formPesan').addEventListener('change', hitung);

    // unggah bukti
    inFile.addEventListener('change', function () {
        const f = inFile.files[0];
        $('preview').hidden = !f;
        if (f) { $('previewImg').src = URL.createObjectURL(f); }
        hitung();
    });
    $('hapusFile').addEventListener('click', function () {
        inFile.value = '';
        $('preview').hidden = true;
        hitung();
    });
    const dz = $('dropzone');
    dz.addEventListener('dragover', function (e) { e.preventDefault(); dz.classList.add('drag'); });
    dz.addEventListener('dragleave', function () { dz.classList.remove('drag'); });
    dz.addEventListener('drop', function (e) {
        e.preventDefault();
        dz.classList.remove('drag');
        if (e.dataTransfer.files.length) {
            inFile.files = e.dataTransfer.files;
            inFile.dispatchEvent(new Event('change'));
        }
    });

    $('salinRek').addEventListener('click', function () {
        const tombol = this;
        navigator.clipboard.writeText(REKENING).then(function () {
            tombol.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
        });
    });
})();
</script>
@endpush