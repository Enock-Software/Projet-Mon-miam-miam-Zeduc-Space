<!-- On utilise le singleton poru éviter d'ouvrir une nouvelle connexion à chaque fois qu'on en a besoin. -->

<!-- Dans une application web, multiplier les connexions sature MySQL et ralentit tout. Le singleton garantit qu'il n'y a qu'une seule et unique instance de connexion active partagée dans toute l'application. -->

<!-- Le singleton est un patron de conception basé sur deux rêgles: -->
<!-- -Personne ne peut faire de new de l'extérieur (le constructeur est private) -->
<!-- -Une méthode statique unique qui vérifie si al connexion existe déjà, si oui elle renvoie, si non elle la crée une seule fois. -->

<?php
class Database {
    private static ?PDO $instance = null;

    // Constructeur privé pour empêcher l'instanciation directe
    private function __construct() {}

    // Méthode unique pour récupérer l'instance de PDO
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    'mysql:host=' . DB_SERVER . ';dbname=' . DB_DATABASE . ';charset=utf8mb4',
                    DB_USERNAME,
                    DB_PASSWORD,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
            } catch (PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}