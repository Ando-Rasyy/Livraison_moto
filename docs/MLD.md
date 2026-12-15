# Modèle logique de données

Le MCD est dans [MCD.pdf](MCD.pdf). Le script des tables est dans [`database/create_tables.sql`](../database/create_tables.sql). Le PDF du sujet parle de SQLite, mais le TODO indique que le groupe a choisi MySQL. Le script actuel est en MySQL.

`PK` = clé primaire, `FK` = clé étrangère.

```text
LIVREURS(livreur_id PK, nom, prenom)
MOTOS(moto_id PK, immatriculation, modele)
DEPOTS(depot_id PK, nom, adresse)
ZONES(zone_id PK, nom)

DISTANCES_DEPOT_ZONE(
    depot_id PK/FK, zone_id PK/FK, distance_km
)

TOURNEES(
    tournee_id PK, debut, fin, recette, carburant,
    moto_id FK, livreur_id FK, depot_id FK, zone_id FK
)

PANNES(panne_id PK, moto_id FK, date_debut, date_fin)

PARAMETRES_SALAIRE(
    moto_id PK/FK, date_application PK,
    versement_minimum, taux_si_minimum_atteint,
    taux_si_minimum_non_atteint
)
```

Dans `TOURNEES`, `depot_id` et `zone_id` pointent ensemble vers `DISTANCES_DEPOT_ZONE`. La distance correspond à l'aller-retour. Chaque tournée a un seul livreur et une seule moto. Les paramètres de salaire gardent leur date pour conserver l'historique.
