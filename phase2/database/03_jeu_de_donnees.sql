-- ============================================================
--  FICHIER 3/5 : JEU DE DONNEES DE TEST
--  A exécuter APRES 01 et 02.
--  Tous les comptes ont le mot de passe : Test1234
--  (les mots de passe sont hachés en bcrypt, comme avec password_hash() en PHP)
--  Règles du cahier des charges : 1000 F dépensés = 1 point ; 15 points = 1000 F de réduction
-- ============================================================

USE mon_miam_miam;

-- ------------------------------------------------------------
-- UTILISATEUR (1 admin, 1 gérant, 2 employés, 5 étudiants)
-- points_fidelite = solde actuel (somme des points non utilisés)
-- ------------------------------------------------------------
INSERT INTO utilisateur (id_utilisateur, nom, email, mot_de_passe, telephone, role, statut_compte, date_inscription, localisation, points_fidelite, code_parrainage) VALUES
(1, 'Admin ZeDuc',      'admin@zeduc.cm',     '$2y$10$BNCGG1T3E59JqEWaR17KcuaYlw28ec4ypZxkENreRdWMzYzckX3kC', '699000001', 'admin',    'actif', '2026-09-01 08:00:00', 'Résidence La Terrasse', 0, NULL),
(2, 'Mr Miam Miam',     'gerant@zeduc.cm',    '$2y$10$BNCGG1T3E59JqEWaR17KcuaYlw28ec4ypZxkENreRdWMzYzckX3kC', '699000002', 'gerant',   'actif', '2026-09-01 08:05:00', 'Résidence La Terrasse', 0, NULL),
(3, 'Paul Essomba',     'paul@zeduc.cm',      '$2y$10$BNCGG1T3E59JqEWaR17KcuaYlw28ec4ypZxkENreRdWMzYzckX3kC', '699000003', 'employe',  'actif', '2026-09-02 09:00:00', 'Yansoki, Douala',       0, NULL),
(4, 'Carine Tchoua',    'carine@zeduc.cm',    '$2y$10$BNCGG1T3E59JqEWaR17KcuaYlw28ec4ypZxkENreRdWMzYzckX3kC', '699000004', 'employe',  'actif', '2026-09-02 09:10:00', 'Yansoki, Douala',       0, NULL),
(5, 'Aminatou Bello',   'aminatou@example.com','$2y$10$BNCGG1T3E59JqEWaR17KcuaYlw28ec4ypZxkENreRdWMzYzckX3kC','677100001', 'etudiant', 'actif', '2026-09-10 10:00:00', 'Résidence La Terrasse, chambre 12', 8, 'AMI5X2'),
(6, 'Brice Nkomo',      'brice@example.com',  '$2y$10$BNCGG1T3E59JqEWaR17KcuaYlw28ec4ypZxkENreRdWMzYzckX3kC', '677100002', 'etudiant', 'actif', '2026-09-20 11:30:00', 'Yansoki, Douala',       3, 'BRI6K9'),
(7, 'Cynthia Manga',    'cynthia@example.com','$2y$10$BNCGG1T3E59JqEWaR17KcuaYlw28ec4ypZxkENreRdWMzYzckX3kC', '677100003', 'etudiant', 'actif', '2026-09-22 14:00:00', 'Bonamoussadi, Douala', 3, 'CYN7P4'),
(8, 'Dylan Fotso',      'dylan@example.com',  '$2y$10$BNCGG1T3E59JqEWaR17KcuaYlw28ec4ypZxkENreRdWMzYzckX3kC', '677100004', 'etudiant', 'actif', '2026-09-25 16:45:00', 'Yansoki, Douala',       0, 'DYL8M1'),
(9, 'Estelle Kamdem',   'estelle@example.com','$2y$10$BNCGG1T3E59JqEWaR17KcuaYlw28ec4ypZxkENreRdWMzYzckX3kC', '677100005', 'etudiant', 'actif', '2026-10-02 09:20:00', 'Résidence La Terrasse, chambre 5', 0, 'EST9R7');

