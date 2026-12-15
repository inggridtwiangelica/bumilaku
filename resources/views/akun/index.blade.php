@extends('layouts.dashboard')
@section('title', 'Akun Admin')
@section('judul', 'Akun Admin')

@section('konten')
@include('partials.errors')

<div class="toolbar" style="justify-content:flex-end">
    <button type="button" class="btn btn-hijau" id="btnTambah"><i class="bi bi-plus-lg"></i> Tambah Admin</button>
</div>

<div class="card">
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Nama</th><th>Email</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($admin as $a)
                    <tr>
                        <td>{{ $a->name }}</td>
                        <td>{{ $a->email }}</td>
                        <td><span class="sakelar {{ $a->is_active ? 'on' : '' }}"></span> {{ $a->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td>{{ $a->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="aksi">
                                <button type="button" class="btn btn-hijau btn-ikon js-ubah"
                                    data-action="{{ route('akun.ubah', $a) }}"
                                    data-nama="{{ $a->name }}" data-email="{{ $a->email }}"><i class="bi bi-pencil-fill"></i></button>
                                <form method="POST" action="{{ route('akun.toggle', $a) }}">
                                    @csrf
                                    @if($a->is_active)
                                        <button class="btn btn-garis-merah" type="submit">Nonaktifkan</button>
                                    @else
                                        <button class="btn btn-garis" type="submit">Aktifkan</button>
                                    @endif
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="kosong">Belum ada akun admin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $admin->links() }}
</div>

<div class="modal-latar" id="modalTambah">
    <form class="modal" method="POST" action="{{ route('akun.simpan') }}">
        @csrf
        <div class="modal-kepala"><h3>Tambah Admin</h3><button type="button" class="modal-tutup" data-tutup>&times;</button></div>
        <div class="modal-isi">
            <div class="form-group"><label>Nama *</label><input type="text" name="name" class="input" placeholder="Masukkan nama admin..." required></div>
            <div class="form-group"><label>Email *</label><input type="email" name="email" class="input" placeholder="Masukkan email..." required></div>
            <div class="form-group"><label>Password *</label><input type="password" name="password" class="input" placeholder="Minimal 8 karakter" required></div>
            <div class="form-group"><label>Konfirmasi Password *</label><input type="password" name="password_confirmation" class="input" placeholder="Konfirmasi password..." required></div>
        </div>
        <div class="modal-kaki">
            <button type="button" class="btn btn-garis" data-tutup>Batal</button>
            <button type="submit" class="btn btn-hijau">Simpan</button>
        </div>
    </form>
</div>

<div class="modal-latar" id="modalUbah">
    <form class="modal" method="POST" id="formUbah">
        @csrf @method('PUT')
        <div class="modal-kepala"><h3>Ubah Admin</h3><button type="button" class="modal-tutup" data-tutup>&times;</button></div>
        <div class="modal-isi">
            <div class="form-group"><label>Nama *</label><input type="text" name="name" id="ubahNama" class="input" required></div>
            <div class="form-group"><label>Email *</label><input type="email" name="email" id="ubahEmail" class="input" required></div>
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password" class="input" placeholder="Kosongkan jika tidak diganti">
            </div>
            <div class="form-group"><label>Konfirmasi Password Baru</label><input type="password" name="password_confirmation" class="input"></div>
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
        document.getElementById('ubahEmail').value = b.dataset.email;
        modalUbah.classList.add('buka');
    }));
    document.querySelectorAll('[data-tutup]').forEach(b => b.addEventListener('click', () => {
        modalTambah.classList.remove('buka');
        modalUbah.classList.remove('buka');
    }));
</script>
@endpush