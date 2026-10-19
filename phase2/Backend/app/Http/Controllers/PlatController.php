<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plat;

class PlatController extends Controller
{
    // ==========================================
    // 1. FONCTIONS MÉTIERS SPÉCIFIQUES
    // ==========================================

    // Récupération des plats disponibles, triés avec le plat du jour en premier
    public static function getMenuDuJour()
    {
        try {
            return Plat::where('disponible', 1)
                ->orderByRaw('(plat_du_jour = 1) DESC')
                ->orderBy('nom', 'asc')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            return [];
        }
    }

    // Mettre à jour un plat avec vérification du prix et de son existence
    public static function modifierPlat($id_plat, $data)
    {
        try {
            $prix = $data['prix'] ?? 0;

            if ($prix <= 0) {
                return "Erreur : Le prix du plat doit être strictement supérieur à 0.";
            }

            $plat = Plat::find($id_plat);
            if (!$plat) {
                return "Erreur : Ce plat n'existe pas dans la base de données.";
            }

            $success = $plat->update([
                'nom' => $data['nom'] ?? $plat->nom,
                'description' => $data['description'] ?? $plat->description,
                'prix' => $prix,
                'disponible' => $data['disponible'] ?? $plat->disponible,
                'plat_du_jour' => $data['plat_du_jour'] ?? $plat->plat_du_jour,
                'image' => $data['image'] ?? $plat->image,
            ]);

            return $success ? true : "Erreur lors de la modification du plat.";

        } catch (\Exception $e) {
            return false;
        }
    }


    // ==========================================
    // 2. APPLICATION DU CRUD CLASSIQUE
    // ==========================================

    // Lister tous les plats (utilisé pour ta route /plats de test)
    public function index()
    {
        $plats = Plat::all();
        return response()->json($plats);
    }

    // Création d'un plat
    public function createPlat(Request $request)
    {
        return Plat::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'prix' => $request->prix,
            'categorie' => $request->categorie,
            'image' => $request->image,
            'disponible' => $request->disponible ?? 1,
            'plat_du_jour' => $request->plat_du_jour ?? 0,
        ]);
    }

    // Lecture d'un plat via l'ID
    public function readPlat($id_plat)
    {
        $plat = Plat::find($id_plat);
        if (!$plat) {
            return response()->json(['message' => 'Plat non trouvé'], 404);
        }
        return $plat;
    }

    // Modification d'un plat via ID
    public function updatePlat(Request $request, $id_plat)
    {
        $plat = Plat::find($id_plat);
        if (!$plat) {
            return response()->json(['message' => 'Plat non trouvé'], 404);
        }

        $plat->update([
            'nom' => $request->nom,
            'description' => $request->description,
            'prix' => $request->prix,
            'categorie' => $request->categorie,
            'image' => $request->image,
            'disponible' => $request->disponible,
            'plat_du_jour' => $request->plat_du_jour,
        ]);

        return $plat;
    }

    // Suppression d'un plat via ID
    public function deletePlat($id_plat)
    {
        $plat = Plat::find($id_plat);
        if ($plat) {
            $plat->delete();
            return response()->json(['message' => 'Plat supprimé avec succès']);
        }
        return response()->json(['message' => 'Plat non trouvé'], 404);
    }
}