-- ------------------------------------------------------------
-- PLAT
-- ------------------------------------------------------------
INSERT INTO plat (id_plat, nom, description, prix, categorie, image, disponible, plat_du_jour) VALUES
(1,  'Ndolé viande',      'Ndolé traditionnel avec viande de bœuf et plantain',  2500, 'Plat',    'ndole.jpg',      1, 0),
(2,  'Poulet DG',         'Poulet sauté avec plantains mûrs et légumes',         3500, 'Plat',    'poulet_dg.jpg',  1, 1),
(3,  'Poisson braisé',    'Poisson braisé accompagné de bâton de manioc',        3000, 'Plat',    'poisson.jpg',    0, 0),
(4,  'Riz sauce tomate',  'Riz blanc avec sauce tomate et poulet',               1500, 'Plat',    'riz.jpg',        1, 0),
(5,  'Brochettes de bœuf','Brochettes grillées avec piment',                     2000, 'Grillade','brochettes.jpg', 1, 0),
(6,  'Frites',            'Portion de frites de pommes de terre',                1000, 'Accompagnement', 'frites.jpg', 1, 0),
(7,  'Jus de bissap',     'Jus d''hibiscus frais',                                500, 'Boisson', 'bissap.jpg',     1, 0),
(8,  'Coca-Cola',         'Bouteille 50 cl',                                      600, 'Boisson', 'coca.jpg',       1, 0),
(9,  'Eau minérale',      'Bouteille 50 cl',                                      400, 'Boisson', 'eau.jpg',        1, 0),
(10, 'Beignets haricots', 'Beignets accompagnés de bouillie de maïs',             800, 'Petit-déjeuner', 'beignets.jpg', 1, 0);

-- ------------------------------------------------------------
-- OFFRE
-- ------------------------------------------------------------
INSERT INTO offre (id_offre, titre, description, affiche, type, date_debut, date_fin, points_a_gagner) VALUES
(1, 'Happy Hour Étudiant',        '-10% sur les boissons de 16h à 18h',               'happy_hour.png', 'promotion', '2026-10-01', '2026-10-31', 0),
(2, 'Soirée Champions League',    'Match en direct sur Canal+ à la terrasse',         'ucl.png',        'evenement', '2026-10-21', '2026-10-21', 0),
(3, 'Quiz Miam Miam',             'Réponds au quiz du jour et gagne des points',      'quiz.png',       'jeu',       '2026-10-01', '2026-10-31', 2);

-- ------------------------------------------------------------
-- PARAMETRE_APPLICATION
-- ------------------------------------------------------------
INSERT INTO parametre_application (id_parametre, cle, valeur, description) VALUES
(1, 'fcfa_par_point',        '1000', 'Montant dépensé (FCFA) pour gagner 1 point'),
(2, 'points_pour_reduction', '15',   'Nombre de points nécessaires pour une réduction'),
(3, 'valeur_reduction',      '1000', 'Réduction (FCFA) obtenue avec le seuil de points'),
(4, 'duree_validite_points', '12',   'Durée de validité des points (en mois)'),
(5, 'heure_ouverture',       '07:00','Heure d''ouverture du restaurant'),
(6, 'heure_fermeture',       '23:00','Heure de fermeture du restaurant');

