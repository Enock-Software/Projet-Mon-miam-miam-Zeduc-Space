<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Plat;
use App\Models\Offre;
=======
use Illuminate\Http\Request;
use App\Models\Plat;
use App\Models\Offre;
use Carbon\Carbon;
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil avec chargement dynamique
     */
    public function index()
    {
<<<<<<< HEAD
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
=======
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
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
}