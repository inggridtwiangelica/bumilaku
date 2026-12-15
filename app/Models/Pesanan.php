<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'kode',
        'nama_pembeli',
        'no_wa',
        'varian_id',
        'jumlah_kg',
        'harga_per_kg',
        'ongkir',
        'total',
        'tipe_bayar',
        'metode',
        'status',
    ];

    protected $casts = [
        'jumlah_kg' => 'decimal:2',
    ];

    public const STATUS = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
    ];

    public function varian()
    {
        return $this->belongsTo(Varian::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }
}