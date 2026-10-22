<?php

namespace Tests\Feature;

use App\Models\Commentaire;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CommentaireApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Schéma identique à la table COMMENTAIRE du .sql (clé étrangère omise)
        Schema::create('commentaire', function (Blueprint $table) {
            $table->increments('id_commentaire');
            $table->text('contenu');
            $table->unsignedTinyInteger('note')->nullable();
            $table->dateTime('date_commentaire')->useCurrent();
            $table->unsignedInteger('id_commande')->unique();
        });
    }

    private function creerCommentaire(array $surcharge = []): Commentaire
    {
        static $compteur = 0;
        $compteur++;

        return Commentaire::create(array_merge([
            'contenu' => 'Très bon plat',
            'note' => 4,
            'date_commentaire' => now()->toDateTimeString(),
            'id_commande' => $compteur,
        ], $surcharge));
    }

    // ---------- Lecture ----------

    public function test_index_retourne_tous_les_commentaires(): void
    {
        $this->creerCommentaire();
        $this->creerCommentaire();

        $this->getJson('/api/commentaires')
            ->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_index_retourne_une_liste_vide_sans_commentaire(): void
    {
        $this->getJson('/api/commentaires')
            ->assertStatus(200)
            ->assertJsonCount(0);
    }

    public function test_lecture_d_un_commentaire_existant(): void
    {
        $commentaire = $this->creerCommentaire(['contenu' => 'Délicieux']);

        $this->getJson('/api/commentaires/' . $commentaire->id_commentaire)
            ->assertStatus(200)
            ->assertJsonPath('contenu', 'Délicieux');
    }

    public function test_lecture_d_un_commentaire_inexistant_retourne_404(): void
    {
        $this->getJson('/api/commentaires/9999')
            ->assertStatus(404)
            ->assertJson(['message' => 'Commentaire non trouvé']);
    }

    // ---------- Modification ----------

    public function test_modification_de_la_note_conserve_le_contenu(): void
    {
        $commentaire = $this->creerCommentaire(['contenu' => 'Bon', 'note' => 3]);

        $this->putJson('/api/commentaires/' . $commentaire->id_commentaire, ['note' => 5])
            ->assertStatus(200);

        $this->assertDatabaseHas('commentaire', [
            'id_commentaire' => $commentaire->id_commentaire,
            'note' => 5,
            'contenu' => 'Bon',
        ]);
    }

    public function test_modification_du_contenu_conserve_la_note(): void
    {
        $commentaire = $this->creerCommentaire(['contenu' => 'Bon', 'note' => 3]);

        $this->putJson('/api/commentaires/' . $commentaire->id_commentaire, ['contenu' => 'Excellent'])
            ->assertStatus(200);

        $this->assertDatabaseHas('commentaire', [
            'id_commentaire' => $commentaire->id_commentaire,
            'note' => 3,
            'contenu' => 'Excellent',
        ]);
    }

    public function test_modification_d_un_commentaire_inexistant_retourne_404(): void
    {
        $this->putJson('/api/commentaires/9999', ['note' => 5])
            ->assertStatus(404);
    }

    // ---------- Suppression ----------

    public function test_suppression_d_un_commentaire(): void
    {
        $commentaire = $this->creerCommentaire();

        $this->deleteJson('/api/commentaires/' . $commentaire->id_commentaire)
            ->assertStatus(200)
            ->assertJson(['message' => 'Commentaire supprimé avec succès']);

        $this->assertDatabaseMissing('commentaire', ['id_commentaire' => $commentaire->id_commentaire]);
    }

    public function test_suppression_d_un_commentaire_inexistant_retourne_404(): void
    {
        $this->deleteJson('/api/commentaires/9999')->assertStatus(404);
    }

    // ---------- Bugs connus ----------

    public function test_creation_via_api_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "createCommentaire n'envoie pas 'id_commande' (NOT NULL, UNIQUE) : la création échoue. "
            . "id_plat et id_utilisateur sont ignorés car absents de la table et de \$fillable."
        );
    }

    public function test_commentaires_par_plat_et_moyenne_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "getCommentairesParPlat et getNoteMoyennePlat filtrent sur 'id_plat', colonne absente "
            . "de la table COMMENTAIRE : il faudrait passer par CONTENIR (commande <-> plat)."
        );
    }
}