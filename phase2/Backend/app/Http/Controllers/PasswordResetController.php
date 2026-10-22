<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;

class PasswordResetController extends Controller
{
    /**
     * Étape 1 : Demande d'envoi du lien de réinitialisation par e-mail
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Envoi du lien via le gestionnaire de mots de passe de Laravel
        $status = Password::sendResetLink($request->only('email'));

        // Par sécurité (conforme à la maquette), on renvoie un message neutre 
        // pour ne pas divulguer si l'e-mail existe ou non dans la base de données.
        return response()->json([
            'success' => true,
            'message' => 'Si un compte correspond à cette adresse, un lien de réinitialisation vient d\'être envoyé. Il est valable 5 minutes.'
        ]);
    }

    /**
     * Validation du token et mise à jour du nouveau mot de passe
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required', 
                'string', 
                'min:6', 
                'regex:/[A-Z]/', // Au moins une majuscule (exigé par le cahier des charges)
                'regex:/\d/'     // Au moins un chiffre (exigé par le cahier des charges)
            ],
        ]);

        // Tentative de réinitialisation
        $status = Password::reset(
            $request->only('email', 'password', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json([
                'success' => true, 
                'message' => 'Votre mot de passe a été réinitialisé avec succès ! Vous pouvez vous connecter.'
              ])
            : response()->json([
                'success' => false, 
                'message' => 'Ce lien de réinitialisation est invalide ou a expiré.'
              ], 400);
    }
}
