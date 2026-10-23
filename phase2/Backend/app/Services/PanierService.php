<?php

namespace App\Services;

use App\Models\Utilisateur;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PanierService
{
    public function articles(Utilisateur $utilisateur): array
    {
        $this->importerAncienPanierSession($utilisateur);

        return DB::table('panier')
            ->where('id_utilisateur', $utilisateur->id_utilisateur)
            ->get(['id_plat', 'quantite'])
            ->mapWithKeys(fn (object $article) => [
                (int) $article->id_plat => [
                    'id_plat' => (int) $article->id_plat,
                    'quantite' => (int) $article->quantite,
                ],
            ])
            ->all();
    }

    public function ajouter(Utilisateur $utilisateur, int $idPlat): int
    {
        $this->importerAncienPanierSession($utilisateur);

        return DB::transaction(function () use ($utilisateur, $idPlat) {
            $identifiants = [
                'id_utilisateur' => $utilisateur->id_utilisateur,
                'id_plat' => $idPlat,
            ];
            $articleExistant = DB::table('panier')
                ->where($identifiants)
                ->lockForUpdate()
                ->exists();

            if (! $articleExistant) {
                $ajoute = DB::table('panier')->insertOrIgnore($identifiants + ['quantite' => 1]);
                if ($ajoute === 0) {
                    $articleExistant = true;
                }
            }

            if ($articleExistant) {
                $misAJour = DB::table('panier')
                    ->where($identifiants)
                    ->where('quantite', '<', 99)
                    ->increment('quantite');

                if ($misAJour === 0) {
                    throw ValidationException::withMessages([
                        'panier' => 'La quantité maximale pour ce plat est de 99.',
                    ]);
                }
            }

            return (int) DB::table('panier')
                ->where('id_utilisateur', $utilisateur->id_utilisateur)
                ->sum('quantite');
        });
    }

    public function definirQuantite(Utilisateur $utilisateur, int $idPlat, int $quantite): bool
    {
        $requete = DB::table('panier')
            ->where('id_utilisateur', $utilisateur->id_utilisateur)
            ->where('id_plat', $idPlat);

        if (! $requete->exists()) {
            return false;
        }

        if ($quantite === 0) {
            $requete->delete();
        } else {
            $requete->update(['quantite' => $quantite]);
        }

        return true;
    }

    public function retirer(Utilisateur $utilisateur, int $idPlat): bool
    {
        return DB::table('panier')
            ->where('id_utilisateur', $utilisateur->id_utilisateur)
            ->where('id_plat', $idPlat)
            ->delete() > 0;
    }

    public function vider(Utilisateur $utilisateur): void
    {
        DB::table('panier')
            ->where('id_utilisateur', $utilisateur->id_utilisateur)
            ->delete();
    }

    private function importerAncienPanierSession(Utilisateur $utilisateur): void
    {
        $ancienPanier = session()->get('panier', []);
        if (! is_array($ancienPanier) || $ancienPanier === []) {
            return;
        }

        DB::transaction(function () use ($ancienPanier, $utilisateur) {
            foreach ($ancienPanier as $idPlat => $article) {
                if (! is_array($article)) {
                    continue;
                }
                $idPlat = filter_var($idPlat, FILTER_VALIDATE_INT);
                $quantite = filter_var($article['quantite'] ?? null, FILTER_VALIDATE_INT);
                if (! $idPlat || ! $quantite || $quantite < 1) {
                    continue;
                }
                if (! DB::table('plat')->where('id_plat', $idPlat)->exists()) {
                    continue;
                }

                $existant = DB::table('panier')
                    ->where('id_utilisateur', $utilisateur->id_utilisateur)
                    ->where('id_plat', $idPlat)
                    ->lockForUpdate()
                    ->first();

                if ($existant) {
                    DB::table('panier')
                        ->where('id_utilisateur', $utilisateur->id_utilisateur)
                        ->where('id_plat', $idPlat)
                        ->update(['quantite' => min(99, $existant->quantite + $quantite)]);
                } else {
                    DB::table('panier')->insert([
                        'id_utilisateur' => $utilisateur->id_utilisateur,
                        'id_plat' => $idPlat,
                        'quantite' => min(99, $quantite),
                    ]);
                }
            }
        });

        session()->forget('panier');
    }
}
