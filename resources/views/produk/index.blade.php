@extends('layouts.dashboard')
@section('title', 'Produk & Varian')
@section('judul', 'Produk & Varian')

@section('konten')
@php $warnaJenis = ['basah' => 'hijau', 'kering_matahari' => 'kuning', 'oven' => 'ungu']; @endphp
@include('partials.errors')

<div class="toolbar">
    <form method="GET" style="display:flex;gap:12px;flex:1">
        <input type="text" name="q" class="input" placeholder="Cari komoditas" value="{{ $q }}">
        <button class="btn btn-garis" type="submit"><i class="bi bi-search"></i> Cari</button>
    </form>
    <button type="button" class="btn btn-hijau" id="btnTambah"><i class="bi bi-plus-lg"></i> Tambah Komoditas</button>
</div>

<div class="card">
    <div class="tabel-wadah">
        <table class="tabel">
            <thead>
                <tr><th>Foto</th><th>Komoditas</th><th>Varian</th><th>Harga per kg</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($varian as $v)
                    <tr>
                        <td>
                            @if($v->komoditas->foto)
                                <img class="thumb" src="{{ asset('storage/'.$v->komoditas->foto) }}" alt="{{ $v->komoditas->nama }}">
                            @else
                                <div class="thumb"><i class="bi bi-image"></i></div>
                            @endif
                        </td>
                        <td>{{ $v->komoditas->nama }}</td>
                        <td><span class="badge {{ $warnaJenis[$v->jenis] }}">{{ $v->jenis_label }}</span></td>
                        <td>Rp {{ number_format($v->harga_per_kg, 0, ',', '.') }}</td>
                        <td>
                            <div class="aksi">
                                <button type="button" class="btn btn-hijau btn-ikon js-ubah"
                                    data-action="{{ route('produk.ubah', $v) }}"
                                    data-nama="{{ $v->komoditas->nama }}"
                                    data-harga="{{ $v->harga_per_kg }}"
                                    data-varian="{{ $v->jenis_label }}"><i class="bi bi-pencil-fill"></i></button>
                                <form method="POST" action="{{ route('produk.hapus', $v) }}" onsubmit="return confirm('Hapus varian ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-merah btn-ikon" type="submit"><i class="bi bi-trash-fill"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="kosong">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $varian->links() }}
</div>

{{-- Modal tambah --}}
<div class="modal-latar" id="modalTambah">
    <form class="modal" method="POST" action="{{ route('produk.simpan') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-kepala"><h3>Tambah Komoditas</h3><button type="button" class="modal-tutup" data-tutup>&times;</button></div>
        <div class="modal-isi">
            <div class="form-group">
                <label>Nama Komoditas</label>
                <input type="text" name="nama" class="input" placeholder="Nama Komoditas" required>
                <div class="bantu">Jika nama sudah ada, varian dan harga akan ditambahkan atau diperbarui pada komoditas tersebut.</div>
            </div>
            <div class="form-group">
                <label>Foto Komoditas</label>
                <input type="file" name="foto" class="input" accept=".jpg,.jpeg,.png">
            </div>
            <label style="font-weight:600;display:block;margin-bottom:8px">Varian dan Harga</label>
            @foreach(\App\Models\Varian::JENIS as $kunci => $label)
                <div class="baris-varian">
                    <label><input type="checkbox" name="jenis[]" value="{{ $kunci }}"> {{ $label }}</label>
                    <input type="number" name="harga[{{ $kunci }}]" class="input" min="1" placeholder="Harga per kg">
                </div>
            @endforeach
        </div>
        <div class="modal-kaki">
            <button type="button" class="btn btn-garis" data-tutup>Batal</button>
            <button type="submit" class="btn btn-hijau">Simpan</button>
        </div>
    </form>
</div>

{{-- Modal ubah --}}
<div class="modal-latar" id="modalUbah">
    <form class="modal" method="POST" id="formUbah" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="modal-kepala"><h3>Ubah Produk <small id="ubahVarian"></small></h3><button type="button" class="modal-tutup" data-tutup>&times;</button></div>
        <div class="modal-isi">
            <div class="form-group">
                <label>Nama Komoditas</label>
                <input type="text" name="nama" id="ubahNama" class="input" required>
                <div class="bantu">Nama dan foto berlaku untuk semua varian komoditas ini.</div>
            </div>
            <div class="form-group">
                <label>Foto Komoditas (kosongkan jika tidak diganti)</label>
                <input type="file" name="foto" class="input" accept=".jpg,.jpeg,.png">
            </div>
            <div class="form-group">
                <label>Harga per kg (varian ini)</label>
                <input type="number" name="harga_per_kg" id="ubahHarga" class="input" min="1" required>
            </div>
        </div>
        <div class="modal-kaki">
            <button type="button" class="btn btn-garis" data-tutup>Batal</button>
            <button type="submit" class="btn btn-hijau">Simpan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const modalTambah = document.getElementById('modalTambah');
    const modalUbah = document.getElementById('modalUbah');

    document.getElementById('btnTambah').addEventListener('click', () => modalTambah.classList.add('buka'));
    document.querySelectorAll('.js-ubah').forEach(b => b.addEventListener('click', () => {
        document.getElementById('formUbah').action = b.dataset.action;
        document.getElementById('ubahNama').value = b.dataset.nama;
        document.getElementById('ubahHarga').value = b.dataset.harga;
        document.getElementById('ubahVarian').textContent = '(' + b.dataset.varian + ')';
        modalUbah.classList.add('buka');
    }));
    document.querySelectorAll('[data-tutup]').forEach(b => b.addEventListener('click', () => {
        modalTambah.classList.remove('buka');
        modalUbah.classList.remove('buka');
    }));
</script>
@endpush