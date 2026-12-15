<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komoditas extends Model
{
    protected $table = 'komoditas';

    protected $fillable = ['nama', 'foto'];

    public function varian()
    {
        return $this->hasMany(Varian::class);
    }
}