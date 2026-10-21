<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commentaire;

class CommentaireController extends Controller
{
    // ==========================================
    // 1. FONCTIONS MÉTIERS SPÉCIFIQUES
    // ==========================================

    // Récupérer tous les commentaires liés à un plat spécifique
    public function getCommentairesParPlat($id_plat)
    {
        return response()->json(
            Commentaire::where('id_plat', $id_plat)
                ->orderBy('date_commentaire', 'desc')
                ->get()
        );
    }

    // Récupérer la note moyenne d'un plat
    public function getNoteMoyennePlat($id_plat)
    {
        $moyenne = Commentaire::where('id_plat', $id_plat)->avg('note');

        return response()->json([
            'id_plat' => $id_plat,
            'note_moyenne' => round($moyenne ?? 0, 1)
        ]);
    }


    // ==========================================
    // 2. APPLICATION DU CRUD CLASSIQUE
    // ==========================================

    // Lister tous les commentaires
    public function index()
    {
        return response()->json(Commentaire::all());
    }

    // Créer un commentaire / avis
    public function createCommentaire(Request $request)
    {
        $request->validate([
            'id_utilisateur' => 'required',
            'id_plat' => 'required',
            'note' => 'required|integer|min:1|max:5',
            'contenu' => 'nullable|string'
        ]);

        $commentaire = Commentaire::create([
            'id_utilisateur' => $request->id_utilisateur,
            'id_plat' => $request->id_plat,
            'note' => $request->note,
            'contenu' => $request->contenu,
            'date_commentaire' => now()
        ]);

        return response()->json($commentaire, 201);
    }

    // Lire un commentaire spécifique
    public function readCommentaire($id_commentaire)
    {
        $commentaire = Commentaire::find($id_commentaire);
        if (!$commentaire) {
            return response()->json(['message' => 'Commentaire non trouvé'], 404);
        }
        return response()->json($commentaire);
    }

    // Modifier un commentaire
    public function updateCommentaire(Request $request, $id_commentaire)
    {
        $commentaire = Commentaire::find($id_commentaire);
        if (!$commentaire) {
            return response()->json(['message' => 'Commentaire non trouvé'], 404);
        }

        $commentaire->update([
            'note' => $request->note ?? $commentaire->note,
            'contenu' => $request->contenu ?? $commentaire->contenu,
        ]);

        return response()->json($commentaire);
    }

    // Supprimer un commentaire
    public function deleteCommentaire($id_commentaire)
    {
        $commentaire = Commentaire::find($id_commentaire);
        if ($commentaire) {
            $commentaire->delete();
            return response()->json(['message' => 'Commentaire supprimé avec succès']);
        }
        return response()->json(['message' => 'Commentaire non trouvé'], 404);
    }
}