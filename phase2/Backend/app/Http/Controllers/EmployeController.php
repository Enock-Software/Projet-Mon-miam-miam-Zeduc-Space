<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Plat;
<<<<<<< HEAD
use App\Models\Reclamation;
use App\Models\Utilisateur;
use App\Models\Offre;
use Illuminate\Http\RedirectResponse;
=======
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027

class EmployeController extends Controller
{
    public function dashboard()
    {
<<<<<<< HEAD
        $employe = $this->employeConnecte();
        if ($employe instanceof RedirectResponse) {
            return $employe;
        }

        $commandesAValider = Commande::with(['utilisateur', 'plats'])
            ->where('statut', 'en_attente')
            ->latest('date_commande')
            ->take(5)
            ->get();
        $commandesJourCount = Commande::whereDate('date_commande', now())->count();
        $caJour = Commande::whereDate('date_commande', now())->sum('montant_total');
        $commandesAValiderCount = Commande::where('statut', 'en_attente')->count();
        $reclamationsEnAttente = Reclamation::with(['utilisateur', 'commande'])
            ->whereIn('statut', ['en_attente', 'en_cours'])
            ->latest('date_reclamation')
            ->take(5)
            ->get();
        $reclamationsCount = Reclamation::whereIn('statut', ['en_attente', 'en_cours'])->count();

        return view('employe.dashboard', compact(
            'employe',
            'commandesAValider',
            'commandesAValiderCount',
            'commandesJourCount',
            'caJour',
            'reclamationsEnAttente',
            'reclamationsCount'
        ));
=======
        $commandesAValider = Commande::where('statut', 'en_attente')->get();
        $commandesJourCount = Commande::whereDate('date_commande', now())->count();
        $caJour = Commande::whereDate('date_commande', now())->sum('montant_total');

        return view('employe.dashboard', compact('commandesAValider', 'commandesJourCount', 'caJour'));
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    }

    public function commandes(Request $request)
    {
<<<<<<< HEAD
        $employe = $this->employeConnecte();
        if ($employe instanceof RedirectResponse) {
            return $employe;
        }

        $donnees = $request->validate([
            'statut' => ['nullable', 'in:en_attente,validee,en_preparation,livree,annulee'],
        ]);
        $query = Commande::with(['utilisateur', 'plats']);
        if (! empty($donnees['statut'])) {
            $query->where('statut', $donnees['statut']);
        }
        $commandes = $query->latest('date_commande')->paginate(20)->withQueryString();

        return view('employe.commandes', compact('employe', 'commandes'));
    }

    public function changerStatutCommande(Request $request, int $id): RedirectResponse
    {
        $employe = $this->employeConnecte();
        if ($employe instanceof RedirectResponse) {
            return $employe;
        }

        $donnees = $request->validate([
            'statut' => ['required', 'in:en_preparation,livree'],
        ]);

        $commande = Commande::findOrFail($id);
        $transitionValide = ($commande->statut === 'en_attente' && $donnees['statut'] === 'en_preparation')
            || ($commande->statut === 'en_preparation' && $donnees['statut'] === 'livree');
        if (! $transitionValide) {
            return back()->with('error', 'Cette commande ne peut pas passer à ce statut.');
        }

        $miseAJour = ['statut' => $donnees['statut']];
        if ($donnees['statut'] === 'en_preparation') {
            $miseAJour['id_validateur'] = $employe->id_utilisateur;
            $miseAJour['date_validation'] = now();
        }
        $commande->update($miseAJour);

        return back()->with('success', 'Le statut de la commande a été mis à jour.');
=======
        $query = Commande::query();
        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }
        $commandes = $query->latest('date_commande')->get();

        return view('employe.commandes', compact('commandes'));
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    }

    public function gestionMenu()
    {
<<<<<<< HEAD
        $employe = $this->employeConnecte();
        if ($employe instanceof RedirectResponse) {
            return $employe;
        }

        $plats = Plat::all();
        $promotions = Offre::where('type', 'promotion')->latest('date_debut')->get();
        $evenements = Offre::where('type', 'evenement')->latest('date_debut')->get();

        return view('employe.gestion-menu', compact('employe', 'plats', 'promotions', 'evenements'));
=======
        $plats = Plat::all();
        return view('employe.gestion-menu', compact('plats'));
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    }

    public function reclamations()
    {
<<<<<<< HEAD
        $employe = $this->employeConnecte();
        if ($employe instanceof RedirectResponse) {
            return $employe;
        }

        $reclamations = Reclamation::with(['utilisateur', 'commande'])
            ->latest('date_reclamation')
            ->paginate(20);

        return view('employe.reclamations', compact('employe', 'reclamations'));
=======
        return view('employe.reclamations');
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    }

    public function statistiques()
    {
<<<<<<< HEAD
        $employe = $this->employeConnecte();
        if ($employe instanceof RedirectResponse) {
            return $employe;
        }

        $commandesJourCount = Commande::whereDate('date_commande', today())->count();
        $caJour = Commande::whereDate('date_commande', today())->sum('montant_total');
        $commandesParStatut = Commande::selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('employe.statistiques', compact(
            'employe',
            'commandesJourCount',
            'caJour',
            'commandesParStatut'
        ));
    }

    private function employeConnecte(): Utilisateur|RedirectResponse
    {
        $utilisateur = Utilisateur::find(session('user_id'));
        if (! $utilisateur || ! in_array($utilisateur->role, ['employe', 'gerant', 'admin'], true)) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter avec un compte employé.');
        }

        return $utilisateur;
=======
        return view('employe.statistiques');
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    }
}