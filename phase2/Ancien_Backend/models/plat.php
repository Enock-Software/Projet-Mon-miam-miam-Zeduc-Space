<?php
class plat{
    //Attributs aux mêmes noms et caractéristiques que ceux de la BDD
    private ?PDO $pdo;
    private $id_plat;
    private $nom;
    private $description;
    private $prix;
    private $categorie;
    private $image;
    private $disponible;
    private $plat_du_jour;

    //Le constructeur pour initialiser les objets
    public function __construct($id_plat, $nom, $description, $prix, $categorie, $image, $disponible, $plat_du_jour)
    {
        $this->pdo = Database::getInstance();
        $this->id_plat = $id_plat;
        $this->nom = $nom;
        $this->description = $description;
        $this->prix = $prix;
        $this->categorie = $categorie;
        $this->image = $image;
        $this->disponible = $disponible;
        $this->plat_du_jour = $plat_du_jour;
    }

    //Les méthodes utilisateur
    //... A faire plus tard
    //Fonction pour savoir ce qui est dispo sur le menu
    // Récupération des plats où disponible = 1, triés en plaçant le plat_du_jour = 1 en premier
    public static function getMenuDuJour() {
        try {
            $db = Database::getInstance();
            // Tri SQL pour forcer le plat_du_jour (1) en haut de liste, puis le reste
            $stmt = $db->prepare("SELECT * FROM plat WHERE disponible = 1 ORDER BY (plat_du_jour = 1) DESC, nom ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Erreur menu du jour : " . $e->getMessage();
            return [];
        }
    }

    //Fonction pour mettre à jour les plats via id tout en vérifiant leur existence et leur validité de prix (genre positif)
    public static function modifierPlat($id_plat, $data) {
        try {
            $prix = $data['prix'] ?? 0;

            if ($prix <= 0) {
                return "Erreur : Le prix du plat doit être strictement supérieur à 0.";
            }

            $db = Database::getInstance();

            $checkStmt = $db->prepare("SELECT id_plat FROM plat WHERE id_plat = :id_plat");
            $checkStmt->execute(['id_plat' => $id_plat]);

            if ($checkStmt->rowCount() === 0) {
                return "Erreur : Ce plat n'existe pas dans la base de données.";
            }

            $sql = "UPDATE plat SET nom = :nom, description = :description, prix = :prix, disponible = :disponible, plat_du_jour = :plat_du_jour, image = :image WHERE id_plat = :id_plat";
            
            $stmt = $db->prepare($sql);
            $success = $stmt->execute([
                'nom' => $data['nom'] ?? '',
                'description' => $data['description'] ?? '',
                'prix' => $prix,
                'disponible' => $data['disponible'] ?? 1,
                'plat_du_jour' => $data['plat_du_jour'] ?? 0,
                'image' => $data['image'] ?? '',
                'id_plat' => $id_plat
            ]);

            return $success ? true : "Erreur lors de la modification du plat.";

        } catch (PDOException $e) {
            echo "Erreur modification plat : " . $e->getMessage();
            return false;
        }
    }

    //APPLICATION DU CRUD
    //Création d'un plat
    // Les Backticks `` servent à dire à l'éditeur qu'il s'agit d'une colonne et non d'un mot clé du lange
    public function createPlat($nom, $description, $prix, $categorie, $image, $disponible, $plat_du_jour){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("INSERT INTO plat(nom, `description`, prix, categorie, `image`, disponible, plat_du_jour) VALUES(?,?,?,?,?,?,?)");
        //Exécution de la requête
        $stmt->execute([$nom, $description, $prix, $categorie, $image, $disponible, $plat_du_jour]);    
    }

    // Lecture d'un plat via l'ID
    public function ReadPlat($id_plat){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("SELECT * FROM plat WHERE id_plat = ?");
        //Exécution
        $stmt->execute([$id_plat]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Modification d'un plat via ID
    public function UpdatePlat($id_plat, $nom, $description, $prix, $categorie, $image, $disponible, $plat_du_jour){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("UPDATE plat SET nom = ?, `description` = ?, prix = ?, categorie = ?, `image` = ?, disponible = ?, plat_du_jour = ? WHERE id_plat = ?");
        //Exécution
        $stmt->execute([$nom, $description, $prix, $categorie, $image, $disponible, $plat_du_jour, $id_plat]);
    }

    //Suppression d'un plat via ID
    public function DeletePlat($id_plat){
        //Préparation de la requête
        $stmt = $this->pdo->prepare("DELETE FROM plat WHERE id_plat = ?");
        //Exécution
        $stmt->execute([$id_plat]);
    }
}
?>