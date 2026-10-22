<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Plat;

class EmployeController extends Controller
{
    public function dashboard()
    {
        $commandesAValider = Commande::where('statut', 'en_attente')->get();
        $commandesJourCount = Commande::whereDate('date_commande', now())->count();
        $caJour = Commande::whereDate('date_commande', now())->sum('montant_total');

        return view('employe.dashboard', compact('commandesAValider', 'commandesJourCount', 'caJour'));
    }

    public function commandes(Request $request)
    {
        $query = Commande::query();
        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }
        $commandes = $query->latest('date_commande')->get();

        return view('employe.commandes', compact('commandes'));
    }

    public function gestionMenu()
    {
        $plats = Plat::all();
        return view('employe.gestion-menu', compact('plats'));
    }

    public function reclamations()
    {
        return view('employe.reclamations');
    }

    public function statistiques()
    {
        return view('employe.statistiques');
    }
}