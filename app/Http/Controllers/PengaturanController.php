<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $p = Pengaturan::pluck('nilai', 'kunci');

        return view('pengaturan.index', compact('p'));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'bank' => ['required', 'string', 'max:50'],
            'no_rekening' => ['required', 'string', 'max:50'],
            'atas_nama' => ['required', 'string', 'max:100'],
            'no_wa' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:150'],
        ]);

        foreach (['nama_usaha', 'deskripsi', 'bank', 'no_rekening', 'atas_nama', 'no_wa', 'email'] as $kunci) {
            Pengaturan::simpan($kunci, $data[$kunci]);
        }

        if ($request->hasFile('foto')) {
            $lama = Pengaturan::ambil('foto_usaha');
            if ($lama) {
                Storage::disk('public')->delete($lama);
            }
            Pengaturan::simpan('foto_usaha', $request->file('foto')->store('pengaturan', 'public'));
        }

        return back()->with('sukses', 'Pengaturan berhasil disimpan.');
    }
}