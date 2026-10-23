<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Plat;
use App\Models\Utilisateur;
use App\Services\PanierService;
use Illuminate\Support\Facades\DB;

class CommandeController extends Controller
{
    // ==========================================
    // 1. FONCTIONS MÉTIERS SPÉCIFIQUES
    // ==========================================

    // Fonction pour passer une commande
    public static function passerCommande($id_utilisateur, $panier, $mode_service, $adresse, $points_utilises, $mode_paiement = 'normal')
    {
        try {
            if (empty($panier)) {
                return "Erreur : Le panier est vide.";
            }

            $montantTotalCalculé = 0;

            // Vérification des plats et calcul du montant
            foreach ($panier as $item) {
                $id_plat = $item['id_plat'];
                $quantite = $item['quantite'];

                $plat = Plat::where('id_plat', $id_plat)->where('disponible', 1)->first();

                if (!$plat) {
                    return "Erreur : Le plat avec l'ID $id_plat n'existe pas ou n'est plus disponible.";
                }

                $montantTotalCalculé += $plat->prix * $quantite;
            }

            if ($mode_service === 'livraison' && empty($adresse)) {
                return "Erreur : L'adresse de livraison est obligatoire pour un service de livraison.";
            }

            $reduction = 0;

            // Gestion des points de fidélité utilisés
            if ($points_utilises > 0) {
                $user = Utilisateur::find($id_utilisateur);

                if (!$user || $user->points_fidelite < $points_utilises) {
                    return "Erreur : Solde de points de fidélité insuffisant.";
                }

                $valeurPointEnFCFA = 100; 
                $reduction = $points_utilises * $valeurPointEnFCFA;

                if ($reduction > $montantTotalCalculé) {
                    $reduction = $montantTotalCalculé;
                }

                $montantTotalCalculé -= $reduction;
            }

            if ($montantTotalCalculé < 0) {
                $montantTotalCalculé = 0;
            }

            // Calcul des points accumulés (1 point par tranche de 1000 FCFA)
            $pointsAcquis = floor($montantTotalCalculé / 1000);

            // Utilisation d'une transaction pour sécuriser toutes les opérations en BDD
            DB::beginTransaction();

            // Création de la commande
            $commande = Commande::create([
                'id_utilisateur' => $id_utilisateur,
                'montant_total' => $montantTotalCalculé,
                'statut' => 'en_attente',
                'mode_service' => $mode_service,
                'adresse_livraison' => ($mode_service === 'livraison') ? $adresse : null,
                'points_utilises' => $points_utilises,
                'reduction' => $reduction,
                'points_accumules' => $pointsAcquis,
                'date_commande' => now()
            ]);

            // Mise à jour des points de l'utilisateur
            if ($points_utilises > 0) {
                Utilisateur::where('id_utilisateur', $id_utilisateur)->decrement('points_fidelite', $points_utilises);
            }

            if ($pointsAcquis > 0) {
                Utilisateur::where('id_utilisateur', $id_utilisateur)->increment('points_fidelite', $pointsAcquis);
            }

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }

    // Validation d'une commande par un employé / validateur
    public static function validerCommande($id_commande, $id_employe)
    {
        try {
            $commande = Commande::find($id_commande);

            if (!$commande) {
                return "Erreur : Cette commande n'existe pas dans la base de données.";
            }

            if ($commande->statut !== 'en_attente') {
                return "Erreur : La commande ne peut pas être validée car son statut actuel est : " . $commande->statut;
            }

            $success = $commande->update([
                'statut' => 'en_preparation',
                'id_validateur' => $id_employe,
                'date_validation' => now()
            ]);

            return $success ? true : "Erreur lors de la validation de la commande.";

        } catch (\Exception $e) {
            return false;
        }
    }

    //Fonction pour ajouter un plat dans une commande
<<<<<<< HEAD
    public function ajouterPlat(Request $request, PanierService $panierService)
    {
        $utilisateur = Utilisateur::find(session('user_id'));
        if (! $utilisateur) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Veuillez vous connecter pour ajouter un plat au panier.'], 401);
            }

            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter pour ajouter un plat au panier.');
        }

        $donnees = $request->validate([
            'plat_id' => 'required|integer',
        ]);

        $plat = Plat::where('id_plat', $donnees['plat_id'])
            ->where('disponible', 1)
            ->firstOrFail();
        $nombreArticles = $panierService->ajouter($utilisateur, (int) $plat->id_plat);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $plat->nom.' ajouté au panier.',
                'nombre_articles' => $nombreArticles,
            ]);
        }

        return back()->with('success', $plat->nom.' ajouté au panier avec succès !');
=======
    public function ajouterPlat(Request $request)
    {
        // Validation de l'ID du plat envoyé
        $request->validate([
            'plat_id' => 'required|integer',
        ]);

        // Exemple de logique :enregistrer le plat dans la session panier
        $panier = session()->get('panier', []);
        $platId = $request->input('plat_id');
        //On récupère le plat pour avoir son nom exacte
        $plat = Plat::find($platId); 
        $nomPlat = $plat ? $plat->nom : 'le plat';

        if (isset($panier[$platId])) {
            $panier[$platId]['quantite']++;
        } else {
            $panier[$platId] = [
                'id' => $platId,
                'nom' => $nomPlat,
                'quantite' => 1,
            ];
        }

        session()->put('panier', $panier);

        return back()->with('success', $nomPlat . ' ajouté au panier avec succès !');
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    }


    // ==========================================
    // APPLICATION DU CRUD CLASSIQUE
    // ==========================================

    // Lister toutes les commandes
    public function index()
    {
        return response()->json(Commande::all());
    }

    // Création d'une commande via requête HTTP
    public function createCommande(Request $request)
    {
        return Commande::create([
            'date_commande' => $request->date_commande ?? now(),
            'montant_total' => $request->montant_total,
            'reduction' => $request->reduction ?? 0,
            'points_accumules' => $request->points_accumules ?? 0,
            'points_utilises' => $request->points_utilises ?? 0,
            'statut' => $request->statut ?? 'en_attente',
            'mode_service' => $request->mode_service,
            'heure_arrivee' => $request->heure_arrivee,
            'adresse_livraison' => $request->adresse_livraison,
            'id_utilisateur' => $request->id_utilisateur,
            'id_validateur' => $request->id_validateur,
            'date_validation' => $request->date_validation,
        ]);
    }

    // Lecture d'une commande via l'ID
    public function readCommande($id_commande)
    {
        $commande = Commande::find($id_commande);
        if (!$commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }
        return $commande;
    }

    // Modification d'une commande via ID
    public function updateCommande(Request $request, $id_commande)
    {
        $commande = Commande::find($id_commande);
        if (!$commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        $commande->update([
            'date_commande' => $request->date_commande,
            'montant_total' => $request->montant_total,
            'reduction' => $request->reduction,
            'points_accumules' => $request->points_accumules,
            'points_utilises' => $request->points_utilises,
            'statut' => $request->statut,
            'mode_service' => $request->mode_service,
            'heure_arrivee' => $request->heure_arrivee,
            'adresse_livraison' => $request->adresse_livraison,
            'id_utilisateur' => $request->id_utilisateur,
            'id_validateur' => $request->id_validateur,
            'date_validation' => $request->date_validation,
        ]);

        return $commande;
    }

    // Suppression d'une commande via ID
    public function deleteCommande($id_commande)
    {
        $commande = Commande::find($id_commande);
        if ($commande) {
            $commande->delete();
            return response()->json(['message' => 'Commande supprimée avec succès']);
        }
        return response()->json(['message' => 'Commande non trouvée'], 404);
    }
}