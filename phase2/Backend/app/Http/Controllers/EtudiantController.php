<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Paiement;
use App\Models\Plat;
use App\Models\PointFidelite;
use App\Models\Offre;
use App\Models\Reclamation;
use App\Models\Utilisateur;
use App\Services\PanierService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EtudiantController extends Controller
{
    public function index()
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $commandeEnCours = Commande::with('plats')
            ->where('id_utilisateur', $utilisateur->id_utilisateur)
            ->whereIn('statut', ['en_attente', 'en_preparation'])
            ->latest('date_commande')
            ->first();
        $dernieresCommandes = Commande::with('plats')
            ->where('id_utilisateur', $utilisateur->id_utilisateur)
            ->latest('date_commande')
            ->take(3)
            ->get();
        $platsDuJour = Plat::where('disponible', 1)
            ->where('plat_du_jour', 1)
            ->take(3)
            ->get();
        $promotions = Offre::where('type', 'promotion')
            ->whereDate('date_fin', '>=', today())
            ->orderBy('date_debut')
            ->take(2)
            ->get();
        $evenements = Offre::where('type', 'evenement')
            ->whereDate('date_fin', '>=', today())
            ->orderBy('date_debut')
            ->take(2)
            ->get();
        $filleuls = DB::table('parrainer')
            ->where('id_parrain', $utilisateur->id_utilisateur)
            ->get();
        $pointsPourReduction = (int) (DB::table('parametre_application')
            ->where('cle', 'points_pour_reduction')
            ->value('valeur') ?? 15);
        $montantReduction = (int) (DB::table('parametre_application')
            ->where('cle', 'valeur_reduction')
            ->value('valeur') ?? 1000);
        $progressionPoints = $pointsPourReduction > 0
            ? (int) round((($utilisateur->points_fidelite % $pointsPourReduction) / $pointsPourReduction) * 100)
            : 0;
        $pointsRestants = $pointsPourReduction > 0
            ? ($pointsPourReduction - ($utilisateur->points_fidelite % $pointsPourReduction)) % $pointsPourReduction
            : 0;

        return view('etudiant.index', compact(
            'utilisateur',
            'commandeEnCours',
            'dernieresCommandes',
            'platsDuJour',
            'promotions',
            'evenements',
            'filleuls',
            'pointsPourReduction',
            'montantReduction',
            'progressionPoints',
            'pointsRestants'
        ));
    }

    public function commander(PanierService $panierService)
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $plats = Plat::where('disponible', 1)->orderBy('categorie')->orderBy('nom')->get();
        $categories = $plats->pluck('categorie')->filter()->unique()->values();
        $panier = $panierService->articles($utilisateur);
        $nombreArticlesPanier = collect($panier)->sum('quantite');

        return view('etudiant.Commander', compact('utilisateur', 'plats', 'categories', 'nombreArticlesPanier'));
    }

    public function commandes()
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $commandes = Commande::with(['plats', 'paiement'])
            ->where('id_utilisateur', $utilisateur->id_utilisateur)
            ->latest('date_commande')
            ->paginate(15);

        return view('etudiant.Mes_commandes', compact('utilisateur', 'commandes'));
    }

    public function supprimerCommande(int $id)
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $supprimee = DB::transaction(function () use ($id, $utilisateur) {
            $commande = Commande::where('id_utilisateur', $utilisateur->id_utilisateur)
                ->whereKey($id)
                ->lockForUpdate()
                ->first();

            if (! $commande) {
                return 'introuvable';
            }

            if ($commande->statut !== 'en_attente') {
                return 'traitee';
            }

            $paiement = Paiement::where('id_commande', $commande->id_commande)
                ->lockForUpdate()
                ->first();
            if ($paiement && $paiement->statut === 'reussi') {
                return 'payee';
            }

            $utilisateur = Utilisateur::whereKey($utilisateur->id_utilisateur)
                ->lockForUpdate()
                ->firstOrFail();
            if ($utilisateur->points_fidelite < $commande->points_accumules) {
                return 'points_utilises';
            }

            $utilisateur->points_fidelite += $commande->points_utilises - $commande->points_accumules;
            $utilisateur->save();

            PointFidelite::where('id_commande', $commande->id_commande)->delete();
            $commande->delete();

            return 'supprimee';
        });

        if ($supprimee !== 'supprimee') {
            $messages = [
                'introuvable' => 'Cette commande est introuvable dans votre compte.',
                'traitee' => 'Une commande déjà validée ne peut plus être supprimée.',
                'payee' => 'Une commande déjà payée ne peut plus être supprimée.',
                'points_utilises' => 'Cette commande ne peut pas être supprimée car les points gagnés ont déjà été utilisés.',
            ];

            return redirect()->route('etudiant.commandes')->with('error', $messages[$supprimee]);
        }

        return redirect()->route('etudiant.commandes')->with('success', 'La commande a été supprimée.');
    }

    public function fidelite()
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $pointsPourReduction = (int) (DB::table('parametre_application')
            ->where('cle', 'points_pour_reduction')
            ->value('valeur') ?? 15);
        $fcfaParPoint = (int) (DB::table('parametre_application')
            ->where('cle', 'fcfa_par_point')
            ->value('valeur') ?? 1000);
        $dureeValiditePoints = (int) (DB::table('parametre_application')
            ->where('cle', 'duree_validite_points')
            ->value('valeur') ?? 12);
        $montantReduction = (int) (DB::table('parametre_application')
            ->where('cle', 'valeur_reduction')
            ->value('valeur') ?? 1000);

        $pointsGagnes = PointFidelite::where('id_utilisateur', $utilisateur->id_utilisateur)
            ->latest('date_obtention')
            ->get()
            ->map(fn (PointFidelite $point) => (object) [
                'date' => $point->date_obtention,
                'description' => 'Points gagnés — '.ucfirst($point->source),
                'points' => (int) $point->nombre_points,
            ]);
        $pointsDepenses = Commande::where('id_utilisateur', $utilisateur->id_utilisateur)
            ->where('points_utilises', '>', 0)
            ->get()
            ->map(fn (Commande $commande) => (object) [
                'date' => $commande->date_commande,
                'description' => 'Réduction utilisée — commande n°'.$commande->id_commande,
                'points' => -(int) $commande->points_utilises,
            ]);
        $historiquePoints = $pointsGagnes->concat($pointsDepenses)
            ->sortByDesc('date')
            ->take(20)
            ->values();
        $pointsRestants = $pointsPourReduction > 0
            ? ($pointsPourReduction - ($utilisateur->points_fidelite % $pointsPourReduction)) % $pointsPourReduction
            : 0;
        $progressionPoints = $pointsPourReduction > 0
            ? (int) round((($utilisateur->points_fidelite % $pointsPourReduction) / $pointsPourReduction) * 100)
            : 0;

        return view('etudiant.Fidelite', compact(
            'utilisateur',
            'fcfaParPoint',
            'dureeValiditePoints',
            'pointsPourReduction',
            'montantReduction',
            'historiquePoints',
            'pointsRestants',
            'progressionPoints'
        ));
    }

    public function reclamations()
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $reclamations = Reclamation::with('commande')
            ->where('id_utilisateur', $utilisateur->id_utilisateur)
            ->latest('date_reclamation')
            ->paginate(15);

        return view('etudiant.Reclamations', compact('utilisateur', 'reclamations'));
    }

    public function nouvelleReclamation()
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $commandes = Commande::where('id_utilisateur', $utilisateur->id_utilisateur)
            ->latest('date_commande')
            ->get(['id_commande', 'date_commande']);

        return view('etudiant.Nouvelle_reclamation', compact('utilisateur', 'commandes'));
    }

    public function panier(PanierService $panierService)
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $panier = $panierService->articles($utilisateur);
        $plats = Plat::whereIn('id_plat', array_keys($panier))->get()->keyBy('id_plat');
        $articles = collect($panier)->map(function ($article, $id) use ($plats) {
            return [
                'plat' => $plats->get((int) $id),
                'quantite' => (int) ($article['quantite'] ?? 0),
            ];
        });
        $pointsPourReduction = (int) (DB::table('parametre_application')
            ->where('cle', 'points_pour_reduction')
            ->value('valeur') ?? 15);
        $montantReduction = (int) (DB::table('parametre_application')
            ->where('cle', 'valeur_reduction')
            ->value('valeur') ?? 1000);

        return view('etudiant.Panier', compact('utilisateur', 'articles', 'pointsPourReduction', 'montantReduction'));
    }

    public function paiement(PanierService $panierService)
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $panier = $panierService->articles($utilisateur);
        if (empty($panier)) {
            return redirect()->route('etudiant.panier')->with('error', 'Votre panier est vide.');
        }

        $plats = Plat::whereIn('id_plat', array_keys($panier))->get()->keyBy('id_plat');
        $articles = collect($panier)->map(function ($article, $id) use ($plats) {
            return [
                'plat' => $plats->get((int) $id),
                'quantite' => (int) ($article['quantite'] ?? 0),
            ];
        });

        $pointsPourReduction = (int) (DB::table('parametre_application')
            ->where('cle', 'points_pour_reduction')
            ->value('valeur') ?? 15);
        $montantReduction = (int) (DB::table('parametre_application')
            ->where('cle', 'valeur_reduction')
            ->value('valeur') ?? 1000);

        return view('etudiant.Paiement', compact('utilisateur', 'articles', 'pointsPourReduction', 'montantReduction'));
    }

    public function parrainage()
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $filleuls = DB::table('parrainer')
            ->join('utilisateur as filleul', 'filleul.id_utilisateur', '=', 'parrainer.id_filleul')
            ->where('parrainer.id_parrain', $utilisateur->id_utilisateur)
            ->select('filleul.nom', 'filleul.date_inscription', 'parrainer.recompense_obtenue')
            ->orderByDesc('parrainer.date_parrainage')
            ->get();

        return view('etudiant.Parrainage', compact('utilisateur', 'filleuls'));
    }

    public function profil()
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        return view('etudiant.Profil', compact('utilisateur'));
    }

    public function mettreAJourProfil(Request $request)
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('utilisateur', 'email')->ignore($utilisateur->id_utilisateur, 'id_utilisateur')],
            'telephone' => ['nullable', 'string', 'max:20'],
            'localisation' => ['nullable', 'string', 'max:255'],
            'mot_de_passe_actuel' => ['nullable', 'required_with:mot_de_passe', 'string'],
            'mot_de_passe' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (! empty($donnees['mot_de_passe'])) {
            if (! Hash::check($donnees['mot_de_passe_actuel'], $utilisateur->mot_de_passe)) {
                return back()->withErrors(['mot_de_passe_actuel' => 'Le mot de passe actuel est incorrect.'])->withInput();
            }

            $utilisateur->mot_de_passe = Hash::make($donnees['mot_de_passe']);
        }

        $utilisateur->fill([
            'nom' => $donnees['nom'],
            'email' => $donnees['email'],
            'telephone' => $donnees['telephone'] ?? null,
            'localisation' => $donnees['localisation'] ?? null,
        ])->save();

        session(['user_nom' => $utilisateur->nom]);

        return redirect()->route('etudiant.profil')->with('success', 'Votre profil a été mis à jour.');
    }

    public function modifierPanier(Request $request, PanierService $panierService)
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $donnees = $request->validate([
            'plat_id' => ['required', 'integer'],
            'quantite' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $platId = (int) $donnees['plat_id'];
        if (! $panierService->definirQuantite($utilisateur, $platId, (int) $donnees['quantite'])) {
            return back()->with('error', 'Ce plat ne se trouve pas dans votre panier.');
        }

        return redirect()->route('etudiant.panier')->with('success', 'Votre panier a été mis à jour.');
    }

    public function retirerArticlePanier(int $platId, PanierService $panierService)
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        if (! $panierService->retirer($utilisateur, $platId)) {
            return back()->with('error', 'Ce plat ne se trouve pas dans votre panier.');
        }

        return redirect()->route('etudiant.panier')->with('success', 'Le plat a été retiré de votre panier.');
    }

    public function viderPanier(PanierService $panierService)
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $panierService->vider($utilisateur);

        return redirect()->route('etudiant.panier')->with('success', 'Votre panier a été vidé.');
    }

    public function passerCommande(Request $request, PanierService $panierService)
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $donnees = $request->validate([
            'mode_service' => ['required', Rule::in(['sur_place', 'livraison'])],
            'heure_arrivee' => ['nullable', 'date_format:H:i', 'required_if:mode_service,sur_place'],
            'adresse_livraison' => ['nullable', 'string', 'max:255', 'required_if:mode_service,livraison'],
            'mode_paiement' => ['required', Rule::in(['orange', 'mtn', 'cash', 'points'])],
            'numero_paiement' => ['nullable', 'string', 'max:20', 'required_if:mode_paiement,orange,mtn'],
            'utiliser_points' => ['nullable', 'boolean'],
        ]);

        $panier = $panierService->articles($utilisateur);
        if (empty($panier)) {
            return redirect()->route('etudiant.panier')->with('error', 'Votre panier est vide.');
        }

        $commande = DB::transaction(function () use ($panierService, $donnees, $utilisateur) {
            $utilisateur = Utilisateur::whereKey($utilisateur->id_utilisateur)->lockForUpdate()->firstOrFail();
            $panier = DB::table('panier')
                ->where('id_utilisateur', $utilisateur->id_utilisateur)
                ->lockForUpdate()
                ->get()
                ->mapWithKeys(fn (object $article) => [
                    (int) $article->id_plat => [
                        'id_plat' => (int) $article->id_plat,
                        'quantite' => (int) $article->quantite,
                    ],
                ])
                ->all();

            if (empty($panier)) {
                throw ValidationException::withMessages([
                    'panier' => 'Votre panier est vide.',
                ]);
            }

            $plats = Plat::whereIn('id_plat', array_keys($panier))->where('disponible', 1)->get()->keyBy('id_plat');

            if ($plats->count() !== count($panier)) {
                throw ValidationException::withMessages([
                    'panier' => 'Un ou plusieurs plats ne sont plus disponibles. Veuillez vérifier votre panier.',
                ]);
            }

            $sousTotal = 0;
            foreach ($panier as $id => $article) {
                $quantite = filter_var($article['quantite'] ?? null, FILTER_VALIDATE_INT);
                if ($quantite === false || $quantite < 1 || $quantite > 99) {
                    throw ValidationException::withMessages([
                        'panier' => 'La quantité d’un article de votre panier est invalide.',
                    ]);
                }

                $sousTotal += (float) $plats->get((int) $id)->prix * $quantite;
            }

            $pointsParReduction = (int) (DB::table('parametre_application')
                ->where('cle', 'points_pour_reduction')
                ->value('valeur') ?? 15);
            $montantParReduction = (int) (DB::table('parametre_application')
                ->where('cle', 'valeur_reduction')
                ->value('valeur') ?? 1000);
            $montantParPoint = (int) (DB::table('parametre_application')
                ->where('cle', 'fcfa_par_point')
                ->value('valeur') ?? 1000);

            $pointsUtilises = 0;
            $reduction = 0;
            if ($donnees['mode_paiement'] === 'points') {
                $pointsUtilises = $pointsParReduction > 0 && $montantParReduction > 0
                    ? (int) ceil($sousTotal / $montantParReduction) * $pointsParReduction
                    : 0;
                if ($pointsUtilises === 0) {
                    throw ValidationException::withMessages([
                        'mode_paiement' => 'Les règles de fidélité ne sont pas configurées correctement.',
                    ]);
                }
                if ($utilisateur->points_fidelite < $pointsUtilises) {
                    throw ValidationException::withMessages([
                        'mode_paiement' => 'Votre solde de points ne permet pas de régler cette commande.',
                    ]);
                }
                $reduction = $sousTotal;
            } elseif (! empty($donnees['utiliser_points'])) {
                if ($pointsParReduction <= 0 || $montantParReduction <= 0) {
                    throw ValidationException::withMessages([
                        'mode_paiement' => 'Les règles de fidélité ne sont pas configurées correctement.',
                    ]);
                }
                $tranches = min(
                    intdiv((int) $utilisateur->points_fidelite, $pointsParReduction),
                    intdiv((int) $sousTotal, $montantParReduction)
                );
                $pointsUtilises = $tranches * $pointsParReduction;
                $reduction = $tranches * $montantParReduction;
            }

            $montantTotal = max(0, $sousTotal - $reduction);
            $pointsAccumules = $montantParPoint > 0 ? (int) floor($montantTotal / $montantParPoint) : 0;

            $commande = Commande::create([
                'date_commande' => now(),
                'montant_total' => $montantTotal,
                'reduction' => $reduction,
                'points_accumules' => $pointsAccumules,
                'points_utilises' => $pointsUtilises,
                'statut' => 'en_attente',
                'mode_service' => $donnees['mode_service'],
                'heure_arrivee' => $donnees['mode_service'] === 'sur_place' ? $donnees['heure_arrivee'] : null,
                'adresse_livraison' => $donnees['mode_service'] === 'livraison' ? $donnees['adresse_livraison'] : null,
                'id_utilisateur' => $utilisateur->id_utilisateur,
            ]);

            foreach ($panier as $id => $article) {
                DB::table('contenir')->insert([
                    'id_commande' => $commande->id_commande,
                    'id_plat' => (int) $id,
                    'quantite' => (int) $article['quantite'],
                    'prix_unitaire' => $plats->get((int) $id)->prix,
                ]);
            }

            if ($pointsUtilises > 0) {
                $utilisateur->decrement('points_fidelite', $pointsUtilises);
            }
            if ($pointsAccumules > 0) {
                $utilisateur->increment('points_fidelite', $pointsAccumules);
                $validitePoints = (int) (DB::table('parametre_application')
                    ->where('cle', 'duree_validite_points')
                    ->value('valeur') ?? 12);

                PointFidelite::create([
                    'nombre_points' => $pointsAccumules,
                    'date_obtention' => now(),
                    'date_expiration' => now()->addMonths($validitePoints)->toDateString(),
                    'source' => 'commande',
                    'utilise' => false,
                    'id_utilisateur' => $utilisateur->id_utilisateur,
                    'id_commande' => $commande->id_commande,
                ]);
            }

            $modePaiement = match ($donnees['mode_paiement']) {
                'cash' => 'especes',
                'points' => 'points',
                default => 'mobile_money',
            };

            Paiement::create([
                'montant' => $montantTotal,
                'mode_paiement' => $modePaiement,
                'statut' => $modePaiement === 'points' ? 'reussi' : 'en_attente',
                'date_paiement' => now(),
                'reference' => 'CP-'.now()->format('Ymd').'-'.str_pad((string) $commande->id_commande, 4, '0', STR_PAD_LEFT),
                'id_commande' => $commande->id_commande,
            ]);

            $panierService->vider($utilisateur);

            return $commande;
        });

        return redirect()
            ->route('etudiant.commande.confirmation', $commande->id_commande)
            ->with('success', 'Votre commande a été enregistrée avec succès.');
    }

    public function confirmation($id)
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur instanceof RedirectResponse) {
            return $utilisateur;
        }

        $commande = Commande::where('id_utilisateur', $utilisateur->id_utilisateur)
            ->whereKey($id)
            ->firstOrFail();

        return view('etudiant.Confirmation', compact('utilisateur', 'commande'));
    }

    private function utilisateurConnecte(): Utilisateur|RedirectResponse
    {
        $utilisateur = Utilisateur::find(session('user_id'));

        if (! $utilisateur) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter pour accéder à votre espace étudiant.');
        }

        return $utilisateur;
    }

}
