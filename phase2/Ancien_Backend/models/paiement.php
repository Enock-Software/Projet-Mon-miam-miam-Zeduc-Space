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
    //Fonction de vérification de paiement d'une commande via l'ID de la commande
    public static function effectuerPaiement($id_commande, $montant, $mode_paiement) {
        try {
            $db = Database::getInstance();

            // Vérification que le montant est strictement positif
            if ($montant <= 0) {
                return "Erreur : Le montant du paiement doit être supérieur à 0.";
            }

            // Vérification de l'existence de la commande
            $stmtCommande = $db->prepare("SELECT * FROM commande WHERE id_commande = :id_commande");
            $stmtCommande->execute(['id_commande' => $id_commande]);
            $commande = $stmtCommande->fetch(PDO::FETCH_ASSOC);

            if (!$commande) {
                return "Erreur : La commande n'existe pas.";
            }

            // Vérification d'unicité (1 commande = 0 ou 1 paiement)
            $stmtCheckPaiement = $db->prepare("SELECT id_paiement FROM paiement WHERE id_commande = :id_commande");
            $stmtCheckPaiement->execute(['id_commande' => $id_commande]);

            if ($stmtCheckPaiement->rowCount() > 0) {
                return "Erreur : Un paiement a déjà été effectué pour cette commande.";
            }

            // Insertion du paiement en BDD
            $sql = "INSERT INTO paiement (id_commande, montant, mode_paiement, statut, date_paiement) 
                    VALUES (:id_commande, :montant, :mode_paiement, 'paye', NOW())";
            
            $stmt = $db->prepare($sql);
            $success = $stmt->execute([
                'id_commande' => $id_commande,
                'montant' => $montant,
                'mode_paiement' => $mode_paiement
            ]);

            return $success ? true : "Erreur lors de l'enregistrement du paiement.";

        } catch (PDOException $e) {
            echo "Erreur paiement : " . $e->getMessage();
            return false;
        }
    }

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