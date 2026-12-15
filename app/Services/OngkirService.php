<?php
namespace App\Services;
class OngkirService
{
    public const TARIF_DASAR = 10000;
    public const BATAS_DASAR_KG = 5;
    public const TAMBAHAN_PER_KG = 4000;
    public static function hitung(float $kg): int
    {
        if ($kg <= 0) {
            return 0;
        }
        $kgBulat = (int) ceil($kg);
        if ($kgBulat <= self::BATAS_DASAR_KG) {
            return self::TARIF_DASAR;
        }
        return self::TARIF_DASAR
            + ($kgBulat - self::BATAS_DASAR_KG) * self::TAMBAHAN_PER_KG;
    }
}
