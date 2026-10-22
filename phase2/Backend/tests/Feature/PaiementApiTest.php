<?php

namespace Tests\Feature;

use App\Http\Controllers\PaiementController;
use App\Models\Paiement;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PaiementApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Schéma identique à la table PAIEMENT du .sql
        // (la clé étrangère vers COMMANDE est omise : SQLite de test)
        Schema::create('paiement', function (Blueprint $table) {
            $table->increments('id_paiement');
            $table->decimal('montant', 10, 0);
            $table->string('mode_paiement'); // ENUM('carte_bancaire','mobile_money','autre')
            $table->string('statut')->default('en_attente');
            $table->dateTime('date_paiement')->useCurrent();
            $table->string('reference', 100)->nullable();
            $table->unsignedInteger('id_commande')->unique();
        });
    }

    private function creerPaiement(array $surcharge = []): Paiement
    {
        return Paiement::create(array_merge([
            'montant' => 5000,
            'mode_paiement' => 'mobile_money',
            'statut' => 'valide',
            'date_paiement' => now()->toDateTimeString(),
            'reference' => 'REF-001',
            'id_commande' => 1,
        ], $surcharge));
    }

    // ---------- Lecture ----------

    public function test_index_retourne_tous_les_paiements(): void
    {
        $this->creerPaiement(['id_commande' => 1]);
        $this->creerPaiement(['id_commande' => 2]);

        $this->getJson('/api/paiements')
            ->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_index_retourne_une_liste_vide_sans_paiement(): void
    {
        $this->getJson('/api/paiements')
            ->assertStatus(200)
            ->assertJsonCount(0);
    }

    public function test_lecture_d_un_paiement_existant(): void
    {
        $paiement = $this->creerPaiement();

        $this->getJson('/api/paiements/' . $paiement->id_paiement)
            ->assertStatus(200)
            ->assertJsonPath('reference', 'REF-001');
    }

    public function test_lecture_d_un_paiement_inexistant_retourne_404(): void
    {
        $this->getJson('/api/paiements/9999')
            ->assertStatus(404)
            ->assertJson(['message' => 'Paiement non trouvé']);
    }

    // ---------- Création ----------

    public function test_creation_d_un_paiement_avec_statut_valide(): void
    {
        $this->postJson('/api/paiements', [
            'montant' => 3000,
            'mode_paiement' => 'carte_bancaire',
            'statut' => 'valide',
            'reference' => 'REF-XYZ',
            'id_commande' => 7,
        ])->assertStatus(201);

        $this->assertDatabaseHas('paiement', [
            'reference' => 'REF-XYZ',
            'id_commande' => 7,
            'statut' => 'valide',
        ]);
    }

    // Bug connu : le statut par défaut 'paye' n'existe pas dans l'ENUM de la table
    public function test_statut_par_defaut_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "Le contrôleur utilise le statut 'paye' par défaut, mais la table PAIEMENT "
            . "n'accepte que : en_attente, valide, echoue, solde_insuffisant."
        );
    }

    // ---------- Modification ----------

    public function test_modification_partielle_conserve_les_autres_champs(): void
    {
        $paiement = $this->creerPaiement();

        $this->putJson('/api/paiements/' . $paiement->id_paiement, ['statut' => 'echoue'])
            ->assertStatus(200);

        $this->assertDatabaseHas('paiement', [
            'id_paiement' => $paiement->id_paiement,
            'statut' => 'echoue',
            'montant' => 5000,
            'reference' => 'REF-001',
        ]);
    }

    public function test_modification_d_un_paiement_inexistant_retourne_404(): void
    {
        $this->putJson('/api/paiements/9999', ['statut' => 'valide'])
            ->assertStatus(404);
    }

    // ---------- Suppression ----------

    public function test_suppression_d_un_paiement(): void
    {
        $paiement = $this->creerPaiement();

        $this->deleteJson('/api/paiements/' . $paiement->id_paiement)
            ->assertStatus(200)
            ->assertJson(['message' => 'Paiement supprimé avec succès']);

        $this->assertDatabaseMissing('paiement', ['id_paiement' => $paiement->id_paiement]);
    }

    public function test_suppression_d_un_paiement_inexistant_retourne_404(): void
    {
        $this->deleteJson('/api/paiements/9999')->assertStatus(404);
    }

    // ---------- Méthode métier effectuerPaiement (cas sans accès à COMMANDE) ----------

    public function test_effectuer_paiement_refuse_un_montant_nul(): void
    {
        $this->assertStringContainsString(
            'supérieur à 0',
            PaiementController::effectuerPaiement(1, 0, 'mobile_money')
        );
    }

    public function test_effectuer_paiement_refuse_un_montant_negatif(): void
    {
        $this->assertStringContainsString(
            'supérieur à 0',
            PaiementController::effectuerPaiement(1, -500, 'carte_bancaire')
        );
    }
}