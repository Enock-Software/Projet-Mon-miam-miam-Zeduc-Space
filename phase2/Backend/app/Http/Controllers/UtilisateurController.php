<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; //Pour récupérer les données saisies par l'utilisateur
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
<<<<<<< HEAD
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Illuminate\Validation\Rule;
=======
use Illuminate\Support\Str;
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027

class UtilisateurController extends Controller
{
    // ==========================================
    // AUTHENTIFICATION & INSCRIPTION
    // ==========================================

    // Authentification ou login
    public static function login($email, $password)
    {
        try {
            $user = Utilisateur::where('email', $email)->first();

            if ($user) {
                // Utilisation de Hash de Laravel pour vérifier le mot de passe haché
                if (Hash::check($password, $user->mot_de_passe)) {
                    return $user->toArray();
                }
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    // Inscription (Étudiant, personnel ou autre)
    public static function registration($prenom, $nom, $email, $telephone, $mot_de_passe, $role, $code_parrainage = null)
    {
        try {
            // Vérification des doublons d'email
            $existingUser = Utilisateur::where('email', $email)->first();
            if ($existingUser) {
                return "Erreur : Cet e-mail est déjà associé à un compte.";
            }

            $nomComplet = trim($prenom . ' ' . $nom);
            
            // Génération d'un code de parrainage unique si c'est un étudiant
            $code_parrainage_final = null;
            if ($role === 'etudiant') {
                do {
                    $lettres1 = chr(rand(65, 90)) . chr(rand(65, 90)) . chr(rand(65, 90));
                    $chiffre1 = rand(0, 9);
                    $lettre2 = chr(rand(65, 90));
                    $chiffre2 = rand(0, 9);
                    $codeUnique = $lettres1 . $chiffre1 . $lettre2 . $chiffre2;

                    $verifyCode = Utilisateur::where('code_parrainage', $codeUnique)->first();
                } while ($verifyCode);

                $code_parrainage_final = $codeUnique;
            }

            // Création de l'utilisateur avec Eloquent
            $user = Utilisateur::create([
                'nom' => $nomComplet,
                'email' => $email,
                'mot_de_passe' => Hash::make($mot_de_passe),
                'telephone' => $telephone,
                'role' => $role,
                'statut_compte' => 'actif',
                'date_inscription' => now(),
                'localisation' => null,
                'points_fidelite' => 0,
                'code_parrainage' => $code_parrainage_final
            ]);

            return $user ? true : false;

        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Fonctions ajoutées pendant l'intégration du Frontend
     */

<<<<<<< HEAD
    public function showConnexionForm()
    {
        return view('connexion', $this->reglesFidelite());
    }

    public function showInscriptionForm()
    {
        return view('inscription', $this->reglesFidelite());
    }

    private function reglesFidelite(): array
    {
        return [
            'pointsPourReduction' => (int) (DB::table('parametre_application')
                ->where('cle', 'points_pour_reduction')
                ->value('valeur') ?? 15),
            'montantReduction' => (int) (DB::table('parametre_application')
                ->where('cle', 'valeur_reduction')
                ->value('valeur') ?? 1000),
        ];
    }

    // CONNEXION
    public function connexion(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'mot_de_passe' => 'required'
        ]);

        // Recherche de l'utilisateur par e-mail
        $user = Utilisateur::where('email', $request->email)->first();

        // Vérification du mot de passe
        if ($user && $user->statut_compte === 'actif' && Hash::check($request->mot_de_passe, $user->mot_de_passe)) {
            // Enregistrer la session utilisateur
            session(['user_id' => $user->id_utilisateur, 'user_nom' => $user->nom, 'user_role' => $user->role]); //On stocke l'id, le nom ainsi que le rôle de l'utilsiateur qui se connecte ici
            
            //On redirige selon le rôle présent dans la BDD
            switch ($user->role) {
                case 'admin':
                case 'gerant':
                    return redirect()->route('admin.dashboard')->with('success', 'Bienvenue, ' . $user->nom . ' !');

                case 'employe':
                    return redirect()->route('employe.dashboard')->with('success', 'Bienvenue dans l\'espace staff, ' . $user->nom . ' !');
                
                case 'etudiant':
                default:
                    return redirect()->route('etudiant.index')->with('success', 'Bienvenue, ' . $user->nom . ' !');
            }
        }

        return back()->with('error', 'Adresse e-mail ou mot de passe incorrect.');
    }

=======
    // CONNEXION
    public function connexion(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'mot_de_passe' => 'required'
        ]);

        // Recherche de l'utilisateur par e-mail
        $user = Utilisateur::where('email', $request->email)->first();

        // Vérification du mot de passe
        if ($user && Hash::check($request->mot_de_passe, $user->mot_de_passe)) {
            // Enregistrer la session utilisateur
            session(['user_id' => $user->id_utilisateur, 'user_nom' => $user->nom, 'user_role' => $user->role]); //On stocke l'id, le nom ainsi que le rôle de l'utilsiateur qui se connecte ici
            
            //On redirige selon le rôle présent dans la BDD
            switch ($user->role) {
                case 'admin': //A faire plus tard, une fois les deux interfaces terminées
                case 'gerant'://A faire plus tard, une fois les deux interfaces terminées
                case 'employe':
                    return redirect()->route('employe.dashboard')->with('success', 'Bienvenue dans l\'espace staff, ' . $user->nom . ' !');
                
                case 'etudiant':
                default:
                    return redirect()->route('accueil')->with('success', 'Bienvenue, ' . $user->nom . ' !');
            }
        }

        return back()->with('error', 'Adresse e-mail ou mot de passe incorrect.');
    }

>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    // INSCRIPTION ET GENERATION DU CODE PARRAINAGE
    //============================================
    /**
     * Génère un code au format : 3 LETTRES + 1 CHIFFRE + 1 LETTRE + 1 CHIFFRE (ex: ABC1D2)
     */
    private function genererCodeParrainageFormat()
    {
        $lettres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $chiffres = '0123456789';

        $p1 = $lettres[rand(0, 25)] . $lettres[rand(0, 25)] . $lettres[rand(0, 25)]; // 3 lettres
        $p2 = $chiffres[rand(0, 9)];                                                 // 1 chiffre
        $p3 = $lettres[rand(0, 25)];                                                 // 1 lettre
        $p4 = $chiffres[rand(0, 9)];                                                 // 1 chiffre

        return $p1 . $p2 . $p3 . $p4;
    }

    /**
     * Génère un code unique garanti non présent en BDD
     */
    private function genererCodeParrainageUnique()
    {
        do {
            $code = $this->genererCodeParrainageFormat();
        } while (Utilisateur::where('code_parrainage', $code)->exists());

        return $code;
    }

    /**
     * Traitement de l'inscription
     */
    public function inscription(Request $request)
    {
        $request->validate([
            'prenom' => 'required|string|max:100',
            'nom' => 'required|string|max:100',
            'email' => 'required|email|unique:utilisateur,email',
            'telephone' => 'required|string',
            'mot_de_passe' => 'required|min:6|confirmed',
<<<<<<< HEAD
            'role' => ['required', Rule::in(['etudiant'])],
            'code_parrainage' => ['nullable', 'string', 'max:20', Rule::exists('utilisateur', 'code_parrainage')],
=======
            'role' => 'required|string',
            'code_parrainage' => 'nullable|string', // Code du parrain (ami)
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
        ]);

        // Recherche du parrain si un code a été renseigné
        $parrain = null;
        if ($request->filled('code_parrainage')) {
            $parrain = Utilisateur::where('code_parrainage', strtoupper($request->code_parrainage))->first();
        }

        // Génération automatique du code propre à ce nouvel utilisateur
        $monCodeUnique = $this->genererCodeParrainageUnique();

        // Création de l'utilisateur
        $nomComplet = trim($request->prenom . ' ' . $request->nom);

<<<<<<< HEAD
        $user = DB::transaction(function () use ($nomComplet, $request, $parrain, $monCodeUnique) {
            $nouvelUtilisateur = Utilisateur::create([
                'nom' => $nomComplet,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'mot_de_passe' => Hash::make($request->mot_de_passe),
                'role' => 'etudiant',
                'statut_compte' => 'actif',
                'date_inscription' => now(),
                'points_fidelite' => 0,
                'code_parrainage' => $monCodeUnique,
            ]);

            if ($parrain) {
                DB::table('parrainer')->insert([
                    'id_filleul' => $nouvelUtilisateur->id_utilisateur,
                    'id_parrain' => $parrain->id_utilisateur,
                    'date_parrainage' => now(),
                    'recompense_obtenue' => false,
                ]);
            }

            return $nouvelUtilisateur;
        });

        session(['user_id' => $user->id_utilisateur, 'user_nom' => $user->nom, 'user_role' => $user->role]);

        return redirect()->route('etudiant.index')->with('success', "Compte créé ! Votre code de parrainage attribué est : $monCodeUnique");
=======
        $user = Utilisateur::create([
            'nom' => $nomComplet,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'mot_de_passe' => Hash::make($request->mot_de_passe),
            'role' => $request->role,
            'points_fidelite' => $parrain ? 5 : 0, // Bonus de bienvenue si parrainé
            'code_parrainage' => $monCodeUnique,   // Son propre code généré au format 3L1C1L1C
        ]);

        // Attribution des points au parrain s'il existe
        if ($parrain) {
            $parrain->increment('points_fidelite', 15);
        }

        session(['user_id' => $user->id_utilisateur, 'user_nom' => $user->nom]);

        return redirect()->route('login')->with('success', "Compte créé ! Votre code de parrainage attribué est : $monCodeUnique");
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    }

    // ==========================================
    // FONCTIONS MÉTIERS SPÉCIFIQUES
    // ==========================================

    // Gestion des comptes employés (Admin / Gérant)
    public static function gererCompteEmploye($adminRole, $action, $id_utilisateur = null, $data = [])
    {
        try {
            if ($adminRole !== 'admin' && $adminRole !== 'gerant') {
                return "Erreur : Accès refusé. Seuls l'administrateur et le gérant peuvent gérer les comptes employés.";
            }

            if ($action === 'creer') {
                $nom = $data['nom'] ?? '';
                $email = $data['email'] ?? '';
                $mot_de_passe = $data['mot_de_passe'] ?? '';
                $telephone = $data['telephone'] ?? '';
                $role = $data['role'] ?? 'employe';

                if ($role === 'etudiant') {
                    return "Erreur : Un employé ne peut pas être un étudiant.";
                }

                $existingUser = Utilisateur::where('email', $email)->first();
                if ($existingUser) {
                    return "Erreur : Cet e-mail est déjà associé à un compte.";
                }

                $user = Utilisateur::create([
                    'nom' => $nom,
                    'email' => $email,
                    'mot_de_passe' => Hash::make($mot_de_passe),
                    'telephone' => $telephone,
                    'role' => $role,
                    'statut_compte' => 'actif',
                    'date_inscription' => now(),
                    'localisation' => null,
                    'points_fidelite' => 0,
                    'code_parrainage' => null
                ]);

                return $user ? true : "Erreur lors de la création du compte employé.";

            } elseif ($action === 'modifier') {
                if (!$id_utilisateur) {
                    return "Erreur : ID utilisateur manquant pour la modification.";
                }

                $user = Utilisateur::find($id_utilisateur);
                if (!$user) return "Erreur : Utilisateur introuvable.";

                $success = $user->update([
                    'nom' => $data['nom'] ?? $user->nom,
                    'email' => $data['email'] ?? $user->email,
                    'telephone' => $data['telephone'] ?? $user->telephone,
                    'role' => $data['role'] ?? $user->role
                ]);

                return $success ? true : "Erreur lors de la modification du compte.";

            } elseif ($action === 'desactiver') {
                if (!$id_utilisateur) {
                    return "Erreur : ID utilisateur manquant pour la désactivation.";
                }

                $user = Utilisateur::find($id_utilisateur);
                if (!$user) return "Erreur : Utilisateur introuvable.";

                $success = $user->update(['statut_compte' => 'inactif']);

                return $success ? true : "Erreur lors de la désactivation du compte.";
            }

            return "Erreur : Action non reconnue.";

        } catch (\Exception $e) {
            return false;
        }
    }

    // Enregistrement du consentement aux cookies
    public static function verifierConsentementCookie($id_utilisateur, $accepte)
    {
        try {
            $user = Utilisateur::find($id_utilisateur);
            if (!$user) return "Erreur : Utilisateur introuvable.";

            $success = $user->update([
                'consentement_cookie' => $accepte ? 1 : 0
            ]);

            return $success ? true : "Erreur lors de l'enregistrement du consentement.";
        } catch (\Exception $e) {
            return false;
        }
    }

    // Traçage des modifications dans la table 'modifier'
    public static function modifierParametreApp($id_utilisateur, $id_parametre, $nouvelle_valeur)
    {
        try {
            // Utilisation de la table pivot/liaison 'modifier' via le Query Builder de Laravel
            $success = DB::table('modifier')->insert([
                'id_utilisateur' => $id_utilisateur,
                'id_parametre' => $id_parametre,
                'nouvelle_valeur' => $nouvelle_valeur,
                'date_modification' => now()
            ]);

            return $success ? true : "Erreur lors de la mise à jour du paramètre.";
        } catch (\Exception $e) {
            return false;
        }
    }

    // Affiche la vue du formulaire de mot de passe oublié
    public function showLinkRequestForm()
    {
        return view('forgotten-password');
    }

    // Traite l'envoi du lien de réinitialisation
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
<<<<<<< HEAD
            'email' => ['required', 'email'],
        ]);

        $email = Str::lower($request->email);
        $utilisateur = Utilisateur::where('email', $email)->first();
        if ($utilisateur) {
            $token = Str::random(64);
            DB::table('utilisateur_password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($token), 'created_at' => now()]
            );

            $url = route('password.reset.form', ['token' => $token, 'email' => $email]);
            try {
                Mail::raw(
                    "Pour choisir un nouveau mot de passe, ouvrez ce lien (valide 60 minutes) :\n\n".$url,
                    fn ($message) => $message->to($email)->subject('Réinitialisation de votre mot de passe')
                );
            } catch (TransportExceptionInterface) {
                DB::table('utilisateur_password_reset_tokens')->where('email', $email)->delete();
                Log::error('Échec de l’envoi du lien de réinitialisation.');

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Le service e-mail est indisponible. Vérifiez sa configuration puis réessayez.',
                    ], 503);
                }

                return back()->withInput()->withErrors([
                    'email' => 'Le service e-mail est indisponible. Vérifiez sa configuration puis réessayez.',
                ]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Si un compte correspond à cette adresse, un lien de réinitialisation vient d’être envoyé.',
            ]);
        }

        return redirect()->route('password.email.sent')
            ->with('status', 'Si un compte correspond à cette adresse, un lien de réinitialisation vient d’être envoyé.');
