<?php
class reclamation{
    //Attributs aux mêmes noms et caractéristiques que ceux de la BDD
    private ?PDO $pdo;
    private $id_reclamation;
    private $objet;
    private $description;
    private $date_reclamation;
    private $statut;
    private $id_utilisateur;
    private $id_commande;
    private $id_employe;
    private $reponse;
    private $date_reponse;
    private $id_arbitre;
    private $decision;
    private $date_decision;

    //Le constructeur pour initialiser les objets
    public function __construct($id_reclamation, $objet, $description, $date_reclamation, $statut, $id_utilisateur, $id_commande, $id_employe, $reponse, $date_reponse, $id_arbitre, $decision, $date_decision)
    {
        $this->pdo = Database::getInstance();
        $this->id_reclamation = $id_reclamation;
        $this->objet = $objet;
        $this->description = $description;
        $this->date_reclamation = $date_reclamation;
        $this->statut = $statut;
        $this->id_utilisateur = $id_utilisateur;
        $this->id_commande = $id_commande;
        $this->id_employe = $id_employe;
        $this->reponse = $reponse;
        $this->date_reponse = $date_reponse;
        $this->id_arbitre = $id_arbitre;
        $this->decision = $decision;
        $this->date_decision = $date_decision;
    }

    //Les méthodes utilisateur
    //... A faire plus tard

    //APPLICATION DU CRUD
    //Création d'une reclamation
    // Les Backticks `` servent à dire à l'éditeur qu'il s'agit d'une colonne et non d'un mot clé du lange
    public function createReclamation($objet, $description, $date_reclamation, $statut, $id_utilisateur, $id_commande, $id_employe, $reponse, $date_reponse, $id_arbitre, $decision, $date_decision){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("INSERT INTO reclamation(objet, description, date_reclamation, statut, id_utilisateur, id_commande, id_employe, reponse, date_reponse, id_arbitre, decision, date_decision) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
        //Exécution de la requête
        $stmt->execute([$objet, $description, $date_reclamation, $statut, $id_utilisateur, $id_commande, $id_employe, $reponse, $date_reponse, $id_arbitre, $decision, $date_decision]); 
    }

    // Lecture d'une reclamation via l'ID
    public function ReadReclamation($id_reclamation){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("SELECT * FROM reclamation WHERE id_reclamation = ?");
        //Exécution
        $stmt->execute([$id_reclamation]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Modification d'une reclamation via ID
    public function UpdateReclamation($id_reclamation, $objet, $description, $date_reclamation, $statut, $id_utilisateur, $id_commande, $id_employe, $reponse, $date_reponse, $id_arbitre, $decision, $date_decision){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("UPDATE reclamation SET objet = ?, description = ?, date_reclamation = ?, statut = ?, id_utilisateur = ?, id_commande = ?, id_employe = ?, reponse = ?, date_reponse = ?, id_arbitre = ?, decision = ?, date_decision = ? WHERE id_reclamation = ?");
        //Exécution
        $stmt->execute([$objet, $description, $date_reclamation, $statut, $id_utilisateur, $id_commande, $id_employe, $reponse, $date_reponse, $id_arbitre, $decision, $date_decision, $id_reclamation]);
    }

    //Suppression d'une reclamation via ID
    public function DeleteReclamation($id_reclamation){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("DELETE FROM reclamation WHERE id_reclamation = ?");
        //Exécution
        $stmt->execute([$id_reclamation]);
    }
}
?>