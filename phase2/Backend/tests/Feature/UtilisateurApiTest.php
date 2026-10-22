<?php

namespace Tests\Feature;

use App\Http\Controllers\UtilisateurController;
use App\Models\Utilisateur;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UtilisateurApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Schéma identique à la table UTILISATEUR du .sql (clé étrangère omise)
        Schema::create('utilisateur', function (Blueprint $table) {
            $table->increments('id_utilisateur');
            $table->string('nom', 100);
            $table->string('email', 150)->unique();
            $table->string('mot_de_passe', 255);
            $table->string('telephone', 20)->nullable();
            $table->string('role')->default('etudiant');
            $table->string('statut_compte')->default('actif');
            $table->dateTime('date_inscription')->useCurrent();
            $table->string('localisation', 255)->nullable();
            $table->unsignedInteger('points_fidelite')->default(0);
            $table->string('code_parrainage', 20)->nullable()->unique();
            $table->unsignedInteger('id_parrain')->nullable();
            $table->dateTime('date_parrainage')->nullable();
            $table->boolean('recompense_obtenue')->default(false);
        });
    }

    private function creerUtilisateur(array $surcharge = []): Utilisateur
    {
        return Utilisateur::create(array_merge([
            'nom' => 'Awa Ndiaye',
            'email' => 'awa@exemple.com',
            'mot_de_passe' => Hash::make('secret123'),
            'telephone' => '690000000',
            'role' => 'etudiant',
            'statut_compte' => 'actif',
            'date_inscription' => now()->toDateTimeString(),
            'points_fidelite' => 0,
        ], $surcharge));
    }

    private function donneesCompletes(array $surcharge = []): array
    {
        return array_merge([
            'nom' => 'Paul Biya Jr',
            'email' => 'paul@exemple.com',
            'mot_de_passe' => 'motdepasse1',
            'telephone' => '699999999',
            'role' => 'etudiant',
            'statut_compte' => 'actif',
            'date_inscription' => '2026-10-01 10:00:00',
            'localisation' => 'Yaoundé',
            'points_fidelite' => 0,
            'code_parrainage' => 'ABC1D2',
        ], $surcharge);
    }

    // ---------- CRUD ----------

    public function test_creation_d_un_utilisateur_complet(): void
    {
        $this->postJson('/api/utilisateurs/register', $this->donneesCompletes())
            ->assertStatus(201)
            ->assertJsonPath('email', 'paul@exemple.com')
            ->assertJsonMissingPath('mot_de_passe');

        $this->assertDatabaseHas('utilisateur', ['email' => 'paul@exemple.com']);
    }

    public function test_le_mot_de_passe_est_stocke_hache(): void
    {
        $this->postJson('/api/utilisateurs/register', $this->donneesCompletes());

        $user = Utilisateur::where('email', 'paul@exemple.com')->first();

        $this->assertNotSame('motdepasse1', $user->mot_de_passe);
        $this->assertTrue(Hash::check('motdepasse1', $user->mot_de_passe));
    }

    public function test_lecture_d_un_utilisateur_existant_sans_mot_de_passe(): void
    {
        $user = $this->creerUtilisateur();

        $this->getJson('/api/utilisateurs/' . $user->id_utilisateur)
            ->assertStatus(200)
            ->assertJsonPath('email', 'awa@exemple.com')
            ->assertJsonMissingPath('mot_de_passe');
    }

    public function test_modification_complete_d_un_utilisateur(): void
    {
        $user = $this->creerUtilisateur();

        $this->putJson('/api/utilisateurs/' . $user->id_utilisateur, [
            'nom' => 'Awa Diop',
            'email' => 'awa@exemple.com',
            'telephone' => '677777777',
            'role' => 'etudiant',
            'statut_compte' => 'actif',
            'date_inscription' => '2026-10-01 10:00:00',
            'localisation' => 'Douala',
            'points_fidelite' => 3,
            'code_parrainage' => 'XYZ9K8',
        ])->assertStatus(200);

        $this->assertDatabaseHas('utilisateur', [
            'id_utilisateur' => $user->id_utilisateur,
            'nom' => 'Awa Diop',
            'localisation' => 'Douala',
        ]);
    }

    public function test_modification_sans_mot_de_passe_conserve_l_ancien(): void
    {
        $user = $this->creerUtilisateur();
        $ancienHash = $user->mot_de_passe;

        $this->putJson('/api/utilisateurs/' . $user->id_utilisateur, [
            'nom' => 'Awa Diop',
            'email' => 'awa@exemple.com',
            'role' => 'etudiant',
            'statut_compte' => 'actif',
            'date_inscription' => '2026-10-01 10:00:00',
            'points_fidelite' => 0,
        ])->assertStatus(200);

        $this->assertSame($ancienHash, Utilisateur::find($user->id_utilisateur)->mot_de_passe);
    }

    public function test_modification_avec_mot_de_passe_le_re_hache(): void
    {
        $user = $this->creerUtilisateur();

        $this->putJson('/api/utilisateurs/' . $user->id_utilisateur, [
            'nom' => 'Awa Diop',
            'email' => 'awa@exemple.com',
            'role' => 'etudiant',
            'statut_compte' => 'actif',
            'date_inscription' => '2026-10-01 10:00:00',
            'points_fidelite' => 0,
            'mot_de_passe' => 'nouveau-mdp',
        ])->assertStatus(200);

        $this->assertTrue(
            Hash::check('nouveau-mdp', Utilisateur::find($user->id_utilisateur)->mot_de_passe)
        );
    }

    public function test_modification_d_un_utilisateur_inexistant_retourne_404(): void
    {
        $this->putJson('/api/utilisateurs/9999', ['nom' => 'X'])
            ->assertStatus(404)
            ->assertJson(['message' => 'Utilisateur non trouvé']);
    }

    public function test_suppression_d_un_utilisateur(): void
    {
        $user = $this->creerUtilisateur();

        $this->deleteJson('/api/utilisateurs/' . $user->id_utilisateur)
            ->assertStatus(200)
            ->assertJson(['message' => 'Utilisateur supprimé avec succès']);

        $this->assertDatabaseMissing('utilisateur', ['id_utilisateur' => $user->id_utilisateur]);
    }

    public function test_suppression_d_un_utilisateur_inexistant_retourne_404(): void
    {
        $this->deleteJson('/api/utilisateurs/9999')->assertStatus(404);
    }

    // ---------- login ----------

    public function test_login_avec_bons_identifiants(): void
    {
        $this->creerUtilisateur();

        $resultat = UtilisateurController::login('awa@exemple.com', 'secret123');

        $this->assertIsArray($resultat);
        $this->assertSame('awa@exemple.com', $resultat['email']);
        $this->assertArrayNotHasKey('mot_de_passe', $resultat);
    }

    public function test_login_avec_mauvais_mot_de_passe(): void
    {
        $this->creerUtilisateur();

        $this->assertFalse(UtilisateurController::login('awa@exemple.com', 'mauvais'));
    }

    public function test_login_avec_email_inconnu(): void
    {
        $this->assertFalse(UtilisateurController::login('inconnu@exemple.com', 'secret123'));
    }

    // ---------- registration ----------

    public function test_inscription_etudiant_genere_un_code_de_parrainage(): void
    {
        $resultat = UtilisateurController::registration(
            'Jean', 'Mballa', 'jean@exemple.com', '655555555', 'motdepasse', 'etudiant'
        );

        $this->assertTrue($resultat);

        $user = Utilisateur::where('email', 'jean@exemple.com')->first();
        $this->assertSame('Jean Mballa', $user->nom);
        $this->assertSame('actif', $user->statut_compte);
        $this->assertEquals(0, $user->points_fidelite);
        $this->assertMatchesRegularExpression('/^[A-Z]{3}[0-9][A-Z][0-9]$/', $user->code_parrainage);
        $this->assertTrue(Hash::check('motdepasse', $user->mot_de_passe));
    }

    public function test_inscription_employe_n_a_pas_de_code_de_parrainage(): void
    {
        UtilisateurController::registration(
            'Marie', 'Kamga', 'marie@exemple.com', '644444444', 'motdepasse', 'employe'
        );

        $this->assertNull(Utilisateur::where('email', 'marie@exemple.com')->first()->code_parrainage);
    }

    public function test_inscription_refuse_un_email_deja_utilise(): void
    {
        $this->creerUtilisateur(['email' => 'doublon@exemple.com']);

        $resultat = UtilisateurController::registration(
            'Jean', 'Mballa', 'doublon@exemple.com', '655555555', 'motdepasse', 'etudiant'
        );

        $this->assertStringContainsString('déjà associé', $resultat);
        $this->assertSame(1, Utilisateur::count());
    }

    // ---------- Google ----------

    public function test_google_cree_un_nouvel_utilisateur(): void
    {
        $resultat = UtilisateurController::googleRegistrationOrLogin('g@exemple.com', 'Gaston', 'etudiant');

        $this->assertIsArray($resultat);
        $this->assertSame('g@exemple.com', $resultat['email']);
        $this->assertDatabaseHas('utilisateur', ['email' => 'g@exemple.com']);
    }

    public function test_google_reconnecte_un_utilisateur_existant_sans_doublon(): void
    {
        $this->creerUtilisateur(['email' => 'g@exemple.com']);

        $resultat = UtilisateurController::googleRegistrationOrLogin('g@exemple.com', 'Gaston', 'etudiant');

        $this->assertIsArray($resultat);
        $this->assertSame(1, Utilisateur::count());
    }

    // ---------- gererCompteEmploye ----------

    public function test_gerer_compte_refuse_un_role_non_autorise(): void
    {
        $this->assertStringContainsString(
            'Accès refusé',
            UtilisateurController::gererCompteEmploye('employe', 'creer', null, ['email' => 'x@x.com'])
        );
    }

    public function test_gerer_compte_le_gerant_cree_un_employe(): void
    {
        $resultat = UtilisateurController::gererCompteEmploye('gerant', 'creer', null, [
            'nom' => 'Luc Eto',
            'email' => 'luc@exemple.com',
            'mot_de_passe' => 'abcdef',
            'telephone' => '633333333',
        ]);

        $this->assertTrue($resultat);
        $this->assertDatabaseHas('utilisateur', [
            'email' => 'luc@exemple.com',
            'role' => 'employe',
            'statut_compte' => 'actif',
        ]);
    }

    public function test_gerer_compte_refuse_la_creation_d_un_etudiant(): void
    {
        $resultat = UtilisateurController::gererCompteEmploye('gerant', 'creer', null, [
            'email' => 'e@exemple.com',
            'role' => 'etudiant',
        ]);

        $this->assertStringContainsString('étudiant', $resultat);
        $this->assertSame(0, Utilisateur::count());
    }

    public function test_gerer_compte_refuse_un_email_deja_utilise(): void
    {
        $this->creerUtilisateur(['email' => 'luc@exemple.com']);

        $resultat = UtilisateurController::gererCompteEmploye('gerant', 'creer', null, [
            'email' => 'luc@exemple.com',
        ]);

        $this->assertStringContainsString('déjà associé', $resultat);
    }

    public function test_gerer_compte_modifier_conserve_les_champs_non_fournis(): void
    {
        $user = $this->creerUtilisateur();

        $resultat = UtilisateurController::gererCompteEmploye(
            'gerant', 'modifier', $user->id_utilisateur, ['telephone' => '600000000']
        );

        $this->assertTrue($resultat);
        $this->assertDatabaseHas('utilisateur', [
            'id_utilisateur' => $user->id_utilisateur,
            'telephone' => '600000000',
            'nom' => 'Awa Ndiaye',
        ]);
    }

    public function test_gerer_compte_modifier_sans_id(): void
    {
        $this->assertStringContainsString(
            'ID utilisateur manquant',
            UtilisateurController::gererCompteEmploye('gerant', 'modifier')
        );
    }

    public function test_gerer_compte_modifier_utilisateur_introuvable(): void
    {
        $this->assertStringContainsString(
            'introuvable',
            UtilisateurController::gererCompteEmploye('gerant', 'modifier', 9999)
        );
    }

    public function test_gerer_compte_desactiver(): void
    {
        $user = $this->creerUtilisateur();

        $this->assertTrue(
            UtilisateurController::gererCompteEmploye('gerant', 'desactiver', $user->id_utilisateur)
        );
        $this->assertDatabaseHas('utilisateur', [
            'id_utilisateur' => $user->id_utilisateur,
            'statut_compte' => 'inactif',
        ]);
    }

    public function test_gerer_compte_action_inconnue(): void
    {
        $this->assertStringContainsString(
            'Action non reconnue',
            UtilisateurController::gererCompteEmploye('gerant', 'supprimer')
        );
    }

    // ---------- verifierConsentementCookie (cas d'erreur) ----------

    public function test_consentement_cookie_utilisateur_introuvable(): void
    {
        $this->assertStringContainsString(
            'introuvable',
            UtilisateurController::verifierConsentementCookie(9999, true)
        );
    }

    // ---------- Bugs connus ----------

    public function test_creation_minimale_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "createUser envoie null pour les champs absents (role, statut_compte, date_inscription, "
            . "points_fidelite) : ils sont NOT NULL dans la table, un POST incomplet échoue. Aucune validation."
        );
    }

    public function test_lecture_inexistante_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "readUser renvoie find() brut : un ID inexistant donne 200 avec un corps vide au lieu de 404."
        );
    }

    public function test_modification_partielle_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "updateUser envoie null pour les champs absents : un PUT partiel viole les NOT NULL (nom, email)."
        );
    }

    public function test_role_administrateur_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "gererCompteEmploye teste le rôle 'admin', mais l'ENUM de la table contient 'administrateur' : "
            . "un administrateur est refusé."
        );
    }

    public function test_consentement_cookie_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "verifierConsentementCookie écrit la colonne 'consentement_cookie', absente de la table "
            . "UTILISATEUR (elle existe dans CONSENTEMENT_COOKIE)."
        );
    }

    public function test_relation_commandes_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "La relation commandes() utilise la clé 'utilisateur_id' au lieu de 'id_utilisateur'."
        );
    }
}