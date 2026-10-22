<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plat;
use App\Models\Offre;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil avec chargement dynamique
     */
    public function index()
    {
        // Récupération sécurisée avec gestion de secours si les tables ne sont pas encore remplies
        //On récupère les données de la BDD et on montre les plats qui sont du jour
        $platDuJour = class_exists(Plat::class) ? Plat::where('plat_du_jour', true)->first() : null;
        //Récupération depuis la BDD pour voir les plats qui sont disponibles
        $menuDuJour = class_exists(Plat::class) ? Plat::where('disponible', true)->take(6)->get() : collect();
        //On récupère les offres depusi la BDD de type pormotion
        $promotions = class_exists(Offre::class) ? Offre::where('type', 'promotion')->get() : collect();
        //Même chose pour les évenements
        $evenements = class_exists(Offre::class) ? Offre::where('type', 'evenement')->get() : collect();

        //Aller dans le dossier view, voir dans acceuil.blade.php pour pouvoir y voir les résultats de la BDD dans l'interface
        return view('accueil', compact('platDuJour', 'menuDuJour', 'promotions', 'evenements'));
    }
}