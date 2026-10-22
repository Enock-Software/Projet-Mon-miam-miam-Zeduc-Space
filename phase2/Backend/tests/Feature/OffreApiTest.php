<?php

namespace Tests\Feature;

use App\Models\Offre;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OffreApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Schéma identique à la table OFFRE du fichier .sql
        Schema::create('offre', function (Blueprint $table) {
            $table->increments('id_offre');
            $table->string('titre', 150);
            $table->text('description')->nullable();
            $table->string('affiche')->nullable();
            $table->string('type'); // ENUM('promotion','evenement','mini_jeu') NOT NULL
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->unsignedInteger('points_a_gagner')->default(0);
        });
    }

    private function creerOffre(array $surcharge = []): Offre
    {
        return Offre::create(array_merge([
            'titre' => 'Promo été',
            'description' => '-20% sur les plats',
            'type' => 'promotion',
            'date_debut' => now()->subDay()->toDateTimeString(),
            'date_fin' => now()->addDay()->toDateTimeString(),
            'points_a_gagner' => 10,
        ], $surcharge));
    }

    private function donneesValides(array $surcharge = []): array
    {
        return array_merge([
            'titre' => 'Offre de rentrée',
            'description' => 'Une belle promo',
            'reduction_pourcentage' => 15,
            'date_debut' => '2026-11-01',
            'date_fin' => '2026-11-30',
        ], $surcharge);
    }

    // ---------- Lecture ----------

    public function test_index_retourne_toutes_les_offres(): void
    {
        $this->creerOffre(['titre' => 'A']);
        $this->creerOffre(['titre' => 'B']);

        $this->getJson('/api/offres')
            ->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_lecture_d_une_offre_existante(): void
    {
        $offre = $this->creerOffre();

        $this->getJson('/api/offres/' . $offre->id_offre)
            ->assertStatus(200)
            ->assertJsonPath('titre', 'Promo été');
    }

    public function test_lecture_d_une_offre_inexistante_retourne_404(): void
    {
        $this->getJson('/api/offres/9999')
            ->assertStatus(404)
            ->assertJson(['message' => 'Offre non trouvée']);
    }

    // ---------- Validation de la création ----------

    public function test_creation_sans_titre_retourne_422(): void
    {
        $data = $this->donneesValides();
        unset($data['titre']);

        $this->postJson('/api/offres', $data)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['titre']);
    }

    public function test_creation_sans_reduction_retourne_422(): void
    {
        $data = $this->donneesValides();
        unset($data['reduction_pourcentage']);

        $this->postJson('/api/offres', $data)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['reduction_pourcentage']);
    }

    public function test_creation_avec_reduction_non_numerique_retourne_422(): void
    {
        $this->postJson('/api/offres', $this->donneesValides(['reduction_pourcentage' => 'abc']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['reduction_pourcentage']);
    }

    public function test_creation_avec_date_fin_avant_date_debut_retourne_422(): void
    {
        $this->postJson('/api/offres', $this->donneesValides([
            'date_debut' => '2026-11-30',
            'date_fin' => '2026-11-01',
        ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['date_fin']);
    }

    public function test_creation_sans_dates_retourne_422(): void
    {
        $this->postJson('/api/offres', ['titre' => 'X', 'reduction_pourcentage' => 10])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['date_debut', 'date_fin']);
    }

    // Bug connu : le contrôleur n'envoie pas "type" (NOT NULL dans la table OFFRE)
    public function test_creation_d_une_offre_valide_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "createOffre est désynchronisé de la table OFFRE : "
            . "'type' (NOT NULL) n'est jamais envoyé et 'reduction_pourcentage' n'existe pas."
        );
    }

    // ---------- Modification ----------

    public function test_modification_partielle_conserve_les_autres_champs(): void
    {
        $offre = $this->creerOffre();

        $this->putJson('/api/offres/' . $offre->id_offre, ['titre' => 'Nouveau titre'])
            ->assertStatus(200);

        $this->assertDatabaseHas('offre', [
            'id_offre' => $offre->id_offre,
            'titre' => 'Nouveau titre',
            'description' => '-20% sur les plats',
        ]);
    }

    public function test_modification_d_une_offre_inexistante_retourne_404(): void
    {
        $this->putJson('/api/offres/9999', ['titre' => 'X'])
            ->assertStatus(404);
    }

    // ---------- Suppression ----------

    public function test_suppression_d_une_offre(): void
    {
        $offre = $this->creerOffre();

        $this->deleteJson('/api/offres/' . $offre->id_offre)
            ->assertStatus(200)
            ->assertJson(['message' => 'Offre supprimée avec succès']);

        $this->assertDatabaseMissing('offre', ['id_offre' => $offre->id_offre]);
    }

    public function test_suppression_d_une_offre_inexistante_retourne_404(): void
    {
        $this->deleteJson('/api/offres/9999')->assertStatus(404);
    }

    // ---------- Offres actives ----------

    public function test_offres_actives_ne_retourne_que_les_offres_en_cours(): void
    {
        $this->creerOffre(['titre' => 'En cours']);
        $this->creerOffre([
            'titre' => 'Expirée',
            'date_debut' => now()->subDays(10)->toDateTimeString(),
            'date_fin' => now()->subDays(5)->toDateTimeString(),
        ]);
        $this->creerOffre([
            'titre' => 'Future',
            'date_debut' => now()->addDays(5)->toDateTimeString(),
            'date_fin' => now()->addDays(10)->toDateTimeString(),
        ]);

        $this->getJson('/api/offres/actives')
            ->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonPath('0.titre', 'En cours');
    }

    public function test_offres_actives_retourne_une_liste_vide_si_aucune_offre(): void
    {
        $this->getJson('/api/offres/actives')
            ->assertStatus(200)
            ->assertJsonCount(0);
    }
}