=======
            'email' => 'required|email|exists:utilisateur,email'
        ]);

        // On stocke l'email en session pour pouvoir le renvoyer si besoin
        session(['reset_email' => $request->email]);

        //On redirige vers la vue email-sent.blade.php
        return view('email-sent');
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    }

    //On affiche le formulaire de création d'un nouveau mot de passe après clic sur le lien
    public function showResetForm(Request $request, $token = null)
    {
<<<<<<< HEAD
        $email = Str::lower((string) $request->query('email'));
        $reset = DB::table('utilisateur_password_reset_tokens')->where('email', $email)->first();
        if (! $reset || ! Hash::check((string) $token, $reset->token)
            || ! $reset->created_at
            || Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Ce lien de réinitialisation est invalide ou a expiré.']);
        }

        return view('reset-password', compact('token', 'email'));
=======
        return view('reset-password', ['token' => $token]);
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    }

    // Traite la mise à jour effective du mot de passe en BDD
    public function resetPassword(Request $request)
    {
        $request->validate([
<<<<<<< HEAD
            'email' => ['required', 'email'],
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/[A-Z]/', 'regex:/\d/'],
        ]);

        $email = Str::lower($request->email);
        $resetSucceeded = DB::transaction(function () use ($email, $request) {
            $reset = DB::table('utilisateur_password_reset_tokens')
                ->where('email', $email)
                ->lockForUpdate()
                ->first();
            if (! $reset || ! Hash::check($request->token, $reset->token)
                || ! $reset->created_at
                || Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
                return false;
            }

            $utilisateur = Utilisateur::where('email', $email)->first();
            if (! $utilisateur) {
                return false;
            }

            $utilisateur->update(['mot_de_passe' => Hash::make($request->password)]);
            DB::table('utilisateur_password_reset_tokens')->where('email', $email)->delete();

            return true;
        });
        if (! $resetSucceeded) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ce lien de réinitialisation est invalide ou a expiré.'], 422);
            }

            return redirect()->route('password.request')
                ->withErrors(['email' => 'Ce lien de réinitialisation est invalide ou a expiré.']);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Votre mot de passe a été mis à jour avec succès.']);
