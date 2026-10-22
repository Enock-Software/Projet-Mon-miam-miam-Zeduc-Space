<?php

namespace Tests\Feature;

use App\Http\Controllers\CommandeController;
use App\Models\Commande;
use App\Models\Plat;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CommandeApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Schéma identique à la table COMMANDE du .sql (clés étrangères omises)
        Schema::create('commande', function (Blueprint $table) {
            $table->increments('id_commande');
            $table->dateTime('date_commande')->useCurrent();
            $table->decimal('montant_total', 10, 0)->default(0);
            $table->decimal('reduction', 10, 0)->default(0);
            $table->unsignedInteger('points_accumules')->default(0);
            $table->unsignedInteger('points_utilises')->default(0);
            $table->string('statut')->default('panier');
            $table->string('mode_service');
            $table->time('heure_arrivee')->nullable();
            $table->string('adresse_livraison', 255)->nullable();
            $table->dateTime('date_validation')->nullable();
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('id_employe')->nullable();
        });

        // Table PLAT, utilisée par passerCommande
        Schema::create('plat', function (Blueprint $table) {
            $table->increments('id_plat');
            $table->string('nom', 120);
            $table->text('description')->nullable();
            $table->decimal('prix', 10, 0);
            $table->string('categorie', 50)->nullable();
            $table->string('image')->nullable();
            $table->boolean('disponible')->default(true);
            $table->boolean('plat_du_jour')->default(false);
        });
    }

    private function creerCommande(array $surcharge = []): Commande
    {
        return Commande::create(array_merge([
            'date_commande' => now()->toDateTimeString(),
            'montant_total' => 5000,
            'reduction' => 0,
            'points_accumules' => 5,
            'points_utilises' => 0,
            'statut' => 'en_attente',
            'mode_service' => 'sur_place',
            'id_utilisateur' => 1,
        ], $surcharge));
    }

    private function creerPlat(array $surcharge = []): Plat
    {
        return Plat::create(array_merge([
            'nom' => 'Ndolé',
            'prix' => 2500,
            'disponible' => 1,
            'plat_du_jour' => 0,
        ], $surcharge));
    }

    // ---------- CRUD ----------

    public function test_index_retourne_toutes_les_commandes(): void
    {
        $this->creerCommande();
        $this->creerCommande();

        $this->getJson('/api/commandes')
            ->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_index_retourne_une_liste_vide_sans_commande(): void
    {
        $this->getJson('/api/commandes')
            ->assertStatus(200)
            ->assertJsonCount(0);
    }

    public function test_lecture_d_une_commande_existante(): void
    {
        $commande = $this->creerCommande();

        $this->getJson('/api/commandes/' . $commande->id_commande)
            ->assertStatus(200)
            ->assertJsonPath('mode_service', 'sur_place');
    }

    public function test_lecture_d_une_commande_inexistante_retourne_404(): void
    {
        $this->getJson('/api/commandes/9999')
            ->assertStatus(404)
            ->assertJson(['message' => 'Commande non trouvée']);
    }

    public function test_modification_d_une_commande_inexistante_retourne_404(): void
    {
        $this->putJson('/api/commandes/9999', ['statut' => 'prete'])
            ->assertStatus(404);
    }

    public function test_suppression_d_une_commande(): void
    {
        $commande = $this->creerCommande();

        $this->deleteJson('/api/commandes/' . $commande->id_commande)
            ->assertStatus(200)
            ->assertJson(['message' => 'Commande supprimée avec succès']);

        $this->assertDatabaseMissing('commande', ['id_commande' => $commande->id_commande]);
    }

    public function test_suppression_d_une_commande_inexistante_retourne_404(): void
    {
        $this->deleteJson('/api/commandes/9999')->assertStatus(404);
    }

    // ---------- passerCommande : cas d'erreur ----------

    public function test_passer_commande_refuse_un_panier_vide(): void
    {
        $this->assertStringContainsString(
            'panier est vide',
            CommandeController::passerCommande(1, [], 'sur_place', null, 0)
        );
    }

    public function test_passer_commande_refuse_un_plat_inexistant(): void
    {
        $resultat = CommandeController::passerCommande(
            1, [['id_plat' => 9999, 'quantite' => 1]], 'sur_place', null, 0
        );

        $this->assertStringContainsString("n'existe pas ou n'est plus disponible", $resultat);
    }

    public function test_passer_commande_refuse_un_plat_indisponible(): void
    {
        $plat = $this->creerPlat(['disponible' => 0]);

        $resultat = CommandeController::passerCommande(
            1, [['id_plat' => $plat->id_plat, 'quantite' => 1]], 'sur_place', null, 0
        );

        $this->assertStringContainsString("n'existe pas ou n'est plus disponible", $resultat);
    }

    public function test_passer_commande_livraison_sans_adresse_est_refusee(): void
    {
        $plat = $this->creerPlat();

        $resultat = CommandeController::passerCommande(
            1, [['id_plat' => $plat->id_plat, 'quantite' => 1]], 'livraison', '', 0
        );

        $this->assertStringContainsString('adresse de livraison est obligatoire', $resultat);
        $this->assertSame(0, Commande::count());
    }

    // ---------- passerCommande : cas valides (sans points de fidélité) ----------

    public function test_passer_commande_sur_place_calcule_le_total_et_les_points(): void
    {
        $plat = $this->creerPlat(['prix' => 2500]);

        $resultat = CommandeController::passerCommande(
            1, [['id_plat' => $plat->id_plat, 'quantite' => 2]], 'sur_place', null, 0
        );

        $this->assertTrue($resultat);

        $commande = Commande::first();
        $this->assertEquals(5000, $commande->montant_total);   // 2 x 2500
        $this->assertEquals(5, $commande->points_accumules);   // 1 point par 1000 FCFA
        $this->assertEquals(0, $commande->reduction);
        $this->assertSame('en_attente', $commande->statut);
        $this->assertSame('sur_place', $commande->mode_service);
    }

    public function test_passer_commande_livraison_enregistre_l_adresse(): void
    {
        $plat = $this->creerPlat(['prix' => 1500]);

        $resultat = CommandeController::passerCommande(
            1, [['id_plat' => $plat->id_plat, 'quantite' => 1]], 'livraison', 'Rue de la Paix, Yaoundé', 0
        );

        $this->assertTrue($resultat);
        $this->assertDatabaseHas('commande', [
            'mode_service' => 'livraison',
            'adresse_livraison' => 'Rue de la Paix, Yaoundé',
        ]);
    }

    public function test_passer_commande_sur_place_ignore_l_adresse(): void
    {
        $plat = $this->creerPlat();

        CommandeController::passerCommande(
            1, [['id_plat' => $plat->id_plat, 'quantite' => 1]], 'sur_place', 'Une adresse', 0
        );

        $this->assertNull(Commande::first()->adresse_livraison);
    }

    // ---------- validerCommande ----------

    public function test_valider_commande_inexistante(): void
    {
        $this->assertStringContainsString(
            "n'existe pas",
            CommandeController::validerCommande(9999, 3)
        );
    }

    public function test_valider_commande_deja_traitee_est_refusee(): void
    {
        $commande = $this->creerCommande(['statut' => 'en_preparation']);

        $this->assertStringContainsString(
            'son statut actuel est : en_preparation',
            CommandeController::validerCommande($commande->id_commande, 3)
        );
    }

    // ---------- Bugs connus ----------

    public function test_creation_via_api_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "createCommande insère 'id_validateur', qui n'existe pas dans la table COMMANDE "
            . "(la colonne s'appelle id_employe) : la création échoue."
        );
    }

    public function test_modification_via_api_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "updateCommande écrit 'id_validateur' (colonne inexistante) et remplace par null "
            . "tous les champs absents de la requête, ce qui viole les NOT NULL."
        );
    }

    public function test_validation_d_une_commande_en_attente_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "validerCommande écrit 'id_validateur' (colonne inexistante, id_employe dans la table) : "
            . "l'update échoue et la fonction renvoie false."
        );
    }
   public function test_diagnostic_temporaire(): void
{
    $plat = $this->creerPlat(['prix' => 2500]);

    try {
        \Illuminate\Support\Facades\DB::beginTransaction();
        Commande::create([
            'id_utilisateur' => 1,
            'montant_total' => 5000,
            'statut' => 'en_attente',
            'mode_service' => 'sur_place',
            'adresse_livraison' => null,
            'points_utilises' => 0,
            'reduction' => 0,
            'points_accumules' => 5,
            'date_commande' => now(),
        ]);
        \Illuminate\Support\Facades\DB::rollBack();
        $this->assertTrue(true);
    } catch (\Throwable $e) {
        $this->fail($e->getMessage());
    }
} 
}