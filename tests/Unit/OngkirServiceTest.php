<?php

namespace Tests\Unit;

use App\Services\OngkirService;
use PHPUnit\Framework\TestCase;

class OngkirServiceTest extends TestCase
{
    public function test_tarif_dasar_untuk_1_sampai_5_kg(): void
    {
        foreach ([1, 3, 5] as $kg) {
            $this->assertSame(10000, OngkirService::hitung($kg));
        }
    }

    public function test_tambahan_4rb_per_kg_setelah_5_kg(): void
    {
        $this->assertSame(14000, OngkirService::hitung(6));
        $this->assertSame(30000, OngkirService::hitung(10));
    }

    public function test_berat_desimal_dibulatkan_ke_atas(): void
    {
        $this->assertSame(14000, OngkirService::hitung(5.2));
    }
}