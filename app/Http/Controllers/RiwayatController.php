<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        $q = trim((string) $request->query('q'));
        $status = in_array($request->query('status'), ['menunggu', 'dikonfirmasi', 'ditolak'], true) ? $request->query('status') : null;
        $metode = in_array($request->query('metode'), ['tunai', 'transfer'], true) ? $request->query('metode') : null;
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $pembayaran = Pembayaran::with(['pesanan', 'pengonfirmasi'])
            ->whereHas('pesanan', function ($w) use ($q, $metode) {
                if ($metode) {
                    $w->where('metode', $metode);
                }
                if ($q !== '') {
                    $w->where(fn ($x) => $x
                        ->where('kode', 'like', '%'.ltrim($q, '#').'%')
                        ->orWhere('nama_pembeli', 'like', "%{$q}%"));
                }
            })
            ->when($status, fn ($w) => $w->where('status', $status))
            ->when($dari, fn ($w) => $w->whereDate('created_at', '>=', $dari))
            ->when($sampai, fn ($w) => $w->whereDate('created_at', '<=', $sampai))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('riwayat.index', compact('pembayaran', 'q', 'status', 'metode', 'dari', 'sampai'));
    }
}