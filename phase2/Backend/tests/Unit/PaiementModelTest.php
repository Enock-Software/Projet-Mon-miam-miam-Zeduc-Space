<?php

namespace Tests\Unit;

use App\Models\Paiement;
use PHPUnit\Framework\TestCase;

class PaiementModelTest extends TestCase
{
    public function test_le_modele_utilise_la_table_paiement(): void
    {
        $this->assertSame('paiement', (new Paiement())->getTable());
    }

    public function test_la_cle_primaire_est_id_paiement(): void
    {
        $this->assertSame('id_paiement', (new Paiement())->getKeyName());
    }

    public function test_les_colonnes_modifiables(): void
    {
        $this->assertSame(
            ['montant', 'mode_paiement', 'statut', 'date_paiement', 'reference', 'id_commande'],
            (new Paiement())->getFillable()
        );
    }

    public function test_le_modele_n_utilise_pas_les_timestamps(): void
    {
        $this->assertFalse((new Paiement())->timestamps);
    }
}