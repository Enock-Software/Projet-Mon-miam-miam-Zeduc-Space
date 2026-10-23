<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plat;
use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PlatController extends Controller
{
    // ==========================================
    // FONCTIONS MÉTIERS SPÉCIFIQUES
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
    // APPLICATION DU CRUD CLASSIQUE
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
    public function deletePlat(Request $request, $id_plat)
    {
        $employe = Utilisateur::find(session('user_id'));
        if (! $employe || ! in_array($employe->role, ['employe', 'gerant', 'admin'], true)) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter avec un compte employé.');
        }

        $plat = Plat::find($id_plat);
        if ($plat) {
            if (DB::table('contenir')->where('id_plat', $plat->id_plat)->exists()) {
                $plat->update(['disponible' => false]);

                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Ce plat figure dans des commandes et a été désactivé.'], 409);
                }

                return redirect()->route('employe.gestion-menu')->with(
                    'success',
                    "Ce plat figure dans des commandes : il a été désactivé au lieu d'être supprimé."
                );
            }

            $plat->delete();
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Plat supprimé avec succès']);
            }

            return redirect()->route('employe.gestion-menu')->with('success', 'Le plat a été supprimé.');
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Plat non trouvé'], 404);
        }

        return redirect()->route('employe.gestion-menu')->with('error', 'Plat non trouvé.');
    }

    public function storeFromEmploye(Request $request): RedirectResponse
    {
        $employe = Utilisateur::find(session('user_id'));
        if (! $employe || ! in_array($employe->role, ['employe', 'gerant', 'admin'], true)) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter avec un compte employé.');
        }

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'prix' => ['required', 'numeric', 'min:0.01'],
            'categorie' => ['required', 'string', 'max:50'],
            'image' => ['nullable', 'string', 'max:255'],
            'disponible' => ['nullable', 'boolean'],
            'plat_du_jour' => ['nullable', 'boolean'],
        ]);

        Plat::create([
            ...$donnees,
            'disponible' => $request->boolean('disponible'),
            'plat_du_jour' => $request->boolean('plat_du_jour'),
        ]);

        return redirect()->route('employe.gestion-menu')->with('success', 'Le plat a été ajouté au menu.');
    }
}