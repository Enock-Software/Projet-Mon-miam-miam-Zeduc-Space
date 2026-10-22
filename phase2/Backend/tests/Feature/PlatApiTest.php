<?php

namespace Tests\Feature;

use App\Http\Controllers\PlatController;
use App\Models\Plat;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PlatApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Table de test (SQLite en mémoire) : à adapter au CREATE TABLE du .sql
        Schema::create('plat', function (Blueprint $table) {
            $table->id('id_plat');
            $table->string('nom', 120);
            $table->text('description')->nullable();
            $table->decimal('prix', 10, 0);
            $table->string('categorie', 50)->nullable();
            $table->string('image')->nullable();
            $table->boolean('disponible')->default(true);
            $table->boolean('plat_du_jour')->default(false);
        });
    }

    private function creerPlat(array $surcharge = []): Plat
    {
        return Plat::create(array_merge([
            'nom' => 'Ndolé',
            'description' => 'Plat camerounais',
            'prix' => 2500,
            'categorie' => 'plat',
            'image' => 'ndole.jpg',
            'disponible' => 1,
            'plat_du_jour' => 0,
        ], $surcharge));
    }

    // ---------- CRUD ----------

    public function test_index_retourne_tous_les_plats(): void
    {
        $this->creerPlat(['nom' => 'A']);
        $this->creerPlat(['nom' => 'B']);

        $this->getJson('/api/plats')
            ->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_creation_d_un_plat(): void
    {
        $response = $this->postJson('/api/plats', [
            'nom' => 'Poulet DG',
            'description' => 'Poulet et plantains',
            'prix' => 3500,
            'categorie' => 'plat',
        ]);

        $response->assertStatus(201)->assertJsonPath('nom', 'Poulet DG');

        $this->assertDatabaseHas('plat', ['nom' => 'Poulet DG']);
    }

    public function test_creation_applique_les_valeurs_par_defaut(): void
    {
        $this->postJson('/api/plats', ['nom' => 'Riz', 'prix' => 1000])
            ->assertStatus(201);

        $this->assertDatabaseHas('plat', [
            'nom' => 'Riz',
            'disponible' => 1,
            'plat_du_jour' => 0,
        ]);
    }

    public function test_lecture_d_un_plat_existant(): void
    {
        $plat = $this->creerPlat();

        $this->getJson('/api/plats/' . $plat->id_plat)
            ->assertStatus(200)
            ->assertJsonPath('nom', 'Ndolé');
    }

    public function test_lecture_d_un_plat_inexistant_retourne_404(): void
    {
        $this->getJson('/api/plats/9999')
            ->assertStatus(404)
            ->assertJson(['message' => 'Plat non trouvé']);
    }

    public function test_modification_d_un_plat(): void
    {
        $plat = $this->creerPlat();

        $this->putJson('/api/plats/' . $plat->id_plat, [
            'nom' => 'Ndolé royal',
            'description' => 'Version améliorée',
            'prix' => 3000,
            'categorie' => 'plat',
            'image' => 'ndole.jpg',
            'disponible' => 1,
            'plat_du_jour' => 1,
        ])->assertStatus(200);

        $this->assertDatabaseHas('plat', [
            'id_plat' => $plat->id_plat,
            'nom' => 'Ndolé royal',
            'prix' => 3000,
        ]);
    }

    public function test_modification_d_un_plat_inexistant_retourne_404(): void
    {
        $this->putJson('/api/plats/9999', ['nom' => 'X', 'prix' => 100])
            ->assertStatus(404);
    }

    public function test_suppression_d_un_plat(): void
    {
        $plat = $this->creerPlat();

        $this->deleteJson('/api/plats/' . $plat->id_plat)
            ->assertStatus(200)
            ->assertJson(['message' => 'Plat supprimé avec succès']);

        $this->assertDatabaseMissing('plat', ['id_plat' => $plat->id_plat]);
    }

    public function test_suppression_d_un_plat_inexistant_retourne_404(): void
    {
        $this->deleteJson('/api/plats/9999')->assertStatus(404);
    }

    // ---------- Menu du jour ----------

    public function test_menu_du_jour_trie_et_filtre(): void
    {
        $this->creerPlat(['nom' => 'Banane']);
        $this->creerPlat(['nom' => 'Ananas']);
        $this->creerPlat(['nom' => 'Zebu', 'plat_du_jour' => 1]);
        $this->creerPlat(['nom' => 'Indispo', 'disponible' => 0]);

        $response = $this->getJson('/api/plats/menu-du-jour');

        $response->assertStatus(200)
            ->assertJsonCount(3)               // le plat indisponible est exclu
            ->assertJsonPath('0.nom', 'Zebu')  // plat du jour en premier
            ->assertJsonPath('1.nom', 'Ananas')
            ->assertJsonPath('2.nom', 'Banane');
    }

    // ---------- Méthode métier modifierPlat ----------

    public function test_modifier_plat_refuse_un_prix_nul_ou_negatif(): void
    {
        $plat = $this->creerPlat();

        $this->assertStringContainsString(
            'strictement supérieur à 0',
            PlatController::modifierPlat($plat->id_plat, ['prix' => 0])
        );
        $this->assertStringContainsString(
            'strictement supérieur à 0',
            PlatController::modifierPlat($plat->id_plat, ['prix' => -5])
        );
    }

    public function test_modifier_plat_inexistant(): void
    {
        $this->assertStringContainsString(
            "n'existe pas",
            PlatController::modifierPlat(9999, ['prix' => 100])
        );
    }

    public function test_modifier_plat_valide_conserve_les_champs_non_fournis(): void
    {
        $plat = $this->creerPlat();

        $this->assertTrue(PlatController::modifierPlat($plat->id_plat, ['prix' => 4000]));

        $this->assertDatabaseHas('plat', [
            'id_plat' => $plat->id_plat,
            'prix' => 4000,
            'nom' => 'Ndolé', // inchangé
        ]);
    }
}