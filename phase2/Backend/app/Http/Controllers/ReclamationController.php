<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reclamation;
use App\Models\Utilisateur;
use App\Models\Commentaire;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class ReclamationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $utilisateur = Utilisateur::find(session('user_id'));
        if (! $utilisateur) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter pour déposer une réclamation.');
        }

        $donnees = $request->validate([
            'id_commande' => [
                'nullable',
                'integer',
                Rule::exists('commande', 'id_commande')
                    ->where('id_utilisateur', $utilisateur->id_utilisateur),
            ],
            'objet' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
        ]);

        Reclamation::create([
            'id_utilisateur' => $utilisateur->id_utilisateur,
            'id_commande' => $donnees['id_commande'] ?? null,
            'objet' => $donnees['objet'],
            'description' => $donnees['description'],
            'statut' => 'en_attente',
            'date_reclamation' => now(),
        ]);

        return redirect()->route('etudiant.reclamations')->with('success', 'Votre réclamation a été envoyée.');
    }

    public function repondreDepuisEspaceEmploye(Request $request): RedirectResponse
    {
        $employe = Utilisateur::find(session('user_id'));
        if (! $employe || ! in_array($employe->role, ['employe', 'gerant', 'admin'], true)) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter avec un compte employé.');
        }

        $donnees = $request->validate([
            'id_reclamation' => ['required', 'integer', Rule::exists('reclamation', 'id_reclamation')],
            'reponse' => ['required', 'string', 'max:5000'],
        ]);

        $reclamation = Reclamation::where('id_reclamation', $donnees['id_reclamation'])
            ->whereIn('statut', ['en_attente', 'en_cours'])
            ->firstOrFail();
        $reclamation->update([
            'id_employe' => $employe->id_utilisateur,
            'reponse' => $donnees['reponse'],
            'date_reponse' => now(),
            'statut' => 'en_cours',
        ]);

        return redirect()->route('employe.reclamations')->with('success', 'La réponse a été enregistrée.');
    }

    // ==========================================
    // 1. FONCTIONS MÉTIERS SPÉCIFIQUES
    // ==========================================

    // Laisser un commentaire unique par commande (note de 1 à 5)
    public static function laisserCommentaire($id_commande, $note, $contenu)
    {
        try {
            if ($note < 1 || $note > 5) {
                return "Erreur : La note doit impérativement être comprise entre 1 et 5.";
            }

            $check = Commentaire::where('id_commande', $id_commande)->first();
            if ($check) {
                return "Erreur : Un commentaire a déjà été laissé pour cette commande.";
            }

            $commentaire = Commentaire::create([
                'id_commande' => $id_commande,
                'note' => $note,
                'contenu' => $contenu,
                'date_commentaire' => now()
            ]);

            return $commentaire ? true : "Erreur lors de l'enregistrement du commentaire.";

        } catch (\Exception $e) {
            return false;
        }
    }

    // Déposer une nouvelle réclamation
    public static function deposerReclamation($id_utilisateur, $id_commande, $objet, $description)
    {
        try {
            $reclamation = Reclamation::create([
                'id_utilisateur' => $id_utilisateur,
                'id_commande' => $id_commande,
                'objet' => $objet,
                'description' => $description,
                'statut' => 'en_attente',
                'date_reclamation' => now()
            ]);

            return $reclamation ? true : "Erreur lors du dépôt de la réclamation.";

        } catch (\Exception $e) {
            return false;
        }
    }

    // Réponse d'un employé à une réclamation
    public static function repondreReclamation($id_reclamation, $id_employe, $reponse)
    {
        try {
            $reclamation = Reclamation::find($id_reclamation);
            if (!$reclamation) return "Erreur : Réclamation introuvable.";

            $success = $reclamation->update([
                'id_employe' => $id_employe,
                'reponse' => $reponse,
                'date_reponse' => now(),
                'statut' => 'en_cours'
            ]);

            return $success ? true : "Erreur lors de la réponse à la réclamation.";

        } catch (\Exception $e) {
            return false;
        }
    }

    // Arbitrage d'un gérant (résolue / rejetée)
    public static function arbitrerReclamation($id_reclamation, $id_gerant, $decision)
    {
        try {
            if (!in_array($decision, ['resolue', 'rejetee'])) {
                return "Erreur : La décision doit être 'resolue' ou 'rejetee'.";
            }

            $reclamation = Reclamation::find($id_reclamation);
            if (!$reclamation) return "Erreur : Réclamation introuvable.";

            $success = $reclamation->update([
                'id_arbitre' => $id_gerant,
                'decision' => $decision,
                'statut' => $decision,
                'date_decision' => now()
            ]);

            return $success ? true : "Erreur lors de l'arbitrage de la réclamation.";

        } catch (\Exception $e) {
            return false;
        }
    }


    // ==========================================
    // 2. APPLICATION DU CRUD CLASSIQUE
    // ==========================================

    public function index()
    {
        return response()->json(Reclamation::all());
    }

    public function createReclamation(Request $request)
    {
        return Reclamation::create([
            'objet' => $request->objet,
            'description' => $request->description,
            'date_reclamation' => $request->date_reclamation ?? now(),
            'statut' => $request->statut ?? 'en_attente',
            'id_utilisateur' => $request->id_utilisateur,
            'id_commande' => $request->id_commande,
            'id_employe' => $request->id_employe,
            'reponse' => $request->reponse,
            'date_reponse' => $request->date_reponse,
            'id_arbitre' => $request->id_arbitre,
            'decision' => $request->decision,
            'date_decision' => $request->date_decision,
        ]);
    }

    public function readReclamation($id_reclamation)
    {
        $reclamation = Reclamation::find($id_reclamation);
        if (!$reclamation) {
            return response()->json(['message' => 'Réclamation non trouvée'], 404);
        }
        return response()->json($reclamation);
    }

    public function updateReclamation(Request $request, $id_reclamation)
    {
        $reclamation = Reclamation::find($id_reclamation);
        if (!$reclamation) {
            return response()->json(['message' => 'Réclamation non trouvée'], 404);
        }

        $reclamation->update($request->all());
        return response()->json($reclamation);
    }

    public function deleteReclamation($id_reclamation)
    {
        $reclamation = Reclamation::find($id_reclamation);
        if ($reclamation) {
            $reclamation->delete();
            return response()->json(['message' => 'Réclamation supprimée avec succès']);
        }
        return response()->json(['message' => 'Réclamation non trouvée'], 404);
    }
}