=======
            'email' => 'required|email|exists:utilisateur,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Utilisateur::where('email', $request->email)->first();
        if ($user) {
            $user->update([
                'mot_de_passe' => Hash::make($request->password)
            ]);
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
        }

        return redirect()->route('connexion')->with('success', 'Votre mot de passe a été mis à jour avec succès.');
    }

    // ==========================================
    // APPLICATION DU CRUD CLASSIQUE
    // ==========================================

    public function createUser(Request $request)
    {
        return Utilisateur::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->mot_de_passe),
            'telephone' => $request->telephone,
            'role' => $request->role,
            'statut_compte' => $request->statut_compte,
            'date_inscription' => $request->date_inscription,
            'localisation' => $request->localisation,
            'points_fidelite' => $request->points_fidelite,
            'code_parrainage' => $request->code_parrainage,
        ]);
    }

    public function readUser($id_utilisateur)
    {
        return Utilisateur::find($id_utilisateur);
    }

    public function updateUser(Request $request, $id_utilisateur)
    {
        $user = Utilisateur::find($id_utilisateur);
        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        $data = [
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'role' => $request->role,
            'statut_compte' => $request->statut_compte,
            'date_inscription' => $request->date_inscription,
            'localisation' => $request->localisation,
            'points_fidelite' => $request->points_fidelite,
            'code_parrainage' => $request->code_parrainage,
        ];

        // Mettre à jour le mot de passe seulement s'il est fourni
        if ($request->filled('mot_de_passe')) {
            $data['mot_de_passe'] = Hash::make($request->mot_de_passe);
        }

        $user->update($data);
        return $user;
    }

    public function deleteUser($id_utilisateur)
    {
        $user = Utilisateur::find($id_utilisateur);
        if ($user) {
            $user->delete();
            return response()->json(['message' => 'Utilisateur supprimé avec succès']);
        }
        return response()->json(['message' => 'Utilisateur non trouvé'], 404);
    }
}