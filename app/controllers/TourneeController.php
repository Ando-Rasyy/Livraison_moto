<?php

namespace app\controllers;

use flight\Engine;

class TourneeController
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function createForm(): void
    {
        $this->afficherFormulaire('', '');
    }

    public function store(): void
    {
        $data = $this->app->request()->data->getData();

        $debut = $data['debut'] ?? '';
        $fin = $data['fin'] ?? '';
        $recette = $data['recette'] ?? '';
        $carburant = $data['carburant'] ?? '';

        if ($debut === '' || $fin === '' || $recette === '' || $carburant === '') {
            $this->afficherFormulaire('Veuillez remplir tous les champs.', $data);
            return;
        }

        if ($fin <= $debut) {
            $this->afficherFormulaire('La date de fin doit être après la date de début.', $data);
            return;
        }

        if (!is_numeric($recette) || !is_numeric($carburant) || $recette < 0 || $carburant < 0) {
            $this->afficherFormulaire('La recette et le carburant doivent être positifs.', $data);
            return;
        }

        $sql = 'SELECT moto_id FROM tournees
                WHERE livreur_id = ?
                AND debut < ?
                AND fin > ?
                LIMIT 1';

        $ancienneTournee = $this->app->db()->fetchRow($sql, [
            $data['livreur_id'],
            str_replace('T', ' ', $fin) . ':00',
            str_replace('T', ' ', $debut) . ':00'
        ]);

        if (!empty($ancienneTournee) && $ancienneTournee['moto_id'] != $data['moto_id']) {
            $this->afficherFormulaire('Ce livreur utilise déjà une autre moto à cette période.', $data);
            return;
        }

        $sql = 'INSERT INTO tournees
                (debut, fin, recette, carburant, moto_id, livreur_id, depot_id, zone_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)';

        $this->app->db()->runQuery($sql, [
            str_replace('T', ' ', $debut) . ':00',
            str_replace('T', ' ', $fin) . ':00',
            $recette,
            $carburant,
            $data['moto_id'],
            $data['livreur_id'],
            $data['depot_id'],
            $data['zone_id']
        ]);

        $this->afficherFormulaire('Tournée enregistrée.', '');
    }

    private function afficherFormulaire(string $message, $ancienData): void
    {
        $livreurs = $this->app->db()->fetchAll('SELECT livreur_id, prenom, nom FROM livreurs');
        $motos = $this->app->db()->fetchAll('SELECT moto_id, immatriculation FROM motos');
        $depots = $this->app->db()->fetchAll('SELECT depot_id, nom FROM depots');
        $zones = $this->app->db()->fetchAll('SELECT zone_id, nom FROM zones');

        $this->app->render('tournees/saisieTournee', [
            'livreurs' => $livreurs,
            'motos' => $motos,
            'depots' => $depots,
            'zones' => $zones,
            'message' => $message,
            'ancien' => is_array($ancienData) ? $ancienData : []
        ]);
    }
}
