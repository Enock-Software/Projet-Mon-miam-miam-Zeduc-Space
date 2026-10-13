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