-- ============================================================
--  FICHIER 1/5 : CREATION DE LA BASE ET DES TABLES
--  Projet : Mon Miam Miam (ZeDuc@Space)
--  Ici : colonnes, types, clés primaires, valeurs par défaut.
--  Les contraintes (FK, UNIQUE, CHECK) sont dans 02_contraintes.sql
-- ============================================================

DROP DATABASE IF EXISTS mon_miam_miam;
CREATE DATABASE mon_miam_miam CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE mon_miam_miam;

-- UTILISATEUR : étudiant, employé, gérant et admin dans une seule table (colonne role)
CREATE TABLE utilisateur (
    id_utilisateur   INT AUTO_INCREMENT,
    nom              VARCHAR(100) NOT NULL,
    email            VARCHAR(150) NOT NULL,
    mot_de_passe     VARCHAR(255) NOT NULL,
    telephone        VARCHAR(20),
    role             ENUM('etudiant','employe','gerant','admin') NOT NULL DEFAULT 'etudiant',
    statut_compte    ENUM('actif','inactif') NOT NULL DEFAULT 'actif',
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    localisation     VARCHAR(255),
    points_fidelite  INT NOT NULL DEFAULT 0,
    code_parrainage  VARCHAR(20),
    PRIMARY KEY (id_utilisateur)
) ENGINE=InnoDB;

-- PLAT
CREATE TABLE plat (
    id_plat      INT AUTO_INCREMENT,
    nom          VARCHAR(100) NOT NULL,
    description  TEXT,
    prix         DECIMAL(10,2) NOT NULL,
    categorie    VARCHAR(50),
    image        VARCHAR(255),
    disponible   TINYINT(1) NOT NULL DEFAULT 1,
    plat_du_jour TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id_plat)
) ENGINE=InnoDB;

-- COMMANDE (PASSER : id_utilisateur ; VALIDER : id_validateur + date_validation)
CREATE TABLE commande (
    id_commande       INT AUTO_INCREMENT,
    date_commande     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    montant_total     DECIMAL(10,2) NOT NULL DEFAULT 0,
    reduction         DECIMAL(10,2) NOT NULL DEFAULT 0,
    points_accumules  INT NOT NULL DEFAULT 0,
    points_utilises   INT NOT NULL DEFAULT 0,
    statut            ENUM('en_attente','validee','en_preparation','livree','annulee') NOT NULL DEFAULT 'en_attente',
    mode_service      ENUM('sur_place','livraison') NOT NULL DEFAULT 'sur_place',
    heure_arrivee     TIME NULL,
    adresse_livraison VARCHAR(255) NULL,
    id_utilisateur    INT NOT NULL,
    id_validateur     INT NULL,
    date_validation   DATETIME NULL,
    PRIMARY KEY (id_commande)
) ENGINE=InnoDB;

-- CONTENIR (association COMMANDE <-> PLAT avec quantite et prix_unitaire)
CREATE TABLE contenir (
    id_commande   INT NOT NULL,
    id_plat       INT NOT NULL,
    quantite      INT NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (id_commande, id_plat)
) ENGINE=InnoDB;

-- PAIEMENT (REGLER : id_commande)
CREATE TABLE paiement (
    id_paiement   INT AUTO_INCREMENT,
    montant       DECIMAL(10,2) NOT NULL,
    mode_paiement ENUM('mobile_money','carte_bancaire','points','especes') NOT NULL,
    statut        ENUM('en_attente','reussi','echoue','rembourse') NOT NULL DEFAULT 'en_attente',
    date_paiement DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reference     VARCHAR(100),
    id_commande   INT NOT NULL,
    PRIMARY KEY (id_paiement)
) ENGINE=InnoDB;

-- COMMENTAIRE (LAISSER : id_commande)
CREATE TABLE commentaire (
    id_commentaire   INT AUTO_INCREMENT,
    contenu          TEXT,
    note             TINYINT,
    date_commentaire DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_commande      INT NOT NULL,
    PRIMARY KEY (id_commentaire)
) ENGINE=InnoDB;

-- POINT_FIDELITE (POSSEDER : id_utilisateur ; PROVENIR : id_commande)
CREATE TABLE point_fidelite (
    id_point        INT AUTO_INCREMENT,
    nombre_points   INT NOT NULL,
    date_obtention  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_expiration DATE NULL,
    source          ENUM('commande','parrainage','jeu','offre') NOT NULL DEFAULT 'commande',
    utilise         TINYINT(1) NOT NULL DEFAULT 0,
    id_utilisateur  INT NOT NULL,
    id_commande     INT NULL,
    PRIMARY KEY (id_point)
) ENGINE=InnoDB;

-- PARRAINER (association réflexive : un filleul a un seul parrain)
CREATE TABLE parrainer (
    id_filleul         INT NOT NULL,
    id_parrain         INT NOT NULL,
    date_parrainage    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    recompense_obtenue TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id_filleul)
) ENGINE=InnoDB;

-- OFFRE (promotions, événements, mini-jeux)
CREATE TABLE offre (
    id_offre        INT AUTO_INCREMENT,
    titre           VARCHAR(150) NOT NULL,
    description     TEXT,
    affiche         VARCHAR(255),
    type            ENUM('promotion','evenement','jeu') NOT NULL,
    date_debut      DATE,
    date_fin        DATE,
    points_a_gagner INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id_offre)
) ENGINE=InnoDB;

-- PARTICIPER (UTILISATEUR <-> OFFRE)
CREATE TABLE participer (
    id_utilisateur     INT NOT NULL,
    id_offre           INT NOT NULL,
    date_participation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    points_gagnes      INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id_utilisateur, id_offre)
) ENGINE=InnoDB;

-- CONSENTEMENT_COOKIE (DONNER : id_utilisateur, vide si visiteur non connecté)
CREATE TABLE consentement_cookie (
    id_consentement   INT AUTO_INCREMENT,
    accepte           TINYINT(1) NOT NULL,
    date_consentement DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_utilisateur    INT NULL,
    PRIMARY KEY (id_consentement)
) ENGINE=InnoDB;

-- RECLAMATION
--  DEPOSER   : id_utilisateur
--  CONCERNER : id_commande (optionnel)
--  REPONDRE  : id_employe, reponse, date_reponse
--  ARBITRER  : id_arbitre, decision, date_decision
CREATE TABLE reclamation (
    id_reclamation   INT AUTO_INCREMENT,
    objet            VARCHAR(150) NOT NULL,
    description      TEXT,
    date_reclamation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut           ENUM('en_attente','en_cours','resolue','rejetee') NOT NULL DEFAULT 'en_attente',
    id_utilisateur   INT NOT NULL,
    id_commande      INT NULL,
    id_employe       INT NULL,
    reponse          TEXT NULL,
    date_reponse     DATETIME NULL,
    id_arbitre       INT NULL,
    decision         VARCHAR(255) NULL,
    date_decision    DATETIME NULL,
    PRIMARY KEY (id_reclamation)
) ENGINE=InnoDB;

-- PARAMETRE_APPLICATION
CREATE TABLE parametre_application (
    id_parametre INT AUTO_INCREMENT,
    cle          VARCHAR(100) NOT NULL,
    valeur       VARCHAR(255) NOT NULL,
    description  VARCHAR(255),
    PRIMARY KEY (id_parametre)
) ENGINE=InnoDB;

-- MODIFIER (UTILISATEUR <-> PARAMETRE : historique des modifications)
CREATE TABLE modifier (
    id_utilisateur    INT NOT NULL,
    id_parametre      INT NOT NULL,
    date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_utilisateur, id_parametre, date_modification)
) ENGINE=InnoDB;
