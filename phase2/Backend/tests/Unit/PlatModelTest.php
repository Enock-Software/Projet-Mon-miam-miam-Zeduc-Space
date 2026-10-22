<?php

namespace Tests\Unit;

use App\Models\Plat;
use PHPUnit\Framework\TestCase;

class PlatModelTest extends TestCase
{
    public function test_le_modele_utilise_la_table_plat(): void
    {
        $this->assertSame('plat', (new Plat())->getTable());
    }

    public function test_la_cle_primaire_est_id_plat(): void
    {
        $this->assertSame('id_plat', (new Plat())->getKeyName());
    }

    public function test_les_colonnes_modifiables(): void
    {
        $this->assertSame(
            ['nom', 'description', 'prix', 'categorie', 'image', 'disponible', 'plat_du_jour'],
            (new Plat())->getFillable()
        );
    }
    public function test_le_modele_n_utlise_pas_les_timestamps(): void
    {
        $this->assertFalse((new Plat())->usesTimestamps());
    }
}