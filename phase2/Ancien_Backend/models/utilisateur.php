<?php
class utilisateur{
    //Attributs aux mêmes noms et caractéristiques que ceux de la BDD
    private ?PDO $pdo;
    private $id_utilisateur;
    private $nom;
    private $email;
    private $mot_de_passe;
    private $telephone;
    private $role;
    private $statut_compte;
    private $date_inscription;
    private $localisation;
    private $points_fidelite;
    private $code_parrainage;

    //Le constructeur pour initialiser les objets
    public function __construct($id_utilisateur, $nom, $email, $mot_de_passe, $telephone, $role, $statut_compte, $date_inscription, $localisation, $points_fidelite, $code_parrainage)
    {
        $this->pdo = Database::getInstance();
        $this->id_utilisateur = $id_utilisateur;
        $this->nom = $nom;
        $this->email = $email;
        $this->mot_de_passe = $mot_de_passe;
        $this->telephone = $telephone;
        $this->role = $role;
        $this->statut_compte = $statut_compte;
        $this->date_inscription = $date_inscription;
        $this->localisation = $localisation;
        $this->points_fidelite = $points_fidelite;
        $this->code_parrainage = $code_parrainage;
    }

    //Les méthodes utilisateur
    //... A faire plus tard
    //Authentification ou login
    public static function login($email, $password){
        try{
            //Récupérer les données depuis la BDD
            $db = Database::getInstance();
            //Préparation de la requête
            $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = :email");
            //Exécution de la requête en passant l'email
            $stmt->execute(['email' => $email]);
            //Récupération des données utilisateurs sous forme d'un tableau associatif
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if($user){
                //Comme le mot de passe est déjà haché
                if(password_verify($password, $user['mot_de_passe'])){
                    //Conexion réussie, on retourne les infos de l'utilisateur
                    return $user;
                }
                //Si l'utilisateur n'existe pas ou que le mot de passe est incorrect
                return false;
            }
        }catch(PDOException $e){
            //Gestion des erreurs
            echo "Erreur de connexion : " . $e->getMessage();
            return false;
        }
    }

    //Inscription en tant qu'étudiant//personnel ou avec Google
    //Principe: Réception -> Validation -> Hachage -> Vérification de doublon -> Requête préparée INSERT -> Redirection.
    //Function de création de compte / Inscription
    public static function registration($prenom, $nom,$email, $telephone,$mot_de_passe, $role, $code_parrainage = null) {
        try {
            $db = Database::getInstance();

            $checkStmt =$db->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = :email");
            $checkStmt->execute(['email' =>$email]);
            
            if ($checkStmt->rowCount() > 0) {
                return "Erreur : Cet e-mail est déjà associé à un compte.";
            }

            $hashedPassword = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $nomComplet = trim($prenom . ' ' . $nom);$statut_compte = 'actif';
            $date_inscription = date('Y-m-d H:i:s');$localisation = null;
            $points_fidelite = 0;

            if ($role === 'etudiant') {
                do {
                    $lettres1 = chr(rand(65, 90)) . chr(rand(65, 90)) . chr(rand(65, 90));
                    $chiffre1 = rand(0, 9);$lettre2 = chr(rand(65, 90));
                    $chiffre2 = rand(0, 9);$codeUnique = $lettres1 .$chiffre1 . $lettre2 .$chiffre2;

                    $verifyCode =$db->prepare("SELECT id_utilisateur FROM utilisateur WHERE code_parrainage = :code");
                    $verifyCode->execute(['code' =>$codeUnique]);
                } while ($verifyCode->rowCount() > 0);

                $code_parrainage_final =$codeUnique;
            } else {
                $code_parrainage_final = null;
            }

            $sql = "INSERT INTO utilisateur(nom, email, mot_de_passe, telephone, `role`, statut_compte, date_inscription, localisation, points_fidelite, code_parrainage) 
                    VALUES (:nom, :email, :mot_de_passe, :telephone, :role, :statut_compte, :date_inscription, :localisation, :points_fidelite, :code_parrainage)";
            
            $stmt = $db->prepare($sql);

            $success =$stmt->execute([
                'nom' => $nomComplet,
                'email' => $email,
                'mot_de_passe' => $hashedPassword,
                'telephone' => $telephone,
                'role' => $role,
                'statut_compte' => $statut_compte,
                'date_inscription' => $date_inscription,
                'localisation' => $localisation,
                'points_fidelite' => $points_fidelite,
                'code_parrainage' => $code_parrainage_final
            ]);

            return $success ? true : false;

        } catch (PDOException $e) {
            echo "Erreur d'inscription : " . $e->getMessage();
            return false;
        }
    }

