<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Commande;
use Carbon\Carbon;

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

    //Fonction pour le traitement du paiement après validation de al commande
    public function traiterPaiement(Request $request, $id_commande)
    {
        $request->validate([
            'mode_paiement' => 'required|in:cash,mtn,orange,carte_bancaire',
        ]);

        $commande = Commande::findOrFail($id_commande);
        
        // Génération de la référence unique (ex: CP-20261020-0005)
        $referenceRef = 'CP-' . date('Ymd') . '-' . str_pad($commande->id_commande, 4, '0', STR_PAD_LEFT);

        // SI LE PAIEMENT EN ESPÈCES (Cash sur place)
        if ($request->mode_paiement === 'cash') {
            $commande->statut = 'en_attente';
            $commande->save();

            Paiement::create([
                'montant' => $commande->montant_total,
                'mode_paiement' => 'cash',
                'statut' => 'en_attente',
                'date_paiement' => Carbon::now(),
                'reference' => $referenceRef,
                'id_commande' => $commande->id_commande,
            ]);

            return response()->json([
                'message' => 'Commande enregistrée. Veuillez régler en espèces sur place au restaurant.',
                'référence' => $referenceRef,
                'statut' => 'en_attente'
            ]);
        } 
        
        // SI PAIEMENT PAR MTN MOBILE MONEY
        elseif ($request->mode_paiement === 'mtn') {
            $commande->statut = 'en_attente';
            $commande->save();

            Paiement::updateOrCreate(
                ['id_commande' => $commande->id_commande], // Condition de recherche
                [
                    'montant' => $commande->montant_total,
                    'mode_paiement' => 'mobile_money',
                    'statut' => 'en_attente',
                    'date_paiement' => Carbon::now(),
                    'reference' => $referenceRef . ' (MTN)',
                ]
            );

            return response()->json([
                'message' => 'Veuillez effectuer le dépôt MTN MoMo sur le numéro du restaurant.',
                'operateur' => 'MTN Mobile Money',
                'numero_depot' => '+237 670 00 00 00',
                'montant_a_payer' => $commande->montant_total,
                'reference' => $referenceRef,
                'statut' => 'en_attente'
            ]);
        } 
        
        // SI PAIEMENT PAR ORANGE MONEY
        elseif ($request->mode_paiement === 'orange') {
            $commande->statut = 'en_attente';
            $commande->save();

            Paiement::updateOrCreate(
                ['id_commande' => $commande->id_commande], // Condition de recherche
                [
                    'montant' => $commande->montant_total,
                    'mode_paiement' => 'mobile_money',
                    'statut' => 'en_attente',
                    'date_paiement' => Carbon::now(),
                    'reference' => $referenceRef . ' (Orange)',
                ]
            );

            return response()->json([
                'message' => 'Veuillez effectuer le dépôt Orange Money sur le numéro du restaurant.',
                'operateur' => 'Orange Money',
                'numero_depot' => '+237 690 00 00 00',
                'montant_a_payer' => $commande->montant_total,
                'reference' => $referenceRef,
                'statut' => 'en_attente'
            ]);
        }  
        
        // SI LE PAIEMENT SE FAIT PAR CARTE BANCAIRE
        elseif ($request->mode_paiement === 'carte_bancaire') {
            $commande->statut = 'en_attente';
            $commande->save();

            Paiement::updateOrCreate(
                ['id_commande' => $commande->id_commande], //Condition de recherche
                [
                'montant' => $commande->montant_total,
                'mode_paiement' => 'carte_bancaire',
                'statut' => 'en_attente',
                'date_paiement' => Carbon::now(),
                'reference' => $referenceRef,
                ]
            );

            return response()->json([
                'message' => 'Veuillez saisir les informations de votre carte bancaire.',
                'reference' => $referenceRef,
                'champs_requis' => ['numero_carte', 'expiration', 'cvv']
            ]);
        }
    }

    // ==========================================
    // APPLICATION DU CRUD CLASSIQUE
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