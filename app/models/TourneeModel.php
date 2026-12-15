<?php

namespace app\models;

use PDO;

class TourneeModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getLivreurs(): array
    {
        $requete = $this->pdo->query('SELECT livreur_id, prenom, nom FROM livreurs');
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMotos(): array
    {
        $requete = $this->pdo->query('SELECT moto_id, immatriculation FROM motos');
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDepots(): array
    {
        $requete = $this->pdo->query('SELECT depot_id, nom FROM depots');
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getZones(): array
    {
        $requete = $this->pdo->query('SELECT zone_id, nom FROM zones');
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTourneeEnChevauchement(int $livreurId, string $debut, string $fin): ?array
    {
        $sql = 'SELECT moto_id FROM tournees
                WHERE livreur_id = ?
                AND debut < ?
                AND fin > ?
                LIMIT 1';

        $requete = $this->pdo->prepare($sql);
        $requete->execute([$livreurId, $fin, $debut]);

        $resultat = $requete->fetch(PDO::FETCH_ASSOC);
        return $resultat === false ? null : $resultat;
    }

    public function setTournee(array $donnees): bool
    {
        $sql = 'INSERT INTO tournees
                (debut, fin, recette, carburant, moto_id, livreur_id, depot_id, zone_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)';

        $requete = $this->pdo->prepare($sql);

        return $requete->execute([
            $donnees['debut'],
            $donnees['fin'],
            $donnees['recette'],
            $donnees['carburant'],
            $donnees['moto_id'],
            $donnees['livreur_id'],
            $donnees['depot_id'],
            $donnees['zone_id']
        ]);
    }
}
