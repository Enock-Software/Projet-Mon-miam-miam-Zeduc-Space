-- ============================================================
--  FICHIER 5/5 : SUPPRESSION / REINITIALISATION
--  A utiliser pour tout effacer et recommencer à zéro.
--  Après ce fichier, ré-exécute 01, 02 puis 03.
-- ============================================================

USE mon_miam_miam;

-- Option A : vider uniquement les données (on garde les tables)
-- (décommente ce bloc si tu veux juste repartir d'un jeu de données propre)
-- SET FOREIGN_KEY_CHECKS = 0;
-- TRUNCATE TABLE modifier;
-- TRUNCATE TABLE reclamation;
-- TRUNCATE TABLE consentement_cookie;
-- TRUNCATE TABLE participer;
-- TRUNCATE TABLE offre;
-- TRUNCATE TABLE parrainer;
-- TRUNCATE TABLE point_fidelite;
-- TRUNCATE TABLE commentaire;
-- TRUNCATE TABLE paiement;
-- TRUNCATE TABLE contenir;
-- TRUNCATE TABLE commande;
-- TRUNCATE TABLE plat;
-- TRUNCATE TABLE parametre_application;
-- TRUNCATE TABLE utilisateur;
-- SET FOREIGN_KEY_CHECKS = 1;

-- Option B : supprimer les tables une par une (ordre inverse des dépendances)
DROP TABLE IF EXISTS modifier;
DROP TABLE IF EXISTS parametre_application;
DROP TABLE IF EXISTS reclamation;
DROP TABLE IF EXISTS consentement_cookie;
DROP TABLE IF EXISTS participer;
DROP TABLE IF EXISTS offre;
DROP TABLE IF EXISTS parrainer;
DROP TABLE IF EXISTS point_fidelite;
DROP TABLE IF EXISTS commentaire;
DROP TABLE IF EXISTS paiement;
DROP TABLE IF EXISTS contenir;
DROP TABLE IF EXISTS commande;
DROP TABLE IF EXISTS plat;
DROP TABLE IF EXISTS utilisateur;

-- Option C : supprimer toute la base
DROP DATABASE IF EXISTS mon_miam_miam;
