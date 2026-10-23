<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\PlatController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\ReclamationController;
<<<<<<< HEAD
=======
use App\Http\Controllers\PasswordResetController;
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
use App\Models\Paiement;

/*

| API Routes
| Toutes ces routes seront préfixées par "/api" 
| (ex: http://127.0.0.1:8000/api/plats)
*/

// --- UTILISATEURS ---
Route::prefix('utilisateurs')->group(function () {
    Route::post('/register', [UtilisateurController::class, 'createUser']);
    Route::get('/{id}', [UtilisateurController::class, 'readUser']);
    Route::put('/{id}', [UtilisateurController::class, 'updateUser']);
    Route::delete('/{id}', [UtilisateurController::class, 'deleteUser']);
});

// --- PLATS ---
Route::prefix('plats')->group(function () {
    Route::get('/', [PlatController::class, 'index']);
    Route::get('/menu-du-jour', [PlatController::class, 'getMenuDuJour']);
    Route::post('/', [PlatController::class, 'createPlat']);
    Route::get('/{id}', [PlatController::class, 'readPlat']);
    Route::put('/{id}', [PlatController::class, 'updatePlat']);
    Route::delete('/{id}', [PlatController::class, 'deletePlat']);
});

// --- COMMANDES ---
Route::prefix('commandes')->group(function () {
    Route::get('/', [CommandeController::class, 'index']);
    Route::post('/', [CommandeController::class, 'createCommande']);
    Route::get('/{id}', [CommandeController::class, 'readCommande']);
    Route::put('/{id}', [CommandeController::class, 'updateCommande']);
    Route::delete('/{id}', [CommandeController::class, 'deleteCommande']);
});

// --- COMMENTAIRES ---
Route::prefix('commentaires')->group(function () {
    Route::get('/', [CommentaireController::class, 'index']);
    Route::post('/', [CommentaireController::class, 'createCommentaire']);
    Route::get('/plat/{id_plat}', [CommentaireController::class, 'getCommentairesParPlat']);
    Route::get('/plat/{id_plat}/moyenne', [CommentaireController::class, 'getNoteMoyennePlat']);
    Route::get('/{id}', [CommentaireController::class, 'readCommentaire']);
    Route::put('/{id}', [CommentaireController::class, 'updateCommentaire']);
    Route::delete('/{id}', [CommentaireController::class, 'deleteCommentaire']);
});

// --- PAIEMENTS ---
Route::prefix('paiements')->group(function () {
    Route::get('/', [PaiementController::class, 'index']);
    Route::post('/', [PaiementController::class, 'createPaiement']);
    Route::get('/{id}', [PaiementController::class, 'readPaiement']);
    Route::put('/{id}', [PaiementController::class, 'updatePaiement']);
    Route::delete('/{id}', [PaiementController::class, 'deletePaiement']);
});

// --- OFFRES ---
Route::prefix('offres')->group(function () {
    Route::get('/', [OffreController::class, 'index']);
    Route::get('/actives', [OffreController::class, 'getOffresActives']);
    Route::post('/', [OffreController::class, 'createOffre']);
    Route::get('/{id}', [OffreController::class, 'readOffre']);
    Route::put('/{id}', [OffreController::class, 'updateOffre']);
    Route::delete('/{id}', [OffreController::class, 'deleteOffre']);
});

// --- RECLAMATIONS ---
Route::prefix('reclamations')->group(function () {
    Route::get('/', [ReclamationController::class, 'index']);
    Route::post('/', [ReclamationController::class, 'createReclamation']);
    Route::get('/{id}', [ReclamationController::class, 'readReclamation']);
    Route::put('/{id}', [ReclamationController::class, 'updateReclamation']);
    Route::delete('/{id}', [ReclamationController::class, 'deleteReclamation']);
});

// Les routes faites pour le traitement de la commande ainsi que le système de paiement
//L'utilisateur valide son panier et choisit son mode de paiement
Route::post('/commandes/{id}/payer', [PaiementController::class, 'traiterPaiement']);

//L'employé confirme que le paiement a bien été reçu
Route::post('/commandes/{id}/paiement/valider', [PaiementController::class, 'confirmerReceptionPaiement']);

// Route pour demander l'envoi du lien de réinitialisation
<<<<<<< HEAD
Route::post('/password/email', [UtilisateurController::class, 'sendResetLinkEmail']);

// Route pour soumettre le nouveau mot de passe avec le token
Route::post('/password/reset', [UtilisateurController::class, 'resetPassword']);
=======
Route::post('/password/email', [PasswordResetController::class, 'sendResetLink']);

// Route pour soumettre le nouveau mot de passe avec le token
Route::post('/password/reset', [PasswordResetController::class, 'resetPassword']);
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
