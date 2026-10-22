<?php

namespace Tests\Feature;

use Tests\TestCase;

class CommentaireValidationTest extends TestCase
{
    private function donneesValides(array $surcharge = []): array
    {
        return array_merge([
            'id_utilisateur' => 1,
            'id_plat' => 1,
            'note' => 4,
            'contenu' => 'Très bon plat',
        ], $surcharge);
    }

    public function test_creation_sans_id_utilisateur_retourne_422(): void
    {
        $data = $this->donneesValides();
        unset($data['id_utilisateur']);

        $this->postJson('/api/commentaires', $data)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['id_utilisateur']);
    }

    public function test_creation_sans_id_plat_retourne_422(): void
    {
        $data = $this->donneesValides();
        unset($data['id_plat']);

        $this->postJson('/api/commentaires', $data)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['id_plat']);
    }

    public function test_creation_sans_note_retourne_422(): void
    {
        $data = $this->donneesValides();
        unset($data['note']);

        $this->postJson('/api/commentaires', $data)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['note']);
    }

    public function test_note_trop_basse_retourne_422(): void
    {
        $this->postJson('/api/commentaires', $this->donneesValides(['note' => 0]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['note']);
    }

    public function test_note_trop_haute_retourne_422(): void
    {
        $this->postJson('/api/commentaires', $this->donneesValides(['note' => 6]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['note']);
    }

    public function test_note_non_entiere_retourne_422(): void
    {
        $this->postJson('/api/commentaires', $this->donneesValides(['note' => 'abc']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['note']);
    }

    public function test_contenu_non_texte_retourne_422(): void
    {
        $this->postJson('/api/commentaires', $this->donneesValides(['contenu' => ['x']]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['contenu']);
    }

    // Bug connu : le contrôleur utilise id_plat / id_utilisateur, absents de la table COMMENTAIRE
    public function test_creation_valide_et_moyenne_BUG_CONNU(): void
    {
        $this->markTestIncomplete(
            "CommentaireController est désynchronisé de la table COMMENTAIRE : "
            . "id_plat et id_utilisateur n'existent pas, id_commande (NOT NULL) n'est jamais envoyé."
        );
    }
}