<?php

namespace App\Http\Controllers;

use App\Models\Varian;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index()
    {
        $varian = Varian::with('komoditas')
            ->join('komoditas', 'varian.komoditas_id', '=', 'komoditas.id')
            ->orderBy('komoditas.nama')
            ->orderByRaw("FIELD(varian.jenis,'basah','kering_matahari','oven')")
            ->select('varian.*')
            ->get();

        return view('stok.index', compact('varian'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'stok' => ['nullable', 'array'],
            'stok.*' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
        ]);

        $jumlah = 0;
        foreach ((array) $request->input('stok', []) as $id => $nilai) {
            if ($nilai === null || $nilai === '') {
                continue;
            }
            Varian::where('id', (int) $id)->update([
                'stok_kg' => $nilai,
                'stok_diperbarui_at' => now(),
            ]);
            $jumlah++;
        }

        return back()->with('sukses', $jumlah ? "Stok {$jumlah} varian berhasil diperbarui." : 'Tidak ada stok yang diubah.');
    }
}