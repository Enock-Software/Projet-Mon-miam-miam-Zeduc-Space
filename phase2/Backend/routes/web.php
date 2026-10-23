<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlatController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ReclamationController;
use App\Http\Controllers\AdminController;

// ==========================================
// PAGE D'ACCUEIL
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('accueil');

// ==========================================
// ESPACE ÉTUDIANT
// ==========================================
Route::get('/etudiant', [EtudiantController::class, 'index'])->name('etudiant.index');
Route::get('/etudiant/commander', [EtudiantController::class, 'commander'])->name('etudiant.commander');
Route::get('/etudiant/mes-commandes', [EtudiantController::class, 'commandes'])->name('etudiant.commandes');
Route::delete('/etudiant/commandes/{id}', [EtudiantController::class, 'supprimerCommande'])->name('etudiant.commandes.supprimer');
Route::get('/etudiant/fidelite', [EtudiantController::class, 'fidelite'])->name('etudiant.fidelite');
Route::get('/etudiant/reclamations', [EtudiantController::class, 'reclamations'])->name('etudiant.reclamations');
Route::get('/etudiant/nouvelle-reclamation', [EtudiantController::class, 'nouvelleReclamation'])->name('etudiant.nouvelle-reclamation');
Route::post('/etudiant/reclamations', [ReclamationController::class, 'store'])->name('etudiant.reclamation.store');
Route::get('/etudiant/panier', [EtudiantController::class, 'panier'])->name('etudiant.panier');
Route::post('/etudiant/panier', [EtudiantController::class, 'modifierPanier'])->name('etudiant.panier.modifier');
Route::delete('/etudiant/panier/{platId}', [EtudiantController::class, 'retirerArticlePanier'])->name('etudiant.panier.retirer');
Route::post('/etudiant/panier/vider', [EtudiantController::class, 'viderPanier'])->name('etudiant.panier.vider');
Route::get('/etudiant/paiement', [EtudiantController::class, 'paiement'])->name('etudiant.paiement');
Route::post('/etudiant/commande', [EtudiantController::class, 'passerCommande'])->name('etudiant.commande.store');
Route::get('/etudiant/commandes/{id}/confirmation', [EtudiantController::class, 'confirmation'])->name('etudiant.commande.confirmation');
Route::get('/etudiant/parrainage', [EtudiantController::class, 'parrainage'])->name('etudiant.parrainage');
Route::get('/etudiant/profil', [EtudiantController::class, 'profil'])->name('etudiant.profil');
Route::put('/etudiant/profil', [EtudiantController::class, 'mettreAJourProfil'])->name('etudiant.profil.update');

// ==========================================
// AUTHENTIFICATION (Connexion & Inscription)
// ==========================================
Route::get('/connexion', [UtilisateurController::class, 'showConnexionForm'])->name('connexion');
Route::post('/connexion', [UtilisateurController::class, 'connexion'])->name('login.post');

Route::get('/inscription', [UtilisateurController::class, 'showInscriptionForm'])->name('inscription');
Route::post('/inscription', [UtilisateurController::class, 'inscription'])->name('register.post');

// ==========================================
// MOT DE PASSE OUBLIÉ ET RÉINITIALISATION
// ==========================================
Route::get('/mot-de-passe-oublie', [UtilisateurController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/mot-de-passe-oublie', [UtilisateurController::class, 'sendResetLinkEmail'])
    ->middleware('throttle:5,1')
    ->name('password.email');
Route::view('/mot-de-passe-oublie/envoye', 'email-sent')->name('password.email.sent');

Route::get('/reinitialiser-mot-de-passe/{token}', [UtilisateurController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reinitialiser-mot-de-passe', [UtilisateurController::class, 'resetPassword'])->name('password.update');
Route::view('/mot-de-passe-modifie', 'password-updated')->name('password.updated');

// ==========================================
// GESTION DES COMMANDES & PANIER
// ==========================================
Route::post('/commande/ajouter-plat', [CommandeController::class, 'ajouterPlat'])->name('commande.ajouter');
Route::post('/employe/plats', [PlatController::class, 'storeFromEmploye'])->name('plat.store');

// ==========================================
// MENU ET OFFRES (PAGES WEB)
// ==========================================
Route::get('/menu', [HomeController::class, 'menu'])->name('menu.index');
Route::get('/promos', [HomeController::class, 'promotions'])->name('promos.index');

// ==========================================
// DÉCONNEXION
// ==========================================
Route::get('/deconnexion', function () {
    session()->forget(['user_id', 'user_nom', 'user_role', 'panier']);
    return redirect()->route('connexion')->with('success', 'Vous êtes déconnecté.');
})->name('deconnexion');

// ==========================================
// ESPACE EMPLOYÉ (Back-Office)
// ==========================================
Route::prefix('employe')->group(function () {
    Route::get('/dashboard', [EmployeController::class, 'dashboard'])->name('employe.dashboard');
    Route::get('/commandes', [EmployeController::class, 'commandes'])->name('employe.commandes');
    Route::post('/commandes/{id}/statut', [EmployeController::class, 'changerStatutCommande'])->name('employe.commandes.statut');
    Route::get('/gestion-menu', [EmployeController::class, 'gestionMenu'])->name('employe.gestion-menu');
    Route::get('/reclamations', [EmployeController::class, 'reclamations'])->name('employe.reclamations');
    Route::get('/statistiques', [EmployeController::class, 'statistiques'])->name('employe.statistiques');

    Route::post('/reclamation/repondre', [ReclamationController::class, 'repondreDepuisEspaceEmploye'])->name('employe.reclamation.repondre');
});

//Pour l'administrateur
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/supervision', [AdminController::class, 'supervision'])->name('admin.supervision');
    Route::get('/parametres-fidelite', [AdminController::class, 'fidelite'])->name('admin.fidelite');
    Route::post('/parametres-fidelite', [AdminController::class, 'enregistrerFidelite'])->name('admin.fidelite.update');
    Route::get('/employes', [AdminController::class, 'employes'])->name('admin.employes');
    Route::post('/employes', [AdminController::class, 'creerEmploye'])->name('admin.employes.store');
    Route::patch('/employes/{id}/statut', [AdminController::class, 'changerStatutEmploye'])->name('admin.employes.statut');
    Route::get('/profil', [AdminController::class, 'profil'])->name('admin.profil');
    Route::get('/profil', [AdminController::class, 'profil'])->name('admin.profil');
    Route::put('/profil', [AdminController::class, 'updateProfil'])->name('admin.profil.update'); // Ajoute cette lign
});

Route::post('/promo/ajouter', [OffreController::class, 'storePromotion'])->name('promo.store');
Route::post('/evenement/ajouter', [OffreController::class, 'storeEvenement'])->name('evenement.store');
Route::delete('/plat/{id}', [PlatController::class, 'deletePlat'])->name('plat.delete');