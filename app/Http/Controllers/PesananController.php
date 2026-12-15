<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Varian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q'));

        $pesanan = Pesanan::with('varian.komoditas')
            ->when($status && isset(Pesanan::STATUS[$status]), fn ($w) => $w->where('status', $status))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x
                ->where('kode', 'like', '%'.ltrim($q, '#').'%')
                ->orWhere('nama_pembeli', 'like', "%{$q}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pesanan.index', compact('pesanan', 'status', 'q'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['varian.komoditas', 'pembayaran.pengonfirmasi']);
        $lunas = $this->lunas($pesanan);

        return view('pesanan.show', compact('pesanan', 'lunas'));
    }

    public function konfirmasi(Pembayaran $pembayaran)
    {
        if ($pembayaran->status !== 'menunggu') {
            return back()->with('gagal', 'Pembayaran ini sudah diproses.');
        }

        try {
            DB::transaction(function () use ($pembayaran) {
                $pesanan = Pesanan::lockForUpdate()->findOrFail($pembayaran->pesanan_id);

                if ($pembayaran->jenis !== 'pelunasan' && $pesanan->status === 'menunggu_konfirmasi') {
                    $varian = Varian::lockForUpdate()->findOrFail($pesanan->varian_id);

                    if ((float) $varian->stok_kg < (float) $pesanan->jumlah_kg) {
                        throw new \RuntimeException('Stok tidak mencukupi untuk pesanan ini. Perbarui stok terlebih dahulu.');
                    }

                    $varian->update([
                        'stok_kg' => (float) $varian->stok_kg - (float) $pesanan->jumlah_kg,
                        'stok_diperbarui_at' => now(),
                    ]);
                    $pesanan->update(['status' => 'diproses']);
                }

                $pembayaran->update([
                    'status' => 'dikonfirmasi',
                    'catatan_penolakan' => null,
                    'dikonfirmasi_oleh' => auth()->id(),
                    'dikonfirmasi_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('gagal', $e->getMessage());
        }

        return back()->with('sukses', 'Pembayaran dikonfirmasi.');
    }

    public function tolak(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'catatan_penolakan' => ['required', 'string', 'max:500'],
        ]);

        if ($pembayaran->status !== 'menunggu') {
            return back()->with('gagal', 'Pembayaran ini sudah diproses.');
        }

        $pembayaran->update([
            'status' => 'ditolak',
            'catatan_penolakan' => $request->catatan_penolakan,
            'dikonfirmasi_oleh' => auth()->id(),
            'dikonfirmasi_at' => now(),
        ]);

        return back()->with('sukses', 'Pembayaran ditolak. Pembeli dapat mengunggah ulang bukti.');
    }

    public function ubahStatus(Pesanan $pesanan)
    {
        $pesanan->load('pembayaran');

        if ($pesanan->status === 'diproses') {
            if (! $this->lunas($pesanan)) {
                return back()->with('gagal', 'Pembayaran belum lunas.');
            }
            $pesanan->update(['status' => 'dikirim']);
        } elseif ($pesanan->status === 'dikirim') {
            $pesanan->update(['status' => 'selesai']);
        } else {
            return back()->with('gagal', 'Status pesanan tidak dapat diubah.');
        }

        return back()->with('sukses', 'Status pesanan diperbarui.');
    }

    private function lunas(Pesanan $pesanan): bool
    {
        return $pesanan->pembayaran->where('status', 'dikonfirmasi')->sum('nominal') >= $pesanan->total;
    }
}