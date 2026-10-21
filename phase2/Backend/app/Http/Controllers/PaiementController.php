<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Commande;

class PaiementController extends Controller
{
    // ==========================================
    // 1. FONCTIONS MÉTIERS SPÉCIFIQUES
    // ==========================================

    // Effectuer un paiement pour une commande
    public static function effectuerPaiement($id_commande, $montant, $mode_paiement)
    {
        try {
            if ($montant <= 0) {
                return "Erreur : Le montant du paiement doit être supérieur à 0.";
            }

            // Vérification de l'existence de la commande
            $commande = Commande::find($id_commande);
            if (!$commande) {
                return "Erreur : La commande n'existe pas.";
            }

            // Vérification d'unicité (1 commande = 1 paiement max)
            $existingPaiement = Paiement::where('id_commande', $id_commande)->first();
            if ($existingPaiement) {
                return "Erreur : Un paiement a déjà été effectué pour cette commande.";
            }

            // Création du paiement avec Eloquent
            $paiement = Paiement::create([
                'id_commande' => $id_commande,
                'montant' => $montant,
                'mode_paiement' => $mode_paiement,
                'statut' => 'paye',
                'date_paiement' => now(),
            ]);

            return $paiement ? true : "Erreur lors de l'enregistrement du paiement.";

        } catch (\Exception $e) {
            return false;
        }
    }


    // ==========================================
    // 2. APPLICATION DU CRUD CLASSIQUE
    // ==========================================

    public function index()
    {
        return response()->json(Paiement::all());
    }

    public function createPaiement(Request $request)
    {
        return Paiement::create([
            'montant' => $request->montant,
            'mode_paiement' => $request->mode_paiement,
            'statut' => $request->statut ?? 'paye',
            'date_paiement' => $request->date_paiement ?? now(),
            'reference' => $request->reference,
            'id_commande' => $request->id_commande,
        ]);
    }

    public function readPaiement($id_paiement)
    {
        $paiement = Paiement::find($id_paiement);
        if (!$paiement) {
            return response()->json(['message' => 'Paiement non trouvé'], 404);
        }
        return response()->json($paiement);
    }

    public function updatePaiement(Request $request, $id_paiement)
    {
        $paiement = Paiement::find($id_paiement);
        if (!$paiement) {
            return response()->json(['message' => 'Paiement non trouvé'], 404);
        }

        $paiement->update([
            'montant' => $request->montant ?? $paiement->montant,
            'mode_paiement' => $request->mode_paiement ?? $paiement->mode_paiement,
            'statut' => $request->statut ?? $paiement->statut,
            'date_paiement' => $request->date_paiement ?? $paiement->date_paiement,
            'reference' => $request->reference ?? $paiement->reference,
            'id_commande' => $request->id_commande ?? $paiement->id_commande,
        ]);

        return response()->json($paiement);
    }

    public function deletePaiement($id_paiement)
    {
        $paiement = Paiement::find($id_paiement);
        if ($paiement) {
            $paiement->delete();
            return response()->json(['message' => 'Paiement supprimé avec succès']);
        }
        return response()->json(['message' => 'Paiement non trouvé'], 404);
    }
}