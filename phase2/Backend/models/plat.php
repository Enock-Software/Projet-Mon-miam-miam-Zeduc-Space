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