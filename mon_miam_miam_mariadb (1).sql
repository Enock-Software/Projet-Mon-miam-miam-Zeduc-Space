--- =====================================================
--  Mon Miam Miam : script de création MariaDB
--  13 tables, à exécuter en entier (ordre respecté)
-- =====================================================

DROP DATABASE IF EXISTS mon_miam_miam;
CREATE DATABASE mon_miam_miam
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE mon_miam_miam;

-- -----------------------------------------------------
-- 1. UTILISATEUR (étudiant, employé, gérant, administrateur)
--    + PARRAINER (clé étrangère réflexive id_parrain)
-- -----------------------------------------------------
CREATE TABLE UTILISATEUR (
    id_utilisateur      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom                 VARCHAR(100) NOT NULL,
    email               VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe        VARCHAR(255) NOT NULL,          -- stocker un hash (bcrypt), jamais en clair
    telephone           VARCHAR(20),
    role                ENUM('etudiant','employe','gerant','administrateur')
                        NOT NULL DEFAULT 'etudiant',
    statut_compte       ENUM('actif','inactif') NOT NULL DEFAULT 'actif',
    date_inscription    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    localisation        VARCHAR(255),
    points_fidelite     INT UNSIGNED NOT NULL DEFAULT 0,
    code_parrainage     VARCHAR(20) UNIQUE,
    id_parrain          INT UNSIGNED NULL,              -- PARRAINER (0,1 côté filleul)
    date_parrainage     DATETIME NULL,
    recompense_obtenue  BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT fk_utilisateur_parrain
        FOREIGN KEY (id_parrain) REFERENCES UTILISATEUR(id_utilisateur)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 2. PLAT
-- -----------------------------------------------------
CREATE TABLE PLAT (
    id_plat        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom            VARCHAR(120) NOT NULL,
    description    TEXT,
    prix           DECIMAL(10,0) NOT NULL CHECK (prix >= 0),   -- en FCFA
    categorie      VARCHAR(50),
    image          VARCHAR(255),
    disponible     BOOLEAN NOT NULL DEFAULT TRUE,              -- FALSE = plat épuisé
    plat_du_jour   BOOLEAN NOT NULL DEFAULT FALSE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 3. OFFRE (promotion, événement ou mini-jeu)
-- -----------------------------------------------------
CREATE TABLE OFFRE (
    id_offre         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre            VARCHAR(150) NOT NULL,
    description      TEXT,
    affiche          VARCHAR(255),                             -- chemin de l'affiche
    type             ENUM('promotion','evenement','mini_jeu') NOT NULL,
    date_debut       DATETIME NOT NULL,
    date_fin         DATETIME NOT NULL,
    points_a_gagner  INT UNSIGNED NOT NULL DEFAULT 0,
    CONSTRAINT ck_offre_dates CHECK (date_fin >= date_debut)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 4. PARAMETRE_APPLICATION
-- -----------------------------------------------------
CREATE TABLE PARAMETRE_APPLICATION (
    id_parametre  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cle           VARCHAR(100) NOT NULL UNIQUE,   -- ex. heures_ouverture, taux_conversion_points
    valeur        VARCHAR(255) NOT NULL,
    description   VARCHAR(255)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 5. COMMANDE
--    PASSER (id_utilisateur) + VALIDER (id_employe, date_validation)
-- -----------------------------------------------------
CREATE TABLE COMMANDE (
    id_commande       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date_commande     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    montant_total     DECIMAL(10,0) NOT NULL DEFAULT 0,
    reduction         DECIMAL(10,0) NOT NULL DEFAULT 0,
    points_accumules  INT UNSIGNED NOT NULL DEFAULT 0,       -- 1000 F = 1 point
    points_utilises   INT UNSIGNED NOT NULL DEFAULT 0,       -- 15 points = 1000 F
    statut            ENUM('panier','en_attente','en_preparation','prete','servie','annulee')
                      NOT NULL DEFAULT 'panier',
    mode_service      ENUM('sur_place','livraison') NOT NULL,
    heure_arrivee     TIME NULL,                             -- si sur place
    adresse_livraison VARCHAR(255) NULL,                     -- si livraison
    date_validation   DATETIME NULL,
    id_utilisateur    INT UNSIGNED NOT NULL,                 -- PASSER (1,1)
    id_employe        INT UNSIGNED NULL,                     -- VALIDER (0,1)
    CONSTRAINT fk_commande_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_commande_employe
        FOREIGN KEY (id_employe) REFERENCES UTILISATEUR(id_utilisateur)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 6. CONTENIR (COMMANDE <-> PLAT)
-- -----------------------------------------------------
CREATE TABLE CONTENIR (
    id_commande    INT UNSIGNED NOT NULL,
    id_plat        INT UNSIGNED NOT NULL,
    quantite       INT UNSIGNED NOT NULL DEFAULT 1 CHECK (quantite > 0),
    prix_unitaire  DECIMAL(10,0) NOT NULL,                   -- prix figé au moment de la commande
    PRIMARY KEY (id_commande, id_plat),
    CONSTRAINT fk_contenir_commande
        FOREIGN KEY (id_commande) REFERENCES COMMANDE(id_commande)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_contenir_plat
        FOREIGN KEY (id_plat) REFERENCES PLAT(id_plat)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 7. PAIEMENT (REGLER : une commande a au plus un paiement)
-- -----------------------------------------------------
CREATE TABLE PAIEMENT (
    id_paiement    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    montant        DECIMAL(10,0) NOT NULL,
    mode_paiement  ENUM('carte_bancaire','mobile_money','autre') NOT NULL,
    statut         ENUM('en_attente','valide','echoue','solde_insuffisant')
                   NOT NULL DEFAULT 'en_attente',
    date_paiement  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reference      VARCHAR(100),                             -- référence de la passerelle de paiement
    id_commande    INT UNSIGNED NOT NULL UNIQUE,
    CONSTRAINT fk_paiement_commande
        FOREIGN KEY (id_commande) REFERENCES COMMANDE(id_commande)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 8. POINT_FIDELITE
--    POSSEDER (id_utilisateur) + PROVENIR (id_commande, facultatif)
-- -----------------------------------------------------
CREATE TABLE POINT_FIDELITE (
    id_point         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_points    INT UNSIGNED NOT NULL,
    date_obtention   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_expiration  DATETIME NOT NULL,                      -- ex. obtention + 12 mois
    source           ENUM('commande','parrainage','jeu','manuel') NOT NULL,
    utilise          BOOLEAN NOT NULL DEFAULT FALSE,
    id_utilisateur   INT UNSIGNED NOT NULL,                  -- POSSEDER (1,1)
    id_commande      INT UNSIGNED NULL,                      -- PROVENIR (0,1)
    CONSTRAINT fk_point_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_point_commande
        FOREIGN KEY (id_commande) REFERENCES COMMANDE(id_commande)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 9. PARTICIPER (UTILISATEUR <-> OFFRE)
-- -----------------------------------------------------
CREATE TABLE PARTICIPER (
    id_utilisateur      INT UNSIGNED NOT NULL,
    id_offre            INT UNSIGNED NOT NULL,
    date_participation  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    points_gagnes       INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id_utilisateur, id_offre),
    CONSTRAINT fk_participer_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_participer_offre
        FOREIGN KEY (id_offre) REFERENCES OFFRE(id_offre)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 10. RECLAMATION
--     DEPOSER (étudiant) + CONCERNER (commande) +
--     REPONDRE (employé) + ARBITRER (gérant)
-- -----------------------------------------------------
CREATE TABLE RECLAMATION (
    id_reclamation    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    objet             VARCHAR(150) NOT NULL,
    description       TEXT NOT NULL,
    date_reclamation  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut            ENUM('deposee','en_traitement','reponse_proposee','validee','rejetee')
                      NOT NULL DEFAULT 'deposee',
    reponse           TEXT NULL,                             -- REPONDRE
    date_reponse      DATETIME NULL,
    decision          ENUM('validee','rejetee') NULL,        -- ARBITRER
    date_decision     DATETIME NULL,
    id_utilisateur    INT UNSIGNED NOT NULL,                 -- DEPOSER (1,1)
    id_commande       INT UNSIGNED NULL,                     -- CONCERNER (0,1)
    id_employe        INT UNSIGNED NULL,                     -- REPONDRE (0,1)
    id_gerant         INT UNSIGNED NULL,                     -- ARBITRER (0,1)
    CONSTRAINT fk_reclamation_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reclamation_commande
        FOREIGN KEY (id_commande) REFERENCES COMMANDE(id_commande)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_reclamation_employe
        FOREIGN KEY (id_employe) REFERENCES UTILISATEUR(id_utilisateur)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_reclamation_gerant
        FOREIGN KEY (id_gerant) REFERENCES UTILISATEUR(id_utilisateur)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 11. COMMENTAIRE (LAISSER : au plus un par commande)
-- -----------------------------------------------------
CREATE TABLE COMMENTAIRE (
    id_commentaire    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contenu           TEXT NOT NULL,
    note              TINYINT UNSIGNED NULL CHECK (note BETWEEN 1 AND 5),
    date_commentaire  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_commande       INT UNSIGNED NOT NULL UNIQUE,
    CONSTRAINT fk_commentaire_commande
        FOREIGN KEY (id_commande) REFERENCES COMMANDE(id_commande)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 12. CONSENTEMENT_COOKIE (DONNER : utilisateur facultatif)
-- -----------------------------------------------------
CREATE TABLE CONSENTEMENT_COOKIE (
    id_consentement    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    accepte            BOOLEAN NOT NULL,
    date_consentement  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_utilisateur     INT UNSIGNED NULL,
    CONSTRAINT fk_cookie_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- 13. MODIFIER (UTILISATEUR admin <-> PARAMETRE_APPLICATION)
-- -----------------------------------------------------
CREATE TABLE MODIFIER (
    id_utilisateur     INT UNSIGNED NOT NULL,
    id_parametre       INT UNSIGNED NOT NULL,
    date_modification  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_utilisateur, id_parametre, date_modification),
    CONSTRAINT fk_modifier_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES UTILISATEUR(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_modifier_parametre
        FOREIGN KEY (id_parametre) REFERENCES PARAMETRE_APPLICATION(id_parametre)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Paramètres initiaux (règles du cahier des charges)
-- -----------------------------------------------------
INSERT INTO PARAMETRE_APPLICATION (cle, valeur, description) VALUES
 ('taux_points_par_fcfa',    '1000', '1 point gagné pour chaque tranche de 1000 F dépensés'),
 ('points_pour_reduction',   '15',   'Nombre de points nécessaires pour une réduction'),
 ('valeur_reduction_fcfa',   '1000', 'Réduction obtenue pour 15 points (en F)'),
 ('validite_points_mois',    '12',   'Durée de validité des points de fidélité (mois)'),
 ('heures_ouverture',        '08:00-22:00', 'Horaires d''ouverture du restaurant');
