<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UtilisateurController extends Controller
{
    // ==========================================
    // 1. AUTHENTIFICATION & INSCRIPTION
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

    // Connexion ou Inscription via Google
    public static function googleRegistrationOrLogin($googleEmail, $googleNom, $role)
    {
        try {
            $user = Utilisateur::where('email', $googleEmail)->first();

            if ($user) {
                return $user->toArray();
            } else {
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

                $newUser = Utilisateur::create([
                    'nom' => $googleNom,
                    'email' => $googleEmail,
                    'mot_de_passe' => Hash::make(uniqid()),
                    'telephone' => '',
                    'role' => $role,
                    'statut_compte' => 'actif',
                    'date_inscription' => now(),
                    'localisation' => null,
                    'points_fidelite' => 0,
                    'code_parrainage' => $code_parrainage_final
                ]);

                return $newUser ? $newUser->toArray() : false;
            }
        } catch (\Exception $e) {
            return false;
        }
    }


    // ==========================================
    // 2. FONCTIONS MÉTIERS SPÉCIFIQUES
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


    // ==========================================
    // 3. APPLICATION DU CRUD CLASSIQUE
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