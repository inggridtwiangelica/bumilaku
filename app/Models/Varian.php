<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Varian extends Model
{
    protected $table = 'varian';

    protected $fillable = ['komoditas_id', 'jenis', 'harga_per_kg', 'stok_kg', 'stok_diperbarui_at'];

    protected $casts = [
        'stok_kg' => 'decimal:2',
        'stok_diperbarui_at' => 'datetime',
    ];

    public const JENIS = [
        'basah' => 'Basah',
        'kering_matahari' => 'Kering Matahari',
        'oven' => 'Oven',
    ];

    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class);
    }

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }
}