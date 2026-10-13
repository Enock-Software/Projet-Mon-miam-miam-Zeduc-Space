<?php
class commande{
    //Attributs aux mêmes noms et caractéristiques que ceux de la BDD
    private ?PDO $pdo;
    private $id_commande;
    private $date_commande;
    private $montant_total;
    private $reduction;
    private $points_accumules;
    private $points_utilises;
    private $statut;
    private $mode_service;
    private $heure_arrivee;
    private $adresse_livraison;
    private $id_utilisateur;
    private $id_validateur;
    private $date_validation;

    //Le constructeur pour initialiser les objets
    public function __construct($id_commande, $date_commande, $montant_total, $reduction, $points_accumules, $points_utilises, $statut, $mode_service, $heure_arrivee, $adresse_livraison, $id_utilisateur, $id_validateur, $date_validation)
    {
        $this->pdo = Database::getInstance();
        $this->id_commande = $id_commande;
        $this->date_commande = $date_commande;
        $this->montant_total = $montant_total;
        $this->reduction = $reduction;
        $this->points_accumules = $points_accumules;
        $this->points_utilises = $points_utilises;
        $this->statut = $statut;
        $this->mode_service = $mode_service;
        $this->heure_arrivee = $heure_arrivee;
        $this->adresse_livraison = $adresse_livraison;
        $this->id_utilisateur = $id_utilisateur;
        $this->id_validateur = $id_validateur;
        $this->date_validation = $date_validation;
    }

    //Les méthodes utilisateur
    //... A faire plus tard

    //APPLICATION DU CRUD
    //Création d'une commande
    // Les Backticks `` servent à dire à l'éditeur qu'il s'agit d'une colonne et non d'un mot clé du lange
    public function createCommande($date_commande, $montant_total, $reduction, $points_accumules, $points_utilises, $statut, $mode_service, $heure_arrivee, $adresse_livraison, $id_utilisateur, $id_validateur, $date_validation){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("INSERT INTO commande(date_commande, montant_total, reduction, points_accumules, points_utilises, statut, mode_service, heure_arrivee, adresse_livraison, id_utilisateur, id_validateur, date_validation) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
        //Exécution de la requête
        $stmt->execute([$date_commande, $montant_total, $reduction, $points_accumules, $points_utilises, $statut, $mode_service, $heure_arrivee, $adresse_livraison, $id_utilisateur, $id_validateur, $date_validation]);    
    }

    // Lecture d'une commande via l'ID
    public function ReadCommande($id_commande){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("SELECT * FROM commande WHERE id_commande = ?");
        //Exécution
        $stmt->execute([$id_commande]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Modification d'une commande via ID
    public function UpdateCommande($id_commande, $date_commande, $montant_total, $reduction, $points_accumules, $points_utilises, $statut, $mode_service, $heure_arrivee, $adresse_livraison, $id_utilisateur, $id_validateur, $date_validation){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("UPDATE commande SET date_commande = ?, montant_total = ?, reduction = ?, points_accumules = ?, points_utilises = ?, statut = ?, mode_service = ?, heure_arrivee = ?, adresse_livraison = ?, id_utilisateur = ?, id_validateur = ?, date_validation = ? WHERE id_commande = ?");
        //Exécution
        $stmt->execute([$date_commande, $montant_total, $reduction, $points_accumules, $points_utilises, $statut, $mode_service, $heure_arrivee, $adresse_livraison, $id_utilisateur, $id_validateur, $date_validation, $id_commande]);
    }

    //Suppression d'une commande via ID
    public function DeleteCommande($id_commande){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("DELETE FROM commande WHERE id_commande = ?");
        //Exécution
        $stmt->execute([$id_commande]);
    }
}
?>