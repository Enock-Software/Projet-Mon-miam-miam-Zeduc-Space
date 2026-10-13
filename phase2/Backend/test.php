<?php 
    require 'includes/config.php';
    require 'includes/db.php';
    require 'models/utilisateur.php';

    //Test de création d'un utilisateur
    $user = new utilisateur(null, '', '', '', '', '', '', '', '', 0, '');
    $user->createUser(
        'MABOUNDA Enock',
        'mabounda@example.com',
        '1234@abcd',
        '654082853',
        'etudiant',
        'actif',
        date('Y-m-d H:i:s'),
        'Résidence Ucac-Icam Douala',
        0,
        'FBI3M6'
    );

    echo "Test de création réussi!";
?>
<!-- http://localhost/Projet_Developpement_web-_Goupe2/phase2/Backend/test.php --> 
<!-- URL de teste -->