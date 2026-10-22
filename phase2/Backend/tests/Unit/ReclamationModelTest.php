<?php

namespace Tests\Unit;

use App\Models\Reclamation;
use PHPUnit\Framework\TestCase;

class ReclamationModelTest extends TestCase
{
    public function test_le_modele_utilise_la_table_reclamation(): void
    {
        $this->assertSame('reclamation', (new Reclamation())->getTable());
    }

    public function test_la_cle_primaire_est_id_reclamation(): void
    {
        $this->assertSame('id_reclamation', (new Reclamation())->getKeyName());
    }

    public function test_les_colonnes_modifiables(): void
    {
        $this->assertSame(
            [
                'objet', 'description', 'date_reclamation', 'statut',
                'id_utilisateur', 'id_commande', 'id_employe',
                'reponse', 'date_reponse', 'id_arbitre',
                'decision', 'date_decision',
            ],
            (new Reclamation())->getFillable()
        );
    }

    public function test_le_modele_n_utilise_pas_les_timestamps(): void
    {
        $this->assertFalse((new Reclamation())->timestamps);
    }
}