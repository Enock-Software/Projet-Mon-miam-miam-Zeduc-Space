<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offre;

class OffreController extends Controller
{
    // ==========================================
    // 1. FONCTIONS MÉTIERS SPÉCIFIQUES
    // ==========================================

    // Récupérer les offres/promotions actuellement actives
    public function getOffresActives()
    {
        $now = now();
        $offres = Offre::where('date_debut', '<=', $now)
            ->where('date_fin', '>=', $now)
            ->get();

        return response()->json($offres);
    }


    // ==========================================
    // 2. APPLICATION DU CRUD CLASSIQUE
    // ==========================================

    public function index()
    {
        return response()->json(Offre::all());
    }

    public function createOffre(Request $request)
    {
        $request->validate([
            'titre' => 'required|string',
            'reduction_pourcentage' => 'required|numeric',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $offre = Offre::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'reduction_pourcentage' => $request->reduction_pourcentage,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'id_plat' => $request->id_plat,
        ]);

        return response()->json($offre, 201);
    }

    public function readOffre($id_offre)
    {
        $offre = Offre::find($id_offre);
        if (!$offre) {
            return response()->json(['message' => 'Offre non trouvée'], 404);
        }
        return response()->json($offre);
    }

    public function updateOffre(Request $request, $id_offre)
    {
        $offre = Offre::find($id_offre);
        if (!$offre) {
            return response()->json(['message' => 'Offre non trouvée'], 404);
        }

        $offre->update($request->all());
        return response()->json($offre);
    }

    public function deleteOffre($id_offre)
    {
        $offre = Offre::find($id_offre);
        if ($offre) {
            $offre->delete();
            return response()->json(['message' => 'Offre supprimée avec succès']);
        }
        return response()->json(['message' => 'Offre non trouvée'], 404);
    }
}