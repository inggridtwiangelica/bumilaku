<?php

namespace App\Http\Controllers;

use App\Models\Komoditas;

class LandingController extends Controller
{
    public function index()
    {
        $komoditas = Komoditas::with(['varian' => fn ($q) => $q->orderByRaw("FIELD(jenis,'basah','kering_matahari','oven')")])
            ->orderBy('nama')
            ->get()
            ->filter(fn ($k) => $k->varian->isNotEmpty())
            ->values();

        return view('publik.landing', compact('komoditas'));
    }
}