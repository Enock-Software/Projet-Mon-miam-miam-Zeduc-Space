-- ============================================================
--  FICHIER 4/5 : REQUETES DE TEST ET DE VERIFICATION
--  A exécuter APRES 01, 02 et 03.
--  Chaque requête correspond à une fonctionnalité du cahier des charges.
-- ============================================================

USE mon_miam_miam;

-- 1) Nombre de lignes par table (vérifie que l'import a marché)
SELECT 'utilisateur' AS table_nom, COUNT(*) AS nb FROM utilisateur
UNION ALL SELECT 'plat', COUNT(*) FROM plat
UNION ALL SELECT 'commande', COUNT(*) FROM commande
UNION ALL SELECT 'contenir', COUNT(*) FROM contenir
UNION ALL SELECT 'paiement', COUNT(*) FROM paiement
UNION ALL SELECT 'commentaire', COUNT(*) FROM commentaire
UNION ALL SELECT 'point_fidelite', COUNT(*) FROM point_fidelite
UNION ALL SELECT 'parrainer', COUNT(*) FROM parrainer
UNION ALL SELECT 'offre', COUNT(*) FROM offre
UNION ALL SELECT 'participer', COUNT(*) FROM participer
UNION ALL SELECT 'consentement_cookie', COUNT(*) FROM consentement_cookie
UNION ALL SELECT 'reclamation', COUNT(*) FROM reclamation
UNION ALL SELECT 'parametre_application', COUNT(*) FROM parametre_application
UNION ALL SELECT 'modifier', COUNT(*) FROM modifier;

-- 2) Menu du jour : plats disponibles (avec le plat du jour en premier)
SELECT nom, prix, categorie, plat_du_jour
FROM plat
WHERE disponible = 1
ORDER BY plat_du_jour DESC, categorie, nom;

-- 3) Historique des commandes d'un étudiant (ex : Aminatou, id 5)
SELECT c.id_commande, c.date_commande, c.mode_service, c.statut, c.montant_total, c.points_accumules
FROM commande c
WHERE c.id_utilisateur = 5
ORDER BY c.date_commande DESC;

-- 4) Détail d'une commande (ex : commande 1)
SELECT c.id_commande, p.nom AS plat, ct.quantite, ct.prix_unitaire,
       ct.quantite * ct.prix_unitaire AS sous_total
FROM commande c
JOIN contenir ct ON ct.id_commande = c.id_commande
JOIN plat p      ON p.id_plat = ct.id_plat
WHERE c.id_commande = 1;

-- 5) Vérification : montant_total = somme des lignes - réduction (doit retourner 0 ligne)
SELECT c.id_commande, c.montant_total, SUM(ct.quantite * ct.prix_unitaire) - c.reduction AS montant_calcule
FROM commande c
JOIN contenir ct ON ct.id_commande = c.id_commande
GROUP BY c.id_commande, c.montant_total, c.reduction
HAVING c.montant_total <> montant_calcule;

-- 6) Solde de points : colonne utilisateur.points_fidelite vs somme réelle de l'historique
SELECT u.id_utilisateur, u.nom, u.points_fidelite AS solde_stocke,
       COALESCE(SUM(CASE WHEN pf.utilise = 0 THEN pf.nombre_points END), 0) AS solde_calcule
FROM utilisateur u
LEFT JOIN point_fidelite pf ON pf.id_utilisateur = u.id_utilisateur
WHERE u.role = 'etudiant'
GROUP BY u.id_utilisateur, u.nom, u.points_fidelite;

-- 7) Top 10 des meilleurs clients (nombre de commandes non annulées)
--    Pour filtrer : changer l'intervalle de dates (jour, semaine, mois)
SELECT u.nom, COUNT(c.id_commande) AS nb_commandes, SUM(c.montant_total) AS total_depense
FROM utilisateur u
JOIN commande c ON c.id_utilisateur = u.id_utilisateur
WHERE c.statut <> 'annulee'
  AND c.date_commande BETWEEN '2026-10-01 00:00:00' AND '2026-10-31 23:59:59'   -- mois
GROUP BY u.id_utilisateur, u.nom
ORDER BY nb_commandes DESC, total_depense DESC
LIMIT 10;

-- 8) Statistiques de ventes de la semaine (par jour, commandes réussies)
SELECT DATE(c.date_commande) AS jour, COUNT(*) AS nb_commandes, SUM(c.montant_total) AS chiffre_affaires
FROM commande c
WHERE c.statut IN ('validee','en_preparation','livree')
  AND c.date_commande BETWEEN '2026-10-01 00:00:00' AND '2026-10-08 23:59:59'
GROUP BY DATE(c.date_commande)
ORDER BY jour;

-- 9) Plats les plus vendus
SELECT p.nom, SUM(ct.quantite) AS quantite_vendue
FROM contenir ct
JOIN plat p     ON p.id_plat = ct.id_plat
JOIN commande c ON c.id_commande = ct.id_commande
WHERE c.statut <> 'annulee'
GROUP BY p.id_plat, p.nom
ORDER BY quantite_vendue DESC;

-- 10) Commandes en attente de validation (espace employé)
SELECT c.id_commande, u.nom AS client, c.date_commande, c.mode_service, c.montant_total
FROM commande c
JOIN utilisateur u ON u.id_utilisateur = c.id_utilisateur
WHERE c.statut = 'en_attente'
ORDER BY c.date_commande;

-- 11) Filleuls d'un parrain et état de la récompense (ex : Aminatou, id 5)
SELECT f.nom AS filleul, pa.date_parrainage,
       CASE WHEN pa.recompense_obtenue = 1 THEN 'récompense attribuée' ELSE 'en attente' END AS etat
FROM parrainer pa
JOIN utilisateur f ON f.id_utilisateur = pa.id_filleul
WHERE pa.id_parrain = 5;

-- 12) Réclamations non résolues avec client, employé et arbitre
SELECT r.id_reclamation, r.objet, r.statut, cl.nom AS client,
       emp.nom AS employe_repondeur, arb.nom AS arbitre
FROM reclamation r
JOIN utilisateur cl        ON cl.id_utilisateur  = r.id_utilisateur
LEFT JOIN utilisateur emp  ON emp.id_utilisateur = r.id_employe
LEFT JOIN utilisateur arb  ON arb.id_utilisateur = r.id_arbitre
WHERE r.statut IN ('en_attente','en_cours');

-- 13) Points qui vont expirer dans les 12 prochains mois et ne sont pas utilisés
SELECT u.nom, pf.nombre_points, pf.date_expiration
FROM point_fidelite pf
JOIN utilisateur u ON u.id_utilisateur = pf.id_utilisateur
WHERE pf.utilise = 0
ORDER BY pf.date_expiration;

-- 14) Test des contraintes : chacune de ces lignes doit ÉCHOUER (enlève les -- pour tester)
-- INSERT INTO utilisateur (nom, email, mot_de_passe) VALUES ('Doublon', 'admin@zeduc.cm', 'x');   -- email déjà pris (UNIQUE)
-- INSERT INTO commentaire (contenu, note, id_commande) VALUES ('test', 9, 3);                      -- note hors 1..5 (CHECK)
-- INSERT INTO commande (id_utilisateur, mode_service) VALUES (999, 'sur_place');                   -- utilisateur inexistant (FK)
-- INSERT INTO parrainer (id_filleul, id_parrain) VALUES (5, 5);                                    -- auto-parrainage (CHECK)
