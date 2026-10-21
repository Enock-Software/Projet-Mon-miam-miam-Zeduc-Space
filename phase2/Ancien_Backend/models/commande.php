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
    //Fonction pour passer une commande
    //On vérifier d'abord si le panier est vide, à ce moment c'est une erreur, on fait des vérifications d'ID du plat et des modes de paiement utilisés et possibles pour l'utilisateur
    public static function passerCommande($id_utilisateur, $panier, $mode_service, $adresse, $points_utilises, $mode_paiement = 'normal') {
        try {
            $db = Database::getInstance();

            if (empty($panier)) {
                return "Erreur : Le panier est vide.";
            }

            $montantTotalCalculé = 0;

            foreach ($panier as $item) {
                $id_plat = $item['id_plat'];
                $quantite = $item['quantite'];

                $stmtPlat = $db->prepare("SELECT * FROM plat WHERE id_plat = :id_plat AND disponible = 1");
                $stmtPlat->execute(['id_plat' => $id_plat]);
                $plat = $stmtPlat->fetch(PDO::FETCH_ASSOC);

                if (!$plat) {
                    return "Erreur : Le plat avec l'ID $id_plat n'existe pas ou n'est plus disponible.";
                }

                $montantTotalCalculé += $plat['prix'] * $quantite;
            }

            if ($mode_service === 'livraison' && empty($adresse)) {
                return "Erreur : L'adresse de livraison est obligatoire pour un service de livraison.";
            }

            $reduction = 0;

            if ($points_utilises > 0) {
                $stmtUser = $db->prepare("SELECT points_fidelite FROM utilisateur WHERE id_utilisateur = :id_utilisateur");
                $stmtUser->execute(['id_utilisateur' => $id_utilisateur]);
                $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

                if (!$user || $user['points_fidelite'] < $points_utilises) {
                    return "Erreur : Solde de points de fidélité insuffisant.";
                }

                $valeurPointEnFCFA = 100; 
                $reduction = $points_utilises * $valeurPointEnFCFA;

                if ($reduction > $montantTotalCalculé) {
                    $reduction = $montantTotalCalculé;
                }

                $montantTotalCalculé -= $reduction;
            }

            if ($montantTotalCalculé < 0) {
                $montantTotalCalculé = 0;
            }

            $pointsAcquis = floor($montantTotalCalculé / 1000);

            $db->beginTransaction();

            $sqlCommande = "INSERT INTO commande (id_utilisateur, montant_total, statut, mode_service, adresse_livraison, points_utilises, reduction, date_commande) 
                            VALUES (:id_utilisateur, :montant_total, 'en_attente', :mode_service, :adresse, :points_utilises, :reduction, NOW())";
            
            $stmtCommande = $db->prepare($sqlCommande);
            $stmtCommande->execute([
                'id_utilisateur' => $id_utilisateur,
                'montant_total' => $montantTotalCalculé,
                'mode_service' => $mode_service,
                'adresse' => ($mode_service === 'livraison') ? $adresse : null,
                'points_utilises' => $points_utilises,
                'reduction' => $reduction
            ]);

            $id_commande_creee = $db->lastInsertId();

            if ($points_utilises > 0) {
                $updatePoints = $db->prepare("UPDATE utilisateur SET points_fidelite = points_fidelite - :points WHERE id_utilisateur = :id_utilisateur");
                $updatePoints->execute([
                    'points' => $points_utilises,
                    'id_utilisateur' => $id_utilisateur
                ]);
            }

            if ($pointsAcquis > 0) {
                $updatePointsAcquis = $db->prepare("UPDATE utilisateur SET points_fidelite = points_fidelite + :points WHERE id_utilisateur = :id_utilisateur");
                $updatePointsAcquis->execute([
                    'points' => $pointsAcquis,
                    'id_utilisateur' => $id_utilisateur
                ]);
            }

            $db->commit();
            return true;

        } catch (PDOException $e) {
            if (isset($db) && $db->inTransaction()) {
                $db->rollBack();
            }
            echo "Erreur passage commande : " . $e->getMessage();
            return false;
        }
    }

    //Après avoir rempli son panier, le client cherche maintenant à valider sa commande et là on vérifie d'abord l'existence de cette commande et puis ensuite un changement de statut selon l'état de al commande (en_attente, en_preparation, ou autre)
    public static function validerCommande($id_commande, $id_employe) {
        try {
            $db = Database::getInstance();

            $stmt = $db->prepare("SELECT * FROM commande WHERE id_commande = :id_commande");
            $stmt->execute(['id_commande' => $id_commande]);
            $commande = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$commande) {
                return "Erreur : Cette commande n'existe pas dans la base de données.";
            }

            if ($commande['statut'] !== 'en_attente') {
                return "Erreur : La commande ne peut pas être validée car son statut actuel est : " . $commande['statut'];
            }

            $nouveauStatut = 'en_preparation'; 
            $dateValidation = date('Y-m-d H:i:s');

            $sql = "UPDATE commande SET statut = :statut, id_validateur = :id_employe, date_validation = :date_validation WHERE id_commande = :id_commande";
            
            $stmtUpdate = $db->prepare($sql);
            $success = $stmtUpdate->execute([
                'statut' => $nouveauStatut,
                'id_employe' => $id_employe,
                'date_validation' => $dateValidation,
                'id_commande' => $id_commande
            ]);

            return $success ? true : "Erreur lors de la validation de la commande.";

        } catch (PDOException $e) {
            echo "Erreur validation commande : " . $e->getMessage();
            return false;
        }
    }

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