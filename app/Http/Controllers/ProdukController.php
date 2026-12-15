<?php

namespace App\Http\Controllers;

use App\Models\Komoditas;
use App\Models\Pesanan;
use App\Models\Varian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $varian = Varian::with('komoditas')
            ->join('komoditas', 'varian.komoditas_id', '=', 'komoditas.id')
            ->when($q !== '', fn ($query) => $query->where('komoditas.nama', 'like', "%{$q}%"))
            ->orderBy('komoditas.nama')
            ->orderByRaw("FIELD(varian.jenis,'basah','kering_matahari','oven')")
            ->select('varian.*')
            ->paginate(8)
            ->withQueryString();

        return view('produk.index', compact('varian', 'q'));
    }

    public function simpan(Request $request)
    {
        $aturan = [
            'nama' => ['required', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'jenis' => ['required', 'array', 'min:1'],
            'jenis.*' => ['in:basah,kering_matahari,oven'],
        ];
        $atribut = [];
        foreach ((array) $request->input('jenis', []) as $j) {
            if (isset(Varian::JENIS[$j])) {
                $aturan["harga.$j"] = ['required', 'integer', 'min:1'];
                $atribut["harga.$j"] = 'Harga '.Varian::JENIS[$j];
            }
        }
        $request->validate($aturan, [], $atribut);

        $kom = Komoditas::firstOrCreate(['nama' => trim($request->nama)]);

        if ($request->hasFile('foto')) {
            if ($kom->foto) {
                Storage::disk('public')->delete($kom->foto);
            }
            $kom->update(['foto' => $request->file('foto')->store('komoditas', 'public')]);
        }

        foreach ($request->jenis as $j) {
            Varian::updateOrCreate(
                ['komoditas_id' => $kom->id, 'jenis' => $j],
                ['harga_per_kg' => (int) $request->input("harga.$j")]
            );
        }

        return back()->with('sukses', 'Komoditas berhasil disimpan.');
    }

    public function ubah(Request $request, Varian $varian)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'harga_per_kg' => ['required', 'integer', 'min:1'],
        ]);

        $kom = $varian->komoditas;
        $kom->nama = trim($request->nama);
        if ($request->hasFile('foto')) {
            if ($kom->foto) {
                Storage::disk('public')->delete($kom->foto);
            }
            $kom->foto = $request->file('foto')->store('komoditas', 'public');
        }
        $kom->save();

        $varian->update(['harga_per_kg' => (int) $request->harga_per_kg]);

        return back()->with('sukses', 'Produk berhasil diperbarui.');
    }

    public function hapus(Varian $varian)
    {
        if (Pesanan::where('varian_id', $varian->id)->exists()) {
            return back()->with('gagal', 'Varian ini sudah memiliki pesanan sehingga tidak bisa dihapus.');
        }

        $kom = $varian->komoditas;
        $varian->delete();

        if ($kom->varian()->count() === 0) {
            if ($kom->foto) {
                Storage::disk('public')->delete($kom->foto);
            }
            $kom->delete();
        }

        return back()->with('sukses', 'Varian berhasil dihapus.');
    }
}