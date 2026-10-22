<?php

namespace Tests\Unit;

use App\Models\Offre;
use PHPUnit\Framework\TestCase;

class OffreModelTest extends TestCase
{
    public function test_le_modele_utilise_la_table_offre(): void
    {
        $this->assertSame('offre', (new Offre())->getTable());
    }

    public function test_la_cle_primaire_est_id_offre(): void
    {
        $this->assertSame('id_offre', (new Offre())->getKeyName());
    }

    public function test_les_colonnes_modifiables(): void
    {
        $this->assertSame(
            ['titre', 'description', 'affiche', 'type', 'date_debut', 'date_fin', 'points_a_gagner'],
            (new Offre())->getFillable()
        );
    }

    public function test_le_modele_n_utilise_pas_les_timestamps(): void
    {
        $this->assertFalse((new Offre())->timestamps);
    }
}