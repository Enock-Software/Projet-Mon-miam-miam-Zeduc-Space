-- ============================================================
--  FICHIER 2/5 : CONTRAINTES (UNIQUE, CHECK, CLES ETRANGERES)
--  A exécuter APRES 01_creation_tables.sql
-- ============================================================

USE mon_miam_miam;

-- ------------------------------------------------------------
-- 1) Contraintes d'unicité
-- ------------------------------------------------------------
ALTER TABLE utilisateur
    ADD CONSTRAINT uq_utilisateur_email    UNIQUE (email),
    ADD CONSTRAINT uq_utilisateur_parrain  UNIQUE (code_parrainage);

ALTER TABLE paiement
    ADD CONSTRAINT uq_paiement_commande    UNIQUE (id_commande);      -- 1 commande = 0 ou 1 paiement

ALTER TABLE commentaire
    ADD CONSTRAINT uq_commentaire_commande UNIQUE (id_commande);      -- 1 commande = 0 ou 1 commentaire

ALTER TABLE parametre_application
    ADD CONSTRAINT uq_parametre_cle        UNIQUE (cle);

-- ------------------------------------------------------------
-- 2) Contraintes de validité (CHECK)
-- ------------------------------------------------------------
ALTER TABLE utilisateur
    ADD CONSTRAINT ck_utilisateur_points   CHECK (points_fidelite >= 0);

ALTER TABLE plat
    ADD CONSTRAINT ck_plat_prix            CHECK (prix > 0);

ALTER TABLE commande
    ADD CONSTRAINT ck_commande_montant     CHECK (montant_total >= 0 AND reduction >= 0),
    ADD CONSTRAINT ck_commande_points      CHECK (points_accumules >= 0 AND points_utilises >= 0),
    ADD CONSTRAINT ck_commande_livraison   CHECK (mode_service = 'sur_place' OR adresse_livraison IS NOT NULL);

ALTER TABLE contenir
    ADD CONSTRAINT ck_contenir_quantite    CHECK (quantite > 0),
    ADD CONSTRAINT ck_contenir_prix        CHECK (prix_unitaire >= 0);

ALTER TABLE paiement
    ADD CONSTRAINT ck_paiement_montant     CHECK (montant >= 0);

ALTER TABLE commentaire
    ADD CONSTRAINT ck_commentaire_note     CHECK (note BETWEEN 1 AND 5);

ALTER TABLE point_fidelite
    ADD CONSTRAINT ck_point_nombre         CHECK (nombre_points > 0);

ALTER TABLE parrainer
    ADD CONSTRAINT ck_parrainer_different  CHECK (id_parrain <> id_filleul);   -- on ne se parraine pas soi-même

ALTER TABLE offre
    ADD CONSTRAINT ck_offre_dates          CHECK (date_fin IS NULL OR date_debut IS NULL OR date_fin >= date_debut);

-- ------------------------------------------------------------
-- 3) Clés étrangères (une par association du MCD)
-- ------------------------------------------------------------
-- PASSER (utilisateur 0,N -> commande 1,1)
ALTER TABLE commande
    ADD CONSTRAINT fk_commande_utilisateur  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur),
    -- VALIDER (utilisateur 0,N -> commande 0,1)
    ADD CONSTRAINT fk_commande_validateur   FOREIGN KEY (id_validateur)  REFERENCES utilisateur(id_utilisateur) ON DELETE SET NULL;

-- CONTENIR (commande 1,N <-> plat 0,N)
ALTER TABLE contenir
    ADD CONSTRAINT fk_contenir_commande     FOREIGN KEY (id_commande) REFERENCES commande(id_commande) ON DELETE CASCADE,
    ADD CONSTRAINT fk_contenir_plat         FOREIGN KEY (id_plat)     REFERENCES plat(id_plat);

-- REGLER (commande 0,1 -> paiement 1,1)
ALTER TABLE paiement
    ADD CONSTRAINT fk_paiement_commande     FOREIGN KEY (id_commande) REFERENCES commande(id_commande) ON DELETE CASCADE;

-- LAISSER (commande 0,1 -> commentaire 1,1)
ALTER TABLE commentaire
    ADD CONSTRAINT fk_commentaire_commande  FOREIGN KEY (id_commande) REFERENCES commande(id_commande) ON DELETE CASCADE;

-- POSSEDER (utilisateur 0,N -> point 1,1) et PROVENIR (commande 0,N -> point 0,1)
ALTER TABLE point_fidelite
    ADD CONSTRAINT fk_point_utilisateur     FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
    ADD CONSTRAINT fk_point_commande        FOREIGN KEY (id_commande)    REFERENCES commande(id_commande) ON DELETE SET NULL;

-- PARRAINER (réflexive)
ALTER TABLE parrainer
    ADD CONSTRAINT fk_parrainer_filleul     FOREIGN KEY (id_filleul) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
    ADD CONSTRAINT fk_parrainer_parrain     FOREIGN KEY (id_parrain) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE;

-- PARTICIPER (utilisateur <-> offre)
ALTER TABLE participer
    ADD CONSTRAINT fk_participer_utilisateur FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
    ADD CONSTRAINT fk_participer_offre       FOREIGN KEY (id_offre)       REFERENCES offre(id_offre) ON DELETE CASCADE;

-- DONNER (utilisateur 0,N -> consentement 0,1)
ALTER TABLE consentement_cookie
    ADD CONSTRAINT fk_cookie_utilisateur    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE SET NULL;

-- DEPOSER, CONCERNER, REPONDRE, ARBITRER (réclamation)
ALTER TABLE reclamation
    ADD CONSTRAINT fk_reclamation_utilisateur FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
    ADD CONSTRAINT fk_reclamation_commande    FOREIGN KEY (id_commande)    REFERENCES commande(id_commande) ON DELETE SET NULL,
    ADD CONSTRAINT fk_reclamation_employe     FOREIGN KEY (id_employe)     REFERENCES utilisateur(id_utilisateur) ON DELETE SET NULL,
    ADD CONSTRAINT fk_reclamation_arbitre     FOREIGN KEY (id_arbitre)     REFERENCES utilisateur(id_utilisateur) ON DELETE SET NULL;

-- MODIFIER (utilisateur <-> paramètre)
ALTER TABLE modifier
    ADD CONSTRAINT fk_modifier_utilisateur  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
    ADD CONSTRAINT fk_modifier_parametre    FOREIGN KEY (id_parametre)   REFERENCES parametre_application(id_parametre) ON DELETE CASCADE;
