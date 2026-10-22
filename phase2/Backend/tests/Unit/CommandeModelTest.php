<?php

namespace Tests\Unit;

use App\Models\Commande;
use PHPUnit\Framework\TestCase;

class CommandeModelTest extends TestCase
{
    public function test_le_modele_utilise_la_table_commande(): void
    {
        $this->assertSame('commande', (new Commande())->getTable());
    }

    public function test_la_cle_primaire_est_id_commande(): void
    {
        $this->assertSame('id_commande', (new Commande())->getKeyName());
    }

    public function test_les_colonnes_modifiables(): void
    {
        $this->assertSame(
            [
                'date_commande', 'montant_total', 'reduction', 'points_accumules',
                'points_utilises', 'statut', 'mode_service', 'heure_arrivee',
                'adresse_livraison', 'id_utilisateur', 'id_validateur', 'date_validation',
            ],
            (new Commande())->getFillable()
        );
    }

    public function test_le_modele_n_utilise_pas_les_timestamps(): void
    {
        $this->assertFalse((new Commande())->timestamps);
    }
}