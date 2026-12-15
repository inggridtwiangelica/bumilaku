<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        $periode = in_array($request->query('periode'), ['harian', 'mingguan', 'bulanan'], true)
            ? $request->query('periode') : 'harian';

        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : now()->endOfDay();
        $dari = $request->filled('dari') ? Carbon::parse($request->dari)->startOfDay() : now()->subDays(29)->startOfDay();
        if ($dari->gt($sampai)) {
            [$dari, $sampai] = [$sampai->copy()->startOfDay(), $dari->copy()->endOfDay()];
        }

        $pesanan = Pesanan::with('varian.komoditas')
            ->where('status', 'selesai')
            ->whereBetween('created_at', [$dari, $sampai])
            ->get();

        $format = ['harian' => 'Y-m-d', 'mingguan' => 'o-\WW', 'bulanan' => 'Y-m'][$periode];

        $grup = $pesanan
            ->groupBy(fn ($p) => $p->created_at->format($format))
            ->sortKeys()
            ->map(function ($items) use ($periode) {
                $t = $items->first()->created_at;

                return [
                    'label' => match ($periode) {
                        'harian' => $t->format('d/m'),
                        'mingguan' => 'Mg '.$t->isoWeek(),
                        'bulanan' => $t->format('m/Y'),
                    },
                    'total' => (int) $items->sum('total'),
                ];
            })
            ->values();

        $perKomoditas = $pesanan
            ->groupBy('varian_id')
            ->map(fn ($items) => [
                'komoditas' => $items->first()->varian->komoditas->nama,
                'varian' => $items->first()->varian->jenis_label,
                'volume' => (float) $items->sum('jumlah_kg'),
                'total' => (int) $items->sum('total'),
            ])
            ->sortByDesc('total')
            ->values();

        return view('rekap.index', [
            'periode' => $periode,
            'dari' => $dari,
            'sampai' => $sampai,
            'totalPenjualan' => (int) $pesanan->sum('total'),
            'jumlahSelesai' => $pesanan->count(),
            'totalVolume' => (float) $pesanan->sum('jumlah_kg'),
            'grup' => $grup,
            'maks' => $grup->max('total') ?: 0,
            'perKomoditas' => $perKomoditas,
        ]);
    }
}