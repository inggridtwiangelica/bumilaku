<?php

namespace App\Http\Controllers;

use App\Models\Komoditas;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Varian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Services\OngkirService;

class PesananPublikController extends Controller
{
    private const BATAS_DP_KG = 1000;

    private function normalisasiWa(?string $no): string
    {
        $no = preg_replace('/\D/', '', (string) $no);
        if (str_starts_with($no, '0')) {
            $no = '62'.substr($no, 1);
        }

        return $no;
    }

    public function form(Request $request)
    {
        $komoditas = Komoditas::with(['varian' => fn ($q) => $q->orderByRaw("FIELD(jenis,'basah','kering_matahari','oven')")])
            ->orderBy('nama')
            ->get()
            ->filter(fn ($k) => $k->varian->isNotEmpty())
            ->values();

        $data = $komoditas->map(fn ($k) => [
            'id' => $k->id,
            'nama' => $k->nama,
            'varian' => $k->varian->map(fn ($v) => [
                'id' => $v->id,
                'label' => $v->jenis_label,
                'harga' => (int) $v->harga_per_kg,
                'stok' => (float) $v->stok_kg,
            ])->values(),
        ])->values();

        return view('publik.form', [
            'data' => $data,
            'varianAwal' => old('varian_id', $request->query('varian')),
        ]);
    }

    public function simpan(Request $request)
    {
        $request->merge(['no_wa' => $this->normalisasiWa($request->input('no_wa'))]);

        $request->validate([
            'nama_pembeli' => ['required', 'string', 'max:100'],
            'no_wa' => ['required', 'regex:/^628[0-9]{7,12}$/'],
            'varian_id' => ['required', 'exists:varian,id'],
            'jumlah_kg' => ['required', 'numeric', 'min:1', 'max:100000000'],
            'metode' => ['required', 'in:tunai,transfer'],
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $varian = Varian::findOrFail($request->varian_id);
        $jumlah = (float) $request->jumlah_kg;

        if ($varian->harga_per_kg <= 0) {
            return back()->withInput()->withErrors(['varian_id' => 'Harga varian ini belum ditetapkan.']);
        }
        if ($jumlah > (float) $varian->stok_kg) {
            return back()->withInput()->withErrors(['jumlah_kg' => 'Jumlah melebihi stok yang tersedia.']);
        }

        $tipe = $jumlah > self::BATAS_DP_KG ? $request->input('tipe_bayar') : 'penuh';
        if (! in_array($tipe, ['penuh', 'dp'], true)) {
            return back()->withInput()->withErrors(['tipe_bayar' => 'Pilih tipe pembayaran.']);
        }

        $ongkir = OngkirService::hitung($jumlah);
        $total = (int) round($jumlah * $varian->harga_per_kg) + $ongkir;
        $nominal = $tipe === 'dp' ? intdiv($total, 2) : $total;

        $pesanan = DB::transaction(function () use ($request, $varian, $jumlah, $ongkir, $tipe, $total, $nominal) {
            $urut = Pesanan::whereDate('created_at', today())->lockForUpdate()->count() + 1;
            $kode = 'BL'.now()->format('Ymd').'-'.str_pad((string) $urut, 3, '0', STR_PAD_LEFT);

            $pesanan = Pesanan::create([
                'kode' => $kode,
                'nama_pembeli' => trim($request->nama_pembeli),
                'no_wa' => $request->no_wa,
                'varian_id' => $varian->id,
                'jumlah_kg' => $jumlah,
                'harga_per_kg' => $varian->harga_per_kg,
                'ongkir' => $ongkir,
                'total' => $total,
                'tipe_bayar' => $tipe,
                'metode' => $request->metode,
                'status' => 'menunggu_konfirmasi',
            ]);

            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'jenis' => $tipe,
                'nominal' => $nominal,
                'bukti' => $request->file('bukti')->store('bukti', 'public'),
                'status' => 'menunggu',
                'catatan' => $request->catatan,
            ]);

            return $pesanan;
        });

        session(['kode_pesanan' => $pesanan->kode]);

        return redirect()->route('pesan.berhasil');
    }

    public function berhasil()
    {
        $kode = session('kode_pesanan');
        $pesanan = $kode
            ? Pesanan::with(['varian.komoditas', 'pembayaran'])->where('kode', $kode)->first()
            : null;

        if (! $pesanan) {
            return redirect()->route('landing');
        }

        return view('publik.berhasil', compact('pesanan'));
    }

    public function lacakForm()
    {
        return view('publik.lacak');
    }

    public function lacakCari(Request $request)
    {
        [$pesanan, $kode, $wa] = $this->cariPesanan($request);

        return $this->tampilLacak($pesanan, $kode, $wa);
    }

    public function unggahUlang(Request $request)
    {
        [$pesanan, $kode, $wa] = $this->cariPesanan($request);
        abort_unless($pesanan, 404);

        $request->validate([
            'pembayaran_id' => ['required', 'integer'],
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $pembayaran = $pesanan->pembayaran->firstWhere('id', (int) $request->pembayaran_id);
        abort_unless($pembayaran && $pembayaran->status === 'ditolak', 403);

        Storage::disk('public')->delete($pembayaran->bukti);
        $pembayaran->update([
            'bukti' => $request->file('bukti')->store('bukti', 'public'),
            'status' => 'menunggu',
            'catatan_penolakan' => null,
            'dikonfirmasi_oleh' => null,
            'dikonfirmasi_at' => null,
        ]);

        return $this->tampilLacak($pesanan, $kode, $wa, 'Bukti pembayaran berhasil diunggah ulang. Menunggu konfirmasi admin.');
    }

    public function unggahPelunasan(Request $request)
    {
        [$pesanan, $kode, $wa] = $this->cariPesanan($request);
        abort_unless($pesanan, 404);

        $request->validate([
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $dp = $pesanan->pembayaran->firstWhere('jenis', 'dp');
        abort_unless(
            $pesanan->tipe_bayar === 'dp'
            && $dp && $dp->status === 'dikonfirmasi'
            && ! $pesanan->pembayaran->contains('jenis', 'pelunasan'),
            403
        );

        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'jenis' => 'pelunasan',
            'nominal' => $pesanan->total - $dp->nominal,
            'bukti' => $request->file('bukti')->store('bukti', 'public'),
            'status' => 'menunggu',
        ]);

        return $this->tampilLacak($pesanan, $kode, $wa, 'Bukti pelunasan berhasil diunggah. Menunggu konfirmasi admin.');
    }

    private function cariPesanan(Request $request): array
    {
        $request->merge(['no_wa' => $this->normalisasiWa($request->input('no_wa'))]);
        $request->validate([
            'kode' => ['required', 'string', 'max:30'],
            'no_wa' => ['required', 'string', 'max:20'],
        ]);

        $kode = ltrim(strtoupper(trim($request->kode)), '#');
        $pesanan = Pesanan::with(['varian.komoditas', 'pembayaran'])
            ->where('kode', $kode)
            ->where('no_wa', $request->no_wa)
            ->first();

        return [$pesanan, $kode, $request->no_wa];
    }

    private function tampilLacak($pesanan, string $kode, string $wa, ?string $pesan = null)
    {
        if ($pesanan) {
            $pesanan->load(['varian.komoditas', 'pembayaran']);
        }

        return view('publik.lacak', [
            'pesanan' => $pesanan,
            'dicari' => true,
            'kode' => $kode,
            'no_wa' => $wa,
            'pesan' => $pesan,
        ]);
    }
}