    //On va l'appeler lorsque l'utilisateur clique sur Google
    public static function googleRegistrationOrLogin($googleEmail, $googleNom,$role) {
        return 'ça arrive, je vais d abord chercher à quoi ça ressemble';
        // try {
        //     $db = Database::getInstance();

        //     $stmt =$db->prepare("SELECT * FROM utilisateur WHERE email = :email");
        //     $stmt->execute(['email' =>$googleEmail]);
        //     $user =$stmt->fetch(PDO::FETCH_ASSOC);

        //     if ($user) {
        //         return $user;
        //     } else {
        //         $defaultPassword = password_hash(uniqid(), PASSWORD_DEFAULT);$statut_compte = 'actif';
        //         $date_inscription = date('Y-m-d H:i:s');$localisation = null;
        //         $points_fidelite = 0;

        //         if ($role === 'etudiant') {
        //             do {
        //                 $lettres1 = chr(rand(65, 90)) . chr(rand(65, 90)) . chr(rand(65, 90));
        //                 $chiffre1 = rand(0, 9);$lettre2 = chr(rand(65, 90));
        //                 $chiffre2 = rand(0, 9);$codeUnique = $lettres1 .$chiffre1 . $lettre2 .$chiffre2;

        //                 $verifyCode =$db->prepare("SELECT id_utilisateur FROM utilisateur WHERE code_parrainage = :code");
        //                 $verifyCode->execute(['code' =>$codeUnique]);
        //             } while ($verifyCode->rowCount() > 0);

        //             $code_parrainage_final =$codeUnique;
        //         } else {
        //             $code_parrainage_final = null;
        //         }

        //         $sql = "INSERT INTO utilisateur(nom, email, mot_de_passe, telephone, `role`, statut_compte, date_inscription, localisation, points_fidelite, code_parrainage) 
        //                 VALUES (:nom, :email, :mot_de_passe, :telephone, :role, :statut_compte, :date_inscription, :localisation, :points_fidelite, :code_parrainage)";
                
        //         $stmt = $db->prepare($sql);
        //         $success =$stmt->execute([
        //             'nom' => $googleNom,
        //             'email' => $googleEmail,
        //             'mot_de_passe' => $defaultPassword,
        //             'telephone' => '',
        //             'role' => $role,
        //             'statut_compte' => $statut_compte,
        //             'date_inscription' => $date_inscription,
        //             'localisation' => $localisation,
        //             'points_fidelite' => $points_fidelite,
        //             'code_parrainage' => $code_parrainage_final
        //         ]);

        //         if ($success) {
        //             $stmt =$db->prepare("SELECT * FROM utilisateur WHERE email = :email");
        //             $stmt->execute(['email' =>$googleEmail]);
        //             return $stmt->fetch(PDO::FETCH_ASSOC);
        //         }

        //         return false;
        //     }
        // } catch (PDOException $e) {
        //     echo "Erreur Google : " . $e->getMessage();
        //     return false;
        // }
    }

