<?php

namespace App\Http\Controllers;

use App\Models\Komoditas;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $perStatus = Pesanan::select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $jumlahStatus = [];
        foreach (array_keys(Pesanan::STATUS) as $status) {
            $jumlahStatus[$status] = $perStatus[$status] ?? 0;
        }

        if (auth()->user()->role === 'wenda') {
            $terlaris = DB::table('pesanan')
                ->join('varian', 'pesanan.varian_id', '=', 'varian.id')
                ->join('komoditas', 'varian.komoditas_id', '=', 'komoditas.id')
                ->whereIn('pesanan.status', ['diproses', 'dikirim', 'selesai'])
                ->select('komoditas.nama', 'komoditas.foto', DB::raw('SUM(pesanan.jumlah_kg) as total_kg'))
                ->groupBy('komoditas.id', 'komoditas.nama', 'komoditas.foto')
                ->orderByDesc('total_kg')
                ->limit(4)
                ->get();

            return view('wenda.dashboard', [
                'totalPesanan' => Pesanan::count(),
                'totalKomoditas' => Komoditas::count(),
                'jumlahStatus' => $jumlahStatus,
                'terlaris' => $terlaris,
            ]);
        }

        $menungguBayar = Pesanan::with('varian.komoditas')
            ->whereHas('pembayaran', fn ($q) => $q->where('status', 'menunggu'))
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'jumlahStatus' => $jumlahStatus,
            'menungguBayar' => $menungguBayar,
        ]);
    }
}