-- ------------------------------------------------------------
-- COMMANDE
-- montant_total = total à payer (après réduction)
-- ------------------------------------------------------------
INSERT INTO commande (id_commande, date_commande, montant_total, reduction, points_accumules, points_utilises, statut, mode_service, heure_arrivee, adresse_livraison, id_utilisateur, id_validateur, date_validation) VALUES
(1, '2026-10-01 12:15:00', 3500, 0,    3, 0,  'livree',         'livraison', NULL,       'Résidence La Terrasse, chambre 12', 5, 3,    '2026-10-01 12:20:00'),
(2, '2026-10-02 12:40:00', 3600, 0,    3, 0,  'livree',         'sur_place', '13:00:00', NULL,                                6, 3,    '2026-10-02 12:45:00'),
(3, '2026-10-03 18:30:00', 3900, 0,    3, 0,  'validee',        'sur_place', '19:00:00', NULL,                                7, 4,    '2026-10-03 18:35:00'),
(4, '2026-10-04 13:00:00', 5000, 0,    5, 0,  'livree',         'livraison', NULL,       'Résidence La Terrasse, chambre 12', 5, 4,    '2026-10-04 13:05:00'),
(5, '2026-10-08 07:45:00', 2900, 0,    0, 0,  'en_attente',     'sur_place', '08:00:00', NULL,                                8, NULL, NULL),
(6, '2026-10-08 12:20:00', 8200, 0,    0, 0,  'en_preparation', 'livraison', NULL,       'Résidence La Terrasse, chambre 5',  9, 3,    '2026-10-08 12:25:00'),
(7, '2026-10-06 19:10:00', 3100, 1000, 3, 15, 'livree',         'sur_place', '19:30:00', NULL,                                5, 4,    '2026-10-06 19:15:00'),
(8, '2026-10-07 20:00:00', 1000, 0,    0, 0,  'annulee',        'sur_place', '20:30:00', NULL,                                8, NULL, NULL);

-- ------------------------------------------------------------
-- CONTENIR
-- ------------------------------------------------------------
INSERT INTO contenir (id_commande, id_plat, quantite, prix_unitaire) VALUES
(1, 1, 1, 2500), (1, 7, 2, 500),
(2, 4, 2, 1500), (2, 8, 1, 600),
(3, 2, 1, 3500), (3, 9, 1, 400),
(4, 5, 2, 2000), (4, 6, 1, 1000),
(5, 10, 3, 800), (5, 7, 1, 500),
(6, 2, 2, 3500), (6, 8, 2, 600),
(7, 2, 1, 3500), (7, 8, 1, 600),
(8, 6, 1, 1000);

-- ------------------------------------------------------------
-- PAIEMENT
-- ------------------------------------------------------------
INSERT INTO paiement (id_paiement, montant, mode_paiement, statut, date_paiement, reference, id_commande) VALUES
(1, 3500, 'mobile_money',  'reussi',     '2026-10-01 12:16:00', 'CP-20261001-0001', 1),
(2, 3600, 'carte_bancaire','reussi',     '2026-10-02 12:41:00', 'CP-20261002-0002', 2),
(3, 3900, 'mobile_money',  'reussi',     '2026-10-03 18:31:00', 'CP-20261003-0003', 3),
(4, 5000, 'mobile_money',  'reussi',     '2026-10-04 13:01:00', 'CP-20261004-0004', 4),
(5, 8200, 'mobile_money',  'en_attente', '2026-10-08 12:21:00', 'CP-20261008-0005', 6),
(6, 3100, 'mobile_money',  'reussi',     '2026-10-06 19:11:00', 'CP-20261006-0006', 7);

-- ------------------------------------------------------------
-- COMMENTAIRE
-- ------------------------------------------------------------
INSERT INTO commentaire (id_commentaire, contenu, note, date_commentaire, id_commande) VALUES
(1, 'Livraison rapide, le ndolé était délicieux !', 5, '2026-10-01 13:30:00', 1),
(2, 'Bon repas mais le riz était un peu froid.',    3, '2026-10-02 14:10:00', 2),
(3, 'Les brochettes sont top.',                     5, '2026-10-04 14:20:00', 4);

