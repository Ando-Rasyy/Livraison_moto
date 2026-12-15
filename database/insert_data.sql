-- Jeu de test pour database/create_tables.sql.
-- A executer une seule fois apres create_tables.sql, sur une base vide.

INSERT INTO livreurs (livreur_id, nom, prenom) VALUES
    (1, 'Rakoto', 'Ando'),
    (2, 'Rabe', 'Sitraka'),
    (3, 'Rasoa', 'Mialy'),
    (4, 'Randria', 'Hery');

INSERT INTO motos (moto_id, immatriculation, modele) VALUES
    (1, '1010 TAA', 'Honda'),
    (2, '2020 TAB', 'Yamaha'),
    (3, '3030 TAC', 'Suzuki'),
    (4, '4040 TAD', 'TVS');

INSERT INTO depots (depot_id, nom, adresse) VALUES
    (1, 'Depot Analakely', 'Analakely, Antananarivo'),
    (2, 'Depot Ivato', 'Ivato, Antananarivo');

INSERT INTO zones (zone_id, nom) VALUES
    (1, 'Analakely'),
    (2, 'Ivandry'),
    (3, 'Ankorondrano'),
    (4, 'Ambohijatovo');

-- Distances totales des tournees aller-retour, en kilometres.
INSERT INTO distances_depot_zone (depot_id, zone_id, distance_km) VALUES
    (1, 1, 3.20),
    (1, 2, 8.50),
    (1, 3, 6.20),
    (1, 4, 4.10),
    (2, 1, 13.00),
    (2, 2, 9.50),
    (2, 3, 8.00),
    (2, 4, 14.20);

-- Plusieurs tournees sont prevues sur chaque journee.
-- Le livreur 1 utilise la moto 1 le 3 novembre, puis la moto 2 le 4 novembre.
INSERT INTO tournees
    (tournee_id, debut, fin, recette, carburant, moto_id, livreur_id, depot_id, zone_id)
VALUES
    (1, '2026-11-03 08:00:00', '2026-11-03 09:00:00', 30000.00, 5000.00, 1, 1, 1, 1),
    (2, '2026-11-03 10:00:00', '2026-11-03 11:15:00', 45000.00, 7000.00, 1, 1, 1, 2),
    (3, '2026-11-03 08:30:00', '2026-11-03 09:30:00', 38000.00, 6000.00, 3, 2, 2, 3),
    (4, '2026-11-04 08:00:00', '2026-11-04 09:00:00', 42000.00, 8000.00, 2, 1, 1, 3),
    (5, '2026-11-04 09:00:00', '2026-11-04 10:30:00', 50000.00, 10000.00, 4, 3, 2, 2),
    (6, '2026-11-15 08:00:00', '2026-11-15 09:15:00', 36000.00, 6000.00, 3, 2, 1, 4),
    (7, '2026-11-15 10:00:00', '2026-11-15 11:00:00', 55000.00, 9000.00, 4, 4, 2, 1),
    (8, '2026-12-02 08:00:00', '2026-12-02 09:00:00', 33000.00, 5000.00, 2, 1, 1, 1),
    (9, '2026-12-02 10:00:00', '2026-12-02 11:15:00', 44000.00, 8000.00, 3, 3, 2, 4),
    (10, '2026-12-05 08:00:00', '2026-12-05 09:00:00', 48000.00, 7000.00, 1, 2, 1, 2),
    (11, '2026-12-05 09:00:00', '2026-12-05 10:00:00', 49000.00, 8000.00, 4, 4, 2, 3),
    (12, '2026-12-10 08:00:00', '2026-12-10 09:30:00', 53000.00, 8000.00, 2, 1, 1, 3),
    (13, '2026-12-10 10:00:00', '2026-12-10 11:00:00', 40000.00, 6000.00, 3, 3, 2, 2);

-- Cette panne traverse novembre et decembre.
INSERT INTO pannes (panne_id, moto_id, date_debut, date_fin) VALUES
    (1, 4, '2026-11-28', '2026-12-03'),
    (2, 2, '2026-11-10', '2026-11-11');
