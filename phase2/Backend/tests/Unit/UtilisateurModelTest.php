<?php

namespace Tests\Unit;

use App\Models\Utilisateur;
use PHPUnit\Framework\TestCase;

class UtilisateurModelTest extends TestCase
{
    public function test_le_modele_utilise_la_table_utilisateur(): void
    {
        $this->assertSame('utilisateur', (new Utilisateur())->getTable());
    }

    public function test_la_cle_primaire_est_id_utilisateur(): void
    {
        $this->assertSame('id_utilisateur', (new Utilisateur())->getKeyName());
    }

    public function test_les_colonnes_modifiables(): void
    {
        $this->assertSame(
            [
                'nom', 'email', 'mot_de_passe', 'telephone', 'role',
                'statut_compte', 'date_inscription', 'localisation',
                'points_fidelite', 'code_parrainage',
            ],
            (new Utilisateur())->getFillable()
        );
    }

    public function test_le_mot_de_passe_est_masque(): void
    {
        $this->assertContains('mot_de_passe', (new Utilisateur())->getHidden());
    }

    public function test_le_modele_n_utilise_pas_les_timestamps(): void
    {
        $this->assertFalse((new Utilisateur())->timestamps);
    }
}