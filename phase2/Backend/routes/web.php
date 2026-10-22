<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlatController;
use App\Http\Controllers\CommandeController;
use App\Models\Offre;
use App\Models\Plat;
use App\Http\Controllers\EmployeController;

// ==========================================
// PAGE D'ACCUEIL
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('accueil');

// Afficher le tableau de bord étudiant
Route::view('/etudiant', 'etudiant.index')->name('etudiant.index');

// Afficher la page Commander
Route::view('/etudiant/commander', 'etudiant.Commander')->name('etudiant.commander');

    // Afficher la page Mes commandes
Route::view('/etudiant/mes-commandes', 'etudiant.Mes_commandes')->name('etudiant.commandes');

// Afficher la page Fidélité
Route::view('/etudiant/fidelite', 'etudiant.Fidelite')->name('etudiant.fidelite');

// Afficher la page Réclamations
Route::view('/etudiant/reclamations', 'etudiant.Reclamations')->name('etudiant.reclamations');

// Afficher le formulaire de nouvelle réclamation
Route::view('/etudiant/nouvelle-reclamation','etudiant.Nouvelle_reclamation')->name('etudiant.nouvelle-reclamation');

// ==========================================
// AUTHENTIFICATION (Connexion & Inscription)
// ==========================================
// Afficher la page de connexion
Route::view('/connexion', 'connexion')->name('connexion');

// Traiter la soumission du formulaire de connexion
Route::post('/connexion', [UtilisateurController::class, 'connexion'])->name('login.post');

// Afficher la page d'inscription
Route::get('/inscription', function(){
    return view('inscription');
})->name('inscription');

// Traiter la tentative d'inscription
Route::post('/inscription', [UtilisateurController::class, 'inscription'])->name('register.post');

// ==========================================
// MOT DE PASSE OUBLIÉ ET REINITIALISATION
// ==========================================
Route::get('/mot-de-passe-oublie', [UtilisateurController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/mot-de-passe-oublie', [UtilisateurController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/reinitialiser-mot-de-passe/{token}', [UtilisateurController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reinitialiser-mot-de-passe', [UtilisateurController::class, 'resetPassword'])->name('password.update');

// ==========================================
// GESTION DES COMMANDES & PANIER
// ==========================================
Route::post('/commande/ajouter-plat', [CommandeController::class, 'ajouterPlat'])->name('commande.ajouter');

// ==========================================
// MENU & PROMOTIONS (JSON provisoire ou Vues)
// ==========================================
Route::get('/menu', function() {
    $plats = Plat::all();
    return response()->json([
        'success' => true,
        'message' => 'Liste de tous les plats',
        'data' => $plats
    ]);
})->name('menu.index');

Route::get('/promos', function() {
    $offres = Offre::all();
    return response()->json([
        'success' => true,
        'message' => 'Liste des promotions et événements',
        'data' => $offres
    ]);
})->name('promos.index');

// ==========================================
// DÉCONNEXION
// ==========================================
Route::get('/deconnexion', function() {
    session()->forget(['user_id', 'user_nom']);
    return redirect()->route('connexion')->with('success', 'Vous êtes déconnecté.');
})->name('deconnexion');

// Confirmation mot de passe mis à jour
Route::view('/mot-de-passe-modifie', 'password-updated')->name('password.updated');

// ==========================================
// ESPACE EMPLOYÉ (Back-Office)
// ==========================================
Route::prefix('employe')->group(function () {
    Route::get('/dashboard', [EmployeController::class, 'dashboard'])->name('employe.dashboard');
    Route::get('/commandes', [EmployeController::class, 'commandes'])->name('employe.commandes');
    Route::get('/gestion-menu', [EmployeController::class, 'gestionMenu'])->name('employe.gestion-menu');
    Route::get('/reclamations', [EmployeController::class, 'reclamations'])->name('employe.reclamations');
    Route::get('/statistiques', [EmployeController::class, 'statistiques'])->name('employe.statistiques');
    
    Route::post('/reclamation/repondre', function(Request $request) {
        return back()->with('success', 'Réponse envoyée avec succès !');
    })->name('employe.reclamation.repondre');
});

Route::post('/promo/ajouter', function() { return back(); })->name('promo.store');
Route::post('/evenement/ajouter', function() { return back(); })->name('evenement.store');
Route::delete('/plat/{id}', [PlatController::class, 'deletePlat'])->name('plat.delete');

