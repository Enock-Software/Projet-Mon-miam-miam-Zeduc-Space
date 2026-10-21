<?php
class point_fidelite{
    //Attributs aux mêmes noms et caractéristiques que ceux de la BDD
    private ?PDO $pdo;
    private $id_point;
    private $nombre_points;
    private $date_obtention;
    private $date_expiration;
    private $source;
    private $utilise;
    private $id_utilisateur;
    private $id_commande;

    //Le constructeur pour initialiser les objets
    public function __construct($id_point, $nombre_points, $date_obtention, $date_expiration, $source, $utilise, $id_utilisateur, $id_commande)
    {
        $this->pdo = Database::getInstance();
        $this->id_point = $id_point;
        $this->nombre_points = $nombre_points;
        $this->date_obtention = $date_obtention;
        $this->date_expiration = $date_expiration;
        $this->source = $source;
        $this->utilise = $utilise;
        $this->id_utilisateur = $id_utilisateur;
        $this->id_commande = $id_commande;
    }

    //Les méthodes utilisateur
    //... A faire plus tard
    public static function crediterPointsFidelite($id_utilisateur, $nombre_points, $source, $id_commande = null) {
        try {
            $db = Database::getInstance();

            if ($nombre_points <= 0) {
                return "Erreur : Le nombre de points à créditer doit être strictement supérieur à 0.";
            }

            $sourcesValides = ['commande', 'parrainage', 'jeu', 'offre'];
            if (!in_array($source, $sourcesValides)) {
                return "Erreur : Source de points invalide.";
            }

            $stmtUser = $db->prepare("SELECT id_utilisateur FROM utilisateur WHERE id_utilisateur = :id_utilisateur");
            $stmtUser->execute(['id_utilisateur' => $id_utilisateur]);
            if ($stmtUser->rowCount() === 0) {
                return "Erreur : Cet utilisateur n'existe pas.";
            }

            $db->beginTransaction();

            $sqlInsert = "INSERT INTO point_fidelite (id_utilisateur, nombre_points, source, id_commande, date_obtention) 
                          VALUES (:id_utilisateur, :nombre_points, :source, :id_commande, NOW())";
            $stmtInsert = $db->prepare($sqlInsert);
            $stmtInsert->execute([
                'id_utilisateur' => $id_utilisateur,
                'nombre_points' => $nombre_points,
                'source' => $source,
                'id_commande' => $id_commande
            ]);

            $sqlUpdate = "UPDATE utilisateur SET points_fidelite = points_fidelite + :nombre_points WHERE id_utilisateur = :id_utilisateur";
            $stmtUpdate = $db->prepare($sqlUpdate);
            $stmtUpdate->execute([
                'nombre_points' => $nombre_points,
                'id_utilisateur' => $id_utilisateur
            ]);

            $db->commit();
            return true;

        } catch (PDOException $e) {
            if (isset($db) && $db->inTransaction()) {
                $db->rollBack();
            }
            echo "Erreur crédit points : " . $e->getMessage();
            return false;
        }
    }

    //Fonction pour distribuer à filleur selon parrain, donc on fait des vérification d'existence et de cohérence entre un filleul et un parrain
    public static function appliquerParrainage($id_filleul, $code_parrainage) {
        try {
            $db = Database::getInstance();

            // Vérifier si le filleul existe et s'il a déjà un parrain
            $stmtFilleul = $db->prepare("SELECT id_utilisateur, code_parrainage FROM utilisateur WHERE id_utilisateur = :id_filleul");
            $stmtFilleul->execute(['id_filleul' => $id_filleul]);
            $filleul = $stmtFilleul->fetch(PDO::FETCH_ASSOC);

            if (!$filleul) {
                return "Erreur : Le compte filleul n'existe pas.";
            }

            if (!empty($filleul['code_parrainage'])) {
                return "Erreur : Ce filleul possède déjà un parrain.";
            }

            // Trouver le parrain grâce à son code parrainage unique (Correction du paramètre ici)
            $stmtParrain = $db->prepare("SELECT id_utilisateur, code_parrainage FROM utilisateur WHERE code_parrainage = :code_parrainage");
            $stmtParrain->execute(['code_parrainage' => $code_parrainage]);
            $parrain = $stmtParrain->fetch(PDO::FETCH_ASSOC);

            if (!$parrain) {
                return "Erreur : Le code parrain est invalide ou n'existe pas.";
            }

            $id_parrain = $parrain['id_utilisateur'];

            // Vérification de la règle : on ne peut pas se parrainer soi-même
            if ($id_parrain == $id_filleul) {
                return "Erreur : Un utilisateur ne peut pas se parrainer lui-même.";
            }

            // Enregistrer l'ID du parrain pour le filleul
            $sql = "UPDATE utilisateur SET id_parrain = :id_parrain WHERE id_utilisateur = :id_filleul";
            $stmtUpdate = $db->prepare($sql);
            $success = $stmtUpdate->execute([
                'id_parrain' => $id_parrain,
                'id_filleul' => $id_filleul
            ]);

            if ($success) {
                return true;
            }

            return "Erreur lors de l'application du parrainage.";

        } catch (PDOException $e) {
            echo "Erreur parrainage : " . $e->getMessage();
            return false;
        }
    }


    //APPLICATION DU CRUD
    //Création d'un point de fidélité
    // Les Backticks `` servent à dire à l'éditeur qu'il s'agit d'une colonne et non d'un mot clé du lange
    public function createPointFidelite($nombre_points, $date_obtention, $date_expiration, $source, $utilise, $id_utilisateur, $id_commande){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("INSERT INTO point_fidelite(nombre_points, date_obtention, date_expiration, source, utilise, id_utilisateur, id_commande) VALUES(?,?,?,?,?,?,?)");
        //Exécution de la requête
        $stmt->execute([$nombre_points, $date_obtention, $date_expiration, $source, $utilise, $id_utilisateur, $id_commande]);    
    }

    // Lecture d'un point de fidélité via l'ID
    public function ReadPointFidelite($id_point){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("SELECT * FROM point_fidelite WHERE id_point = ?");
        //Exécution
        $stmt->execute([$id_point]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Modification d'un point de fidélité via ID
    public function UpdatePointFidelite($id_point, $nombre_points, $date_obtention, $date_expiration, $source, $utilise, $id_utilisateur, $id_commande){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("UPDATE point_fidelite SET nombre_points = ?, date_obtention = ?, date_expiration = ?, source = ?, utilise = ?, id_utilisateur = ?, id_commande = ? WHERE id_point = ?");
        //Exécution
        $stmt->execute([$nombre_points, $date_obtention, $date_expiration, $source, $utilise, $id_utilisateur, $id_commande, $id_point]);
    }

    //Suppression d'un point de fidélité via ID
    public function DeletePointFidelite($id_point){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("DELETE FROM point_fidelite WHERE id_point = ?");
        //Exécution
        $stmt->execute([$id_point]);
    }
}
?>