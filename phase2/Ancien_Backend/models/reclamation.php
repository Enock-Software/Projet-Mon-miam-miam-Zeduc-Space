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
    // Focntion pour laisser un commentaire unique par commande avec une note entre 1 et 5
    public static function laisserCommentaire($id_commande, $note, $contenu) {
        try {
            $db = Database::getInstance();

            // Vérification de la note (doit être comprise entre 1 et 5)
            if ($note < 1 || $note > 5) {
                return "Erreur : La note doit impérativement être comprise entre 1 et 5.";
            }

            // Vérification de l'unicité du commentaire par commande (1 commande = 0 ou 1 commentaire)
            $stmtCheck = $db->prepare("SELECT id_commentaire FROM commentaire WHERE id_commande = :id_commande");
            $stmtCheck->execute(['id_commande' => $id_commande]);
            if ($stmtCheck->rowCount() > 0) {
                return "Erreur : Un commentaire a déjà été laissé pour cette commande.";
            }

            // Insertion du commentaire
            $sql = "INSERT INTO commentaire (id_commande, note, contenu, date_commentaire) VALUES (:id_commande, :note, :contenu, NOW())";
            $stmt = $db->prepare($sql);
            $success = $stmt->execute([
                'id_commande' => $id_commande,
                'note' => $note,
                'contenu' => $contenu
            ]);

            return $success ? true : "Erreur lors de l'enregistrement du commentaire.";

        } catch (PDOException $e) {
            echo "Erreur commentaire : " . $e->getMessage();
            return false;
        }
    }

    // Fonction de création d'une réclamation par un utilisateur, il s'agit juste d'ajouter une réclamation dans la table reclamation
    public static function deposerReclamation($id_utilisateur, $id_commande, $objet, $description) {
        try {
            $db = Database::getInstance();

            $sql = "INSERT INTO reclamation (id_utilisateur, id_commande, objet, description, statut, date_reclamation) VALUES (:id_utilisateur, :id_commande, :objet, :description, 'en_attente', NOW())";
            $stmt = $db->prepare($sql);
            $success = $stmt->execute([
                'id_utilisateur' => $id_utilisateur,
                'id_commande' => $id_commande,
                'objet' => $objet,
                'description' => $description
            ]);

            return $success ? true : "Erreur lors du dépôt de la réclamation.";

        } catch (PDOException $e) {
            echo "Erreur réclamation : " . $e->getMessage();
            return false;
        }
    }

    // Fonction pour la réponse d'un employé
    public static function repondreReclamation($id_reclamation, $id_employe, $reponse) {
        try {
            $db = Database::getInstance();

            $sql = "UPDATE reclamation SET id_employe = :id_employe, reponse = :reponse, date_reponse = NOW(), statut = 'en_cours' WHERE id_reclamation = :id_reclamation";
            $stmt = $db->prepare($sql);
            $success = $stmt->execute([
                'id_employe' => $id_employe,
                'reponse' => $reponse,
                'id_reclamation' => $id_reclamation
            ]);

            return $success ? true : "Erreur lors de la réponse à la réclamation.";

        } catch (PDOException $e) {
            echo "Erreur réponse réclamation : " . $e->getMessage();
            return false;
        }
    }

    // Fonction d'arbitrage d'un gérant (statut résolue / rejetée et enregistrement de l'arbitre)
    public static function arbitrerReclamation($id_reclamation, $id_gerant, $decision) {
        try {
            $db = Database::getInstance();

            if (!in_array($decision, ['resolue', 'rejetee'])) {
                return "Erreur : La décision doit être 'resolue' ou 'rejetee'.";
            }

            $sql = "UPDATE reclamation SET id_arbitre = :id_gerant, statut = :decision, date_arbitrage = NOW() WHERE id_reclamation = :id_reclamation";
            $stmt = $db->prepare($sql);
            $success = $stmt->execute([
                'id_gerant' => $id_gerant,
                'decision' => $decision,
                'id_reclamation' => $id_reclamation
            ]);

            return $success ? true : "Erreur lors de l'arbitrage de la réclamation.";

        } catch (PDOException $e) {
            echo "Erreur arbitrage : " . $e->getMessage();
            return false;
        }
    }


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