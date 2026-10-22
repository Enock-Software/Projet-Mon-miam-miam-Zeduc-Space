<?php 
    require 'includes/config.php';
    require 'includes/db.php';
    require 'models/commande.php';
    require 'models/paiement.php';
    require 'models/plat.php';
    require 'models/point_fidelite.php';
    require 'models/reclamation.php';
    require 'models/utilisateur.php';


    //Test de création d'un utilisateur poru la fonction CRUD : createUser
    // $user = new utilisateur(null, '', '', '', '', '', '', '', '', 0, '');
    // $user->createUser(
    //     'ABOUI Nathan',
    //     'nathan@example.com',
    //     '1234@acef',
    //     '654082854',
    //     'etudiant',
    //     'actif',
    //     date('Y-m-d H:i:s'),
    //     'Résidence Lotus Douala',
    //     0,
    //     'CIA3T6'
    //     //L'email et le code parrainage ne doivent pas être déjà présents dans la BDD, il faut les changer pour en écrire un autre
    // );

    // echo "Test de création réussi!";

    //Test de connexion utilisateur pour la fonction : Login
    // $emailTest = "nathan@example.com";
    // $passwordTest = "1234@acef";

    // $resultatLogin = utilisateur::login($emailTest, $passwordTest);

    // if ($resultatLogin){
    //     echo 'Connexion réussie! Bienvenue ' . $resultatLogin['nom'];
    // }else{
    //     echo 'Echec de la connexion.';
    // }

    // Test de la fonction registration pour un étudiant
    // $resultatRegistration = utilisateur::registration(
    //     'FOMO',
    //     'Grâce',
    //     'fomo.grace@example.com',
    //     '654082857',
    //     '321@cbf',
    //     'etudiant',
    //     'Résidence La Grâce'
    // );

    // if ($resultatRegistration === true) {
    //     echo "Inscription réussie !";
    // } else {
    //     echo $resultatRegistration;
    // }

    // Test de la fonction gererCompteEmploye (Exemple avec un admin ou gerant qui crée un employé)
    // $adminRoleTest = 'gerant'; // On peut changer par 'employe' pour tester le refus d'accès car seul gérant et admin ont ce droit
    // $actionTest = 'creer';
    
    // $donneesEmploye = [
    //     'nom' => 'Daniel Employe',
    //     'email' => 'daniel.employe@example.com',
    //     'mot_de_passe' => 'password1234',
    //     'telephone' => '654082858',
    //     'role' => 'employe'
    // ];

    // $resultatGestion = utilisateur::gererCompteEmploye($adminRoleTest, $actionTest, null, $donneesEmploye);

    // if ($resultatGestion === true) {
    //     echo "Compte employé créé avec succès !";
    // } else {
    //     echo $resultatGestion;
    // }

    // Test de récupération du menu du jour pour savoir ce qui est dispo
    // $menuDuJour = plat::getMenuDuJour();
    
    // if (!empty($menuDuJour)) {
    //     echo "Menu du jour récupéré avec succès (" . count($menuDuJour) . " plats disponibles).<br>";
    //     foreach ($menuDuJour as $plat) {
    //         $estPlatDuJour = ($plat['plat_du_jour'] == 1) ? " [★ PLAT DU JOUR]" : "";
    //         echo "- " . $plat['nom'] . " (" . $plat['prix'] . " FCFA)" . $estPlatDuJour . "<br>";
    //     }
    // } else {
    //     echo "Aucun plat disponible pour le moment.";
    // }

    //Test de modificatoin ou mis à jour des plats
    // $idPlatTest = 2; 
    // $donneesPlat = [
    //     'nom' => 'Trois pièces',
    //     'description' => 'Kisulu na fumbu bien sauce na kuanga',
    //     'prix' => 2000, 
    //     'disponible' => 1,
    //     'plat_du_jour' => 0,
    //     'image' => 'poulet_dg.jpg'
    // ];

    // $resultatModif = plat::modifierPlat($idPlatTest, $donneesPlat);

    // if ($resultatModif === true) {
    //     echo "Plat modifié avec succès !";
    // } else {
    //     echo $resultatModif;
    // }

    // Test de la fonction passerCommande
    // $panierTest = [
    //     ['id_plat' => 1, 'quantite' => 2] 
    // ];
    
    // $idUtilisateurTest = 1;
    // $modeServiceTest = 'livraison'; //Ou sur_place
    // $adresseTest = 'Résidence Ucac-Icam Douala';
    // $pointsUtilisesTest = 0;

    // $resultatCommande = commande::passerCommande(
    //     $idUtilisateurTest,
    //     $panierTest,
    //     $modeServiceTest,
    //     $adresseTest,
    //     $pointsUtilisesTest
    // );

    // if ($resultatCommande === true) {
    //     echo "Commande passée avec succès !";
    // } else {
    //     echo $resultatCommande;
    // }

    // Test de la fonction validerCommande
    // $idCommandeTest = 5; // ID d'une commande existante en statut 'en_attente'
    // $idEmployeTest = 2;  // ID de l'employé connecté

    // $resultatValidation = commande::validerCommande($idCommandeTest, $idEmployeTest);

    // if ($resultatValidation === true) {
    //     echo "Commande validée et passée en préparation avec succès !";
    // } else {
    //     echo $resultatValidation;
    // }

    // Test de la fonction effectuerPaiement
    // $idCommandeTest = 6; // ID d'une commande existante non encore payée
    // $montantTest = 3500.00;
    // $modePaiementTest = 'orange_money'; // Ou 'momo', 'cash', 'carte'

    // $resultatPaiement = paiement::effectuerPaiement($idCommandeTest, $montantTest, $modePaiementTest);

    // if ($resultatPaiement === true) {
    //     echo "Paiement enregistré avec succès !";
    // } else {
    //     echo $resultatPaiement;
    // }

    // Test de la fonction crediterPointsFidelite
    // $idUtilisateurTest = 1; 
    // $nombrePointsTest = 15; // Doit être > 0
    // $sourceTest = 'jeu';    // Valeurs possibles : 'commande', 'parrainage', 'jeu', 'offre'
    // $idCommandeTest = null; // Optionnel selon la source

    // $resultatCredits = point_fidelite::crediterPointsFidelite(
    //     $idUtilisateurTest,
    //     $nombrePointsTest,
    //     $sourceTest,
    //     $idCommandeTest
    // );

    // if ($resultatCredits === true) {
    //     echo "Points de fidélité crédités avec succès !";
    // } else {
    //     echo $resultatCredits;
    // }

    // Test de la fonction appliquerParrainage
    // $idFilleulTest = 2; // ID de l'utilisateur filleul
    // $codeParrainTest = 'EST9R7'; // Code de parrainage valide d'un autre utilisateur

    // $resultatParrainage = point_fidelite::appliquerParrainage($idFilleulTest, $codeParrainTest);

    // if ($resultatParrainage === true) {
    //     echo "Parrainage appliqué avec succès !";
    // } else {
    //     echo $resultatParrainage;
    // }

    //Test Avis / Commentaire (Note entre 1 et 5, unique par commande)
    // $resCommentaire = reclamation::laisserCommentaire(6, 5, "Super bon, rien à dire !");
    // echo ($resCommentaire === true) ? "Commentaire enregistré avec succès !<br>" : $resCommentaire . "<br>";

    // //Test Dépôt de Réclamation
    // $resReclamation = reclamation::deposerReclamation(1, 6, "Retard de livraison", "La commande est arrivée avec 30 minutes de retard.");
    // echo ($resReclamation === true) ? "Réclamation déposée avec succès !<br>" : $resReclamation . "<br>";

    // // Test Réponse employé à une réclamation
    // $resReponse = reclamation::repondreReclamation(1, 2, "Nous sommes désolés pour ce désagrément, un geste commercial vous sera accordé.");
    // echo ($resReponse === true) ? "Réponse de l'employé enregistrée !<br>" : $resReponse . "<br>";

    // // Test Arbitrage Gérant ('resolue' ou 'rejetee')
    // $resArbitrage = reclamation::arbitrerReclamation(1, 1, "resolue");
    // echo ($resArbitrage === true) ? "Arbitrage du gérant validé !<br>" : $resArbitrage . "<br>";

    // Test Consentement Cookie
    // $resCookie = utilisateur::verifierConsentementCookie(1, 1);
    // echo ($resCookie === true) ? "Consentement cookie enregistré !<br>" : $resCookie . "<br>";
?>
<!-- http://localhost/Projet_Developpement_web-_Goupe2/phase2/Backend/test.php --> 
<!-- URL de teste -->