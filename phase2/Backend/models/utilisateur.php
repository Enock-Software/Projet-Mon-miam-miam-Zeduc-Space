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
    //Authentification
    public function login($email, $mot_de_passe){
        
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