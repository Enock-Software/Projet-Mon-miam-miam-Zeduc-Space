<?php
class paiement{
    //Attributs aux mêmes noms et caractéristiques que ceux de la BDD
    private ?PDO $pdo;
    private $id_paiement;
    private $montant;
    private $mode_paiement;
    private $statut;
    private $date_paiement;
    private $reference;
    private $id_commande;

    //Le constructeur pour initialiser les objets
    public function __construct($id_paiement, $montant, $mode_paiement, $statut, $date_paiement, $reference, $id_commande)
    {
        $this->pdo = Database::getInstance();
        $this->id_paiement = $id_paiement;
        $this->montant = $montant;
        $this->mode_paiement = $mode_paiement;
        $this->statut = $statut;
        $this->date_paiement = $date_paiement;
        $this->reference = $reference;
        $this->id_commande = $id_commande;
    }

    //Les méthodes utilisateur
    //... A faire plus tard

    //APPLICATION DU CRUD
    //Création d'un paiement
    // Les Backticks `` servent à dire à l'éditeur qu'il s'agit d'une colonne et non d'un mot clé du lange
    public function createPaiement($montant, $mode_paiement, $statut, $date_paiement, $reference, $id_commande){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("INSERT INTO paiement(montant, mode_paiement, statut, date_paiement, reference, id_commande) VALUES(?,?,?,?,?,?)");
        //Exécution de la requête
        $stmt->execute([$montant, $mode_paiement, $statut, $date_paiement, $reference, $id_commande]);    
    }

    // Lecture d'un paiement via l'ID
    public function ReadPaiement($id_paiement){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("SELECT * FROM paiement WHERE id_paiement = ?");
        //Exécution
        $stmt->execute([$id_paiement]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Modification d'un paiement via ID
    public function UpdatePaiement($id_paiement, $montant, $mode_paiement, $statut, $date_paiement, $reference, $id_commande){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("UPDATE paiement SET montant = ?, mode_paiement = ?, statut = ?, date_paiement = ?, reference = ?, id_commande = ? WHERE id_paiement = ?");
        //Exécution
        $stmt->execute([$montant, $mode_paiement, $statut, $date_paiement, $reference, $id_commande, $id_paiement]);
    }

    //Suppression d'un paiement via ID
    public function DeletePaiement($id_paiement){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("DELETE FROM paiement WHERE id_paiement = ?");
        //Exécution
        $stmt->execute([$id_paiement]);
    }
}
?>