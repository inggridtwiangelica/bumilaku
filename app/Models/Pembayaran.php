<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id', 'jenis', 'nominal', 'bukti', 'status',
        'catatan_penolakan', 'dikonfirmasi_oleh', 'dikonfirmasi_at',
    ];

    protected $casts = [
        'dikonfirmasi_at' => 'datetime',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function pengonfirmasi()
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }
}