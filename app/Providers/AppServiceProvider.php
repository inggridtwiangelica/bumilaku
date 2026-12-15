<?php

namespace App\Providers;

use App\Models\Pengaturan;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.custom');

        View::composer(['layouts.publik', 'publik.*'], function ($view) {
            $p = Pengaturan::pluck('nilai', 'kunci');

            $wa = preg_replace('/\D/', '', $p['no_wa'] ?? '');
            if (str_starts_with($wa, '0')) {
                $wa = '62'.substr($wa, 1);
            }

            $view->with('situs', [
                'nama' => $p['nama_usaha'] ?? 'BumiLaku',
                'deskripsi' => $p['deskripsi'] ?? '',
                'foto' => $p['foto_usaha'] ?? null,
                'bank' => $p['bank'] ?? '',
                'no_rekening' => $p['no_rekening'] ?? '',
                'atas_nama' => $p['atas_nama'] ?? '',
                'no_wa' => $p['no_wa'] ?? '',
                'wa_link' => 'https://wa.me/'.$wa,
                'email' => $p['email'] ?? '',
            ]);
        });
    }
}