-- ------------------------------------------------------------
-- POINT_FIDELITE (historique)
-- Aminatou (5) : 3 + 5 + 5 + 2 = 15 points utilisés pour la commande 7,
--                reste 5 (parrainage) + 3 (commande 7) = 8 points
-- ------------------------------------------------------------
INSERT INTO point_fidelite (id_point, nombre_points, date_obtention, date_expiration, source, utilise, id_utilisateur, id_commande) VALUES
(1, 3, '2026-10-01 12:20:00', '2027-10-01', 'commande',   1, 5, 1),
(2, 5, '2026-10-04 13:05:00', '2027-10-04', 'commande',   1, 5, 4),
(3, 5, '2026-10-02 12:45:00', '2027-10-02', 'parrainage', 1, 5, 2),
(4, 2, '2026-10-05 10:00:00', '2027-10-05', 'jeu',        1, 5, NULL),
(5, 5, '2026-10-03 18:35:00', '2027-10-03', 'parrainage', 0, 5, 3),
(6, 3, '2026-10-06 19:15:00', '2027-10-06', 'commande',   0, 5, 7),
(7, 3, '2026-10-02 12:45:00', '2027-10-02', 'commande',   0, 6, 2),
(8, 3, '2026-10-03 18:35:00', '2027-10-03', 'commande',   0, 7, 3);

-- ------------------------------------------------------------
-- PARRAINER (Aminatou parraine Brice et Cynthia ; Brice parraine Dylan)
-- ------------------------------------------------------------
INSERT INTO parrainer (id_filleul, id_parrain, date_parrainage, recompense_obtenue) VALUES
(6, 5, '2026-09-20 11:30:00', 1),
(7, 5, '2026-09-22 14:00:00', 1),
(8, 6, '2026-09-25 16:45:00', 0);

-- ------------------------------------------------------------
-- PARTICIPER
-- ------------------------------------------------------------
INSERT INTO participer (id_utilisateur, id_offre, date_participation, points_gagnes) VALUES
(5, 3, '2026-10-05 10:00:00', 2),
(6, 2, '2026-10-05 15:00:00', 0),
(7, 2, '2026-10-05 15:30:00', 0);

-- ------------------------------------------------------------
-- CONSENTEMENT_COOKIE (id_utilisateur vide = visiteur non connecté)
-- ------------------------------------------------------------
INSERT INTO consentement_cookie (id_consentement, accepte, date_consentement, id_utilisateur) VALUES
(1, 1, '2026-09-10 10:00:00', 5),
(2, 0, '2026-10-01 09:00:00', NULL),
(3, 1, '2026-09-20 11:30:00', 6);

-- ------------------------------------------------------------
-- RECLAMATION
-- ------------------------------------------------------------
INSERT INTO reclamation (id_reclamation, objet, description, date_reclamation, statut, id_utilisateur, id_commande, id_employe, reponse, date_reponse, id_arbitre, decision, date_decision) VALUES
(1, 'Plat servi froid',     'Le riz de ma commande est arrivé froid.',           '2026-10-02 14:15:00', 'en_cours',   6, 2,    3,    'Nous sommes désolés, un geste commercial est proposé.', '2026-10-02 16:00:00', NULL, NULL, NULL),
(2, 'Erreur de montant',    'J''ai été facturée plus que le prix affiché.',       '2026-10-04 09:00:00', 'resolue',    7, 3,    4,    'Vérification faite, remboursement de 400 F.',            '2026-10-04 10:00:00', 2,    'Réponse validée par le gérant', '2026-10-04 11:00:00'),
(3, 'Retard de livraison',  'Ma livraison a pris plus d''une heure.',             '2026-10-08 14:00:00', 'en_attente', 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- ------------------------------------------------------------
-- MODIFIER (qui a modifié quel paramètre)
-- ------------------------------------------------------------
INSERT INTO modifier (id_utilisateur, id_parametre, date_modification) VALUES
(1, 1, '2026-09-15 10:00:00'),
(2, 4, '2026-09-16 09:30:00'),
(1, 5, '2026-09-20 08:00:00');
