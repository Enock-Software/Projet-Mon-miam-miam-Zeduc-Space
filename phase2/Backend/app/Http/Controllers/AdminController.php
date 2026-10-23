<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Reclamation;
use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View|RedirectResponse
    {
        $admin = $this->adminConnecte();
        if ($admin instanceof RedirectResponse) {
            return $admin;
        }

        $commandesJour = Commande::whereDate('date_commande', today())->count();
        $chiffreAffairesMois = Commande::whereMonth('date_commande', now()->month)
            ->whereYear('date_commande', now()->year)
            ->whereNotIn('statut', ['annulee'])
            ->sum('montant_total');
        $employesActifs = Utilisateur::whereIn('role', ['employe', 'gerant'])
            ->where('statut_compte', 'actif')
            ->count();
        $reclamationsAtraiter = Reclamation::whereIn('statut', ['en_attente', 'en_cours'])->count();
        $reclamationsEnAttente = Reclamation::whereIn('statut', ['en_attente', 'en_cours'])
            ->latest('date_reclamation')
            ->take(5)
            ->get();
        $commandesRecentes = Commande::with('utilisateur')
            ->latest('date_commande')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'admin',
            'commandesJour',
            'chiffreAffairesMois',
            'employesActifs',
            'reclamationsAtraiter',
            'reclamationsEnAttente',
            'commandesRecentes'
        ));
    }

    public function supervision(Request $request): View|RedirectResponse
    {
        $admin = $this->adminConnecte();
        if ($admin instanceof RedirectResponse) {
            return $admin;
        }

        $filtres = $request->validate([
            'periode' => ['nullable', Rule::in(['jour', '7j', '30j'])],
        ]);
        $periode = $filtres['periode'] ?? 'jour';
        $debut = match ($periode) {
            '7j' => today()->subDays(6),
            '30j' => today()->subDays(29),
            default => today(),
        };

        $commandes = Commande::with('utilisateur')
            ->where('date_commande', '>=', $debut)
            ->whereDate('date_commande', '<=', today())
            ->latest('date_commande')
            ->paginate(20)
            ->withQueryString();
        $reclamations = Reclamation::with(['utilisateur', 'commande'])
            ->whereIn('statut', ['en_attente', 'en_cours'])
            ->latest('date_reclamation')
            ->take(10)
            ->get();
        $nombreReclamations = Reclamation::whereIn('statut', ['en_attente', 'en_cours'])->count();
        $nombreCommandes = Commande::where('date_commande', '>=', $debut)
            ->whereDate('date_commande', '<=', today())
            ->count();
        $revenu = Commande::where('date_commande', '>=', $debut)
            ->whereDate('date_commande', '<=', today())
            ->whereNotIn('statut', ['annulee'])
            ->sum('montant_total');

        return view('admin.supervision', compact(
            'admin',
            'periode',
            'commandes',
            'reclamations',
            'nombreReclamations',
            'nombreCommandes',
            'revenu'
        ));
    }

    public function fidelite(): View|RedirectResponse
    {
        $admin = $this->adminConnecte();
        if ($admin instanceof RedirectResponse) {
            return $admin;
        }

        $parametres = DB::table('parametre_application')
            ->whereIn('cle', [
                'fcfa_par_point',
                'points_pour_reduction',
                'valeur_reduction',
                'duree_validite_points',
            ])
            ->pluck('valeur', 'cle');
        $adherentsActifs = Utilisateur::where('role', 'etudiant')->where('statut_compte', 'actif')->count();
        $pointsDistribues = DB::table('point_fidelite')
            ->whereMonth('date_obtention', now()->month)
            ->whereYear('date_obtention', now()->year)
            ->sum('nombre_points');

        return view('admin.fidelite', compact('admin', 'parametres', 'adherentsActifs', 'pointsDistribues'));
    }

    public function enregistrerFidelite(Request $request): RedirectResponse
    {
        $admin = $this->adminConnecte();
        if ($admin instanceof RedirectResponse) {
            return $admin;
        }

        $donnees = $request->validate([
            'fcfa_par_point' => ['required', 'integer', 'min:1'],
            'points_pour_reduction' => ['required', 'integer', 'min:1'],
            'valeur_reduction' => ['required', 'integer', 'min:1'],
            'duree_validite_points' => ['required', 'integer', 'min:1', 'max:120'],
        ]);

        DB::transaction(function () use ($donnees) {
            foreach ($donnees as $cle => $valeur) {
                DB::table('parametre_application')->updateOrInsert(
                    ['cle' => $cle],
                    ['valeur' => (string) $valeur]
                );
            }
        });

        return redirect()->route('admin.fidelite')->with('success', 'Les règles de fidélité ont été enregistrées.');
    }

    public function employes(): View|RedirectResponse
    {
        $admin = $this->adminConnecte();
        if ($admin instanceof RedirectResponse) {
            return $admin;
        }

        $employes = Utilisateur::whereIn('role', ['employe', 'gerant'])
            ->orderBy('nom')
            ->paginate(20);

        return view('admin.employes', compact('admin', 'employes'));
    }

    public function creerEmploye(Request $request): RedirectResponse
    {
        $admin = $this->adminConnecte();
        if ($admin instanceof RedirectResponse) {
            return $admin;
        }

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:utilisateur,email'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['employe', 'gerant', 'admin', 'etudiant'])],
            'mot_de_passe' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Utilisateur::create([
            'nom' => $donnees['nom'],
            'email' => $donnees['email'],
            'telephone' => $donnees['telephone'] ?? null,
            'role' => $donnees['role'],
            'mot_de_passe' => Hash::make($donnees['mot_de_passe']),
            'statut_compte' => 'actif',
            'date_inscription' => now(),
            'points_fidelite' => 0,
        ]);

        return redirect()->route('admin.employes')->with('success', 'Le compte employé a été créé.');
    }

    public function changerStatutEmploye(Request $request, int $id): RedirectResponse
    {
        $admin = $this->adminConnecte();
        if ($admin instanceof RedirectResponse) {
            return $admin;
        }

        $donnees = $request->validate([
            'statut_compte' => ['required', Rule::in(['actif', 'inactif'])],
        ]);
        $employe = Utilisateur::whereIn('role', ['employe', 'gerant'])->findOrFail($id);
        $employe->update(['statut_compte' => $donnees['statut_compte']]);

        return redirect()->route('admin.employes')->with('success', 'Le statut du compte a été mis à jour.');
    }

    private function adminConnecte(): Utilisateur|RedirectResponse
    {
        $utilisateur = Utilisateur::find(session('user_id'));
        if (! $utilisateur || ! in_array($utilisateur->role, ['admin', 'gerant'], true)) {
            return redirect()->route('connexion')->with('error', 'Cette page est réservée à un administrateur ou un gérant.');
        }

        return $utilisateur;
    }

    public function profil()
    {
        // Récupère l'administrateur connecté via l'ID en session
        $adminId = session('user_id');
        $admin = \App\Models\Utilisateur::find($adminId);

        return view('admin.profil', compact('admin'));
    }

    //Méthode pour traiter la modification du profil administrateur
    public function updateProfil(Request $request): RedirectResponse
    {
        $admin = $this->adminConnecte();
        if ($admin instanceof RedirectResponse) {
            return $admin;
        }

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('utilisateur', 'email')->ignore($admin->id_utilisateur, 'id_utilisateur')],
            'telephone' => ['nullable', 'string', 'max:20'],
        ]);

        $admin->update($donnees);

        return redirect()->route('admin.profil')->with('success', 'Votre profil a été mis à jour avec succès.');
    }
}