    //Fonction de gestion des comptes employés
    //Ici la fonction permet d'abord de faire une vérification du rôle de la personne qui applique la fonction. Après vérification, s'il s'agit d'un employé ou d'un étudiant alors là l'accès est restreint mais lorsuqu'il s'agit d'un admin ou d'un gérant, alors là il est possible de gérer 4 commandes:
        //creer : pour faire une insertion (ajout de compte), modifier : pour faire un UPDATE (mise à jour de compte), desactiver: pour faire un changement de statut sur le compte d'un employé
    public static function gererCompteEmploye($adminRole,$action, $id_utilisateur = null,$data = []) {
        try {
            if ($adminRole !== 'admin' &&$adminRole !== 'gerant') {
                return "Erreur : Accès refusé. Seuls l'administrateur et le gérant peuvent gérer les comptes employés.";
            }

            $db = Database::getInstance();

            if ($action === 'creer') {
                $nom =$data['nom'] ?? '';
                $email =$data['email'] ?? '';
                $mot_de_passe =$data['mot_de_passe'] ?? '';
                $telephone =$data['telephone'] ?? '';
                $role =$data['role'] ?? 'employe';

                if ($role === 'etudiant') {
                    return "Erreur : Un employé ne peut pas être un étudiant.";
                }

                $checkStmt =$db->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = :email");
                $checkStmt->execute(['email' =>$email]);
                
                if ($checkStmt->rowCount() > 0) {
                    return "Erreur : Cet e-mail est déjà associé à un compte.";
                }

                $hashedPassword = password_hash($mot_de_passe, PASSWORD_DEFAULT);$statut_compte = 'actif';
                $date_inscription = date('Y-m-d H:i:s');$localisation = null;
                $points_fidelite = 0;
                $code_parrainage = null;

                $sql = "INSERT INTO utilisateur(nom, email, mot_de_passe, telephone, `role`, statut_compte, date_inscription, localisation, points_fidelite, code_parrainage) 
                        VALUES (:nom, :email, :mot_de_passe, :telephone, :role, :statut_compte, :date_inscription, :localisation, :points_fidelite, :code_parrainage)";
                
                $stmt = $db->prepare($sql);
                $success =$stmt->execute([
                    'nom' => $nom,
                    'email' => $email,
                    'mot_de_passe' => $hashedPassword,
                    'telephone' => $telephone,
                    'role' => $role,
                    'statut_compte' => $statut_compte,
                    'date_inscription' => $date_inscription,
                    'localisation' => $localisation,
                    'points_fidelite' => $points_fidelite,
                    'code_parrainage' => $code_parrainage
                ]);

                return $success ? true : "Erreur lors de la création du compte employé.";

            } elseif ($action === 'modifier') {
                if (!$id_utilisateur) {
                    return "Erreur : ID utilisateur manquant pour la modification.";
                }

                $nom =$data['nom'] ?? '';
                $email =$data['email'] ?? '';
                $telephone =$data['telephone'] ?? '';
                $role =$data['role'] ?? 'employe';

                $sql = "UPDATE utilisateur SET nom = :nom, email = :email, telephone = :telephone, `role` = :role WHERE id_utilisateur = :id";
                $stmt = $db->prepare($sql);
                $success =$stmt->execute([
                    'nom' => $nom,
                    'email' => $email,
                    'telephone' => $telephone,
                    'role' => $role,
                    'id' => $id_utilisateur
                ]);

                return $success ? true : "Erreur lors de la modification du compte.";

            } elseif ($action === 'desactiver') {
                if (!$id_utilisateur) {
                    return "Erreur : ID utilisateur manquant pour la désactivation.";
                }

                $sql = "UPDATE utilisateur SET statut_compte = 'inactif' WHERE id_utilisateur = :id";
                $stmt =$db->prepare($sql);$success = $stmt->execute(['id' =>$id_utilisateur]);

                return $success ? true : "Erreur lors de la désactivation du compte.";
            }

            return "Erreur : Action non reconnue.";

        } catch (PDOException $e) {
            echo "Erreur gestion employé : " . $e->getMessage();
            return false;
        }
    }

    // Enregistrement du consentement aux cookies (1 pour accepté, 0 pour refusé)
    //ici dans cette fonction, il s'agit assez simplement de vérifier que l'utilisateur a accepté les cookies, s'il a accepté ça devient true (1) et dans le cas contraire (0)
    public static function verifierConsentementCookie($id_utilisateur, $accepte) {
        try {
            $db = Database::getInstance();

            $sql = "UPDATE utilisateur SET consentement_cookie = :accepte WHERE id_utilisateur = :id_utilisateur";
            $stmt = $db->prepare($sql);
            $success = $stmt->execute([
                'accepte' => $accepte ? 1 : 0,
                'id_utilisateur' => $id_utilisateur
            ]);

            return $success ? true : "Erreur lors de l'enregistrement du consentement.";

        } catch (PDOException $e) {
            echo "Erreur cookie : " . $e->getMessage();
            return false;
        }
    }

