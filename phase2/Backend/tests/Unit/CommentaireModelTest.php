<?php

namespace Tests\Unit;

use App\Models\Commentaire;
use PHPUnit\Framework\TestCase;

class CommentaireModelTest extends TestCase
{
    public function test_le_modele_utilise_la_table_commentaire(): void
    {
        $this->assertSame('commentaire', (new Commentaire())->getTable());
    }

    public function test_la_cle_primaire_est_id_commentaire(): void
    {
        $this->assertSame('id_commentaire', (new Commentaire())->getKeyName());
    }

    public function test_les_colonnes_modifiables(): void
    {
        $this->assertSame(
            ['contenu', 'note', 'date_commentaire', 'id_commande'],
            (new Commentaire())->getFillable()
        );
    }

    public function test_le_modele_n_utilise_pas_les_timestamps(): void
    {
        $this->assertFalse((new Commentaire())->timestamps);
    }
}