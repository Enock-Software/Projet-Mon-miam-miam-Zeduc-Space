<?php

namespace App\Http\Controllers;

use App\Models\Plat;
use App\Models\Offre;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil avec chargement dynamique
     */
    public function index()
    {
        $platDuJour = Plat::where('disponible', true)
            ->where('plat_du_jour', true)
            ->first();
        $menuDuJour = Plat::where('disponible', true)
            ->orderByDesc('plat_du_jour')
            ->orderBy('nom')
            ->take(6)
            ->get();
        $promotions = Offre::where('type', 'promotion')
            ->whereDate('date_debut', '<=', today())
            ->whereDate('date_fin', '>=', today())
            ->orderBy('date_fin')
            ->get();
        $evenements = Offre::where('type', 'evenement')
            ->whereDate('date_fin', '>=', today())
            ->orderBy('date_debut')
            ->get();

        return view('accueil', compact('platDuJour', 'menuDuJour', 'promotions', 'evenements'));
    }

    public function menu()
    {
        $plats = Plat::where('disponible', true)
            ->orderByDesc('plat_du_jour')
            ->orderBy('categorie')
            ->orderBy('nom')
            ->get();

        return view('menu', compact('plats'));
    }

    public function promotions()
    {
        $offres = Offre::whereIn('type', ['promotion', 'evenement'])
            ->whereDate('date_fin', '>=', today())
            ->orderBy('date_debut')
            ->get();

        return view('promotions', compact('offres'));
    }
}