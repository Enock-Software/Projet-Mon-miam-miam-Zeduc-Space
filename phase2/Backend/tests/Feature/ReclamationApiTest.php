<?php

namespace Tests\Feature;

use App\Http\Controllers\ReclamationController;
use App\Models\Reclamation;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReclamationApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Schéma identique à la table RECLAMATION du .sql (clés étrangères omises)
        Schema::create('reclamation', function (Blueprint $table) {
            $table->increments('id_reclamation');
            $table->string('objet', 150);
            $table->text('description');
            $table->dateTime('date_reclamation')->useCurrent();
            $table->string('statut')->default('deposee');
            $table->text('reponse')->nullable();
            $table->dateTime('date_reponse')->nullable();
            $table->string('decision')->nullable();
            $table->dateTime('date_decision')->nullable();
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('id_commande')->nullable();
            $table->unsignedInteger('id_employe')->nullable();
            $table->unsignedInteger('id_gerant')->nullable();
        });
    }

    private function creerReclamation(array $surcharge = []): Reclamation
    {
        return Reclamation::create(array_merge([
            'objet' => 'Plat froid',
            'description' => 'Le plat est arrivé froid',
            'date_reclamation' => now()->toDateTimeString(),
            'statut' => 'deposee',
            'id_utilisateur' => 1,
        ], $surcharge));
    }

    // ---------- Lecture ----------

    public function test_index_retourne_toutes_les_reclamations(): void
    {
        $this->creerReclamation(['objet' => 'A']);
        $this->creerReclamation(['objet' => 'B']);

        $this->getJson('/api/reclamations')
            ->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_index_retourne_une_liste_vide_sans_reclamation(): void
    {
        $this->getJson('/api/reclamations')
            ->assertStatus(200)
            ->assertJsonCount(0);
    }

    public function test_lecture_d_une_reclamation_existante(): void
    {
        $reclamation = $this->creerReclamation();

        $this->getJson('/api/reclamations/' . $reclamation->id_reclamation)
            ->assertStatus(200)
            ->assertJsonPath('objet', 'Plat froid');
    }

    public function test_lecture_d_une_reclamation_inexistante_retourne_404(): void
    {
        $this->getJson('/api/reclamations/9999')
            ->assertStatus(404)
            ->assertJson(['message' => 'Réclamation non trouvée']);
    }

    // ---------- Modification ----------

    public function test_modification_partielle_conserve_les_autres_champs(): void
    {
        $reclamation = $this->creerReclamation();

        $this->putJson('/api/reclamations/' . $reclamation->id_reclamation, ['objet' => 'Nouvel objet'])
            ->assertStatus(200);

        $this->assertDatabaseHas('reclamation', [
            'id_reclamation' => $reclamation->id_reclamation,
            'objet' => 'Nouvel objet',
            'description' => 'Le plat est arrivé froid',
        ]);
    }

    public function test_modification_d_une_reclamation_inexistante_retourne_404(): void
    {
        $this->putJson('/api/reclamations/9999', ['objet' => 'X'])
            ->assertStatus(404);
    }

    // ---------- Suppression ----------

    public function test_suppression_d_une_reclamation(): void
    {
        $reclamation = $this->creerReclamation();

        $this->deleteJson('/api/reclamations/' . $reclamation->id_reclamation)
            ->assertStatus(200)
            ->assertJson(['message' => 'Réclamation supprimée avec succès']);

        $this->assertDatabaseMissing('reclamation', ['id_reclamation' => $reclamation->id_reclamation]);
    }

    public function test_suppression_d_une_reclamation_inexistante_retourne_404(): void
    {
        $this->deleteJson('/api/reclamations/9999')->assertStatus(404);
    }

    // ---------- Méthodes métier ----------

    public function test_deposer_reclamation_enregistre_la_reclamation(): void
    {
        $resultat = ReclamationController::deposerReclamation(5, null, 'Retard', 'Livraison en retard');

        $this->assertTrue($resultat);
        $this->assertDatabaseHas('reclamation', [
            'objet' => 'Retard',
            'description' => 'Livraison en retard',
            'id_utilisateur' => 5,
        ]);
    }

    public function test_repondre_reclamation_enregistre_la_reponse(): void
    {
        $reclamation = $this->creerReclamation();

        $resultat = ReclamationController::repondreReclamation($reclamation->id_reclamation, 8, 'Nous sommes désolés');

        $this->assertTrue($resultat);
        $this->assertDatabaseHas('reclamation', [
            'id_reclamation' => $reclamation->id_reclamation,
            'id_employe' => 8,
            'reponse' => 'Nous sommes désolés',
        ]);
    }

    public function test_repondre_reclamation_inexistante(): void
    {
        $this->assertStringContainsString(
            'introuvable',
            ReclamationController::repondreReclamation(9999, 8, 'Réponse')
        );
    }

    public function test_arbitrer_refuse_une_decision_invalide(): void
    {
        $reclamation = $this->creerReclamation();

        $this->assertStringContainsString(
            "doit être 'resolue' ou 'rejetee'",
            ReclamationController::arbitrerReclamation($reclamation->id_reclamation, 3, 'inconnue')
        );
    }

    public function test_arbitrer_reclamation_inexistante(): void
    {
        $this->assertStringContainsString(
            'introuvable',
            ReclamationController::arbitrerReclamation(9999, 3, 'rejetee')
        );
    }

    public function test_laisser_commentaire_refuse_une_note_trop_basse(): void
    {
        $this->assertStringContainsString(
            'entre 1 et 5',
            ReclamationController::laisserCommentaire(1, 0, 'Nul')
        );
    }

    public function test_laisser_commentaire_refuse_une_note_trop_haute(): void
    {
        $this->assertStringContainsString(
            'entre 1 et 5',
            ReclamationController::laisserCommentaire(1, 6, 'Génial')
        );
    }

    // ---------- Bugs connus ----------

    public function test_creation_via_api_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "createReclamation insère 'id_arbitre', qui n'existe pas dans la table "
            . "RECLAMATION (la colonne s'appelle id_gerant) : la création échoue."
        );
    }

    public function test_arbitrage_et_statuts_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "arbitrerReclamation écrit 'id_arbitre' (colonne inexistante) et la décision 'resolue' "
            . "(l'ENUM n'accepte que validee/rejetee). Les statuts 'en_attente' et 'en_cours' "
            . "n'existent pas non plus dans l'ENUM statut."
        );
    }
}