    // Traçage des modifications de paramètres globaux dans la table 'modifier'
    public static function modifierParametreApp($id_utilisateur, $id_parametre, $nouvelle_valeur) {
        try {
            $db = Database::getInstance();

            $sql = "INSERT INTO modifier (id_utilisateur, id_parametre, nouvelle_valeur, date_modification) VALUES (:id_utilisateur, :id_parametre, :nouvelle_valeur, NOW())";
            $stmt = $db->prepare($sql);
            $success = $stmt->execute([
                'id_utilisateur' => $id_utilisateur,
                'id_parametre' => $id_parametre,
                'nouvelle_valeur' => $nouvelle_valeur
            ]);

            return $success ? true : "Erreur lors de la mise à jour du paramètre.";

        } catch (PDOException $e) {
            echo "Erreur paramètre : " . $e->getMessage();
            return false;
        }
    }


    //APPLICATION DU CRUD
    //Création d'un utilisateur
    // Les Backticks `` servent à dire à l'éditeur qu'il s'agit d'une colonne et non d'un mot clé du lange
    public function createUser($nom, $email, $mot_de_passe ,$telephone, $role, $statut_compte, $date_inscription, $localisation, $points_fidelite, $code_parrainage){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("INSERT INTO utilisateur(nom, email, mot_de_passe, telephone, `role`, statut_compte, date_inscription, localisation, points_fidelite, code_parrainage) VALUE(?,?,?,?,?,?,?,?,?,?)");
        //Exécution de la requête
        $stmt->execute([$nom, $email, password_hash($mot_de_passe, PASSWORD_DEFAULT), $telephone, $role, $statut_compte, $date_inscription, $localisation, $points_fidelite, $code_parrainage]);    
    }

    // Lecture d'un utilisteur via l'ID
    public function ReadUser($id_utilisateur){
        //Préparation de la requête
        $stmt = $this-> pdo->prepare("SELECT * FROM utilisateur WHERE id_utilisateur = ?");
        //Exécution
        $stmt->execute([$id_utilisateur]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Modification d'un utilisateur via ID
    public function UpdateUser($id_utilisateur, $nom, $email, $mot_de_passe = NULL, $telephone, $role, $statut_compte, $date_inscription, $localisation, $points_fidelite, $code_parrainage){
        //Préparation de la requête
        if ($mot_de_passe) {
            $stmt = $this->pdo->prepare("UPDATE utilisateur SET nom = ?, email = ?, mot_de_passe = ?, telephone = ?, `role` = ?, statut_compte = ?, date_inscription = ?, localisation = ?, points_fidelite = ?, code_parrainage = ? WHERE id_utilisateur = ?");
            //Exécution
            $stmt->execute([$nom, $email, password_hash($mot_de_passe, PASSWORD_DEFAULT), $telephone, $role, $statut_compte, $date_inscription, $localisation, $points_fidelite, $code_parrainage, $id_utilisateur]);
        }
        else{
            $stmt = $this->pdo->prepare("UPDATE utilisateur SET (nom = ?, email = ?, telephone = ?, `role` = ?, statut_compte = ?, date_inscription = ?, localisation = ?, points_fidelite = ?, code_parrainage = ?) WHERE id_utilisateur = ?");
            //Exécution
            $stmt->execute([$nom, $email, $telephone, $role, $statut_compte, $date_inscription, $localisation, $points_fidelite, $code_parrainage, $id_utilisateur]);
        }
    }

    //Suppresion d'un utilisateur via ID
    public function DeleteUser($id_utilisateur){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("DELETE FROM utilisateur WHERE id_utilisateur = ?");
        //Exécution
        $stmt->execute([$id_utilisateur]);
    }
}
?>