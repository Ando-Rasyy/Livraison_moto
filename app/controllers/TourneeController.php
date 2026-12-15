<?php

namespace app\controllers;

use app\models\TourneeModel;
use flight\Engine;

class TourneeController
{
    protected Engine $app;
    protected TourneeModel $model;

    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->model = new TourneeModel($app->db());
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

        $debutMysql = str_replace('T', ' ', $debut) . ':00';
        $finMysql = str_replace('T', ' ', $fin) . ':00';

        $ancienneTournee = $this->model->getTourneeEnChevauchement(
            (int) $data['livreur_id'],
            $debutMysql,
            $finMysql
        );

        if ($ancienneTournee !== null && $ancienneTournee['moto_id'] != $data['moto_id']) {
            $this->afficherFormulaire('Ce livreur utilise déjà une autre moto à cette période.', $data);
            return;
        }

        $enregistre = $this->model->setTournee([
            'debut' => $debutMysql,
            'fin' => $finMysql,
            'recette' => $recette,
            'carburant' => $carburant,
            'moto_id' => $data['moto_id'],
            'livreur_id' => $data['livreur_id'],
            'depot_id' => $data['depot_id'],
            'zone_id' => $data['zone_id']
        ]);

        if (!$enregistre) {
            $this->afficherFormulaire('Impossible d’enregistrer la tournée.', $data);
            return;
        }

        $this->afficherFormulaire('Tournée enregistrée.', '');
    }

    private function afficherFormulaire(string $message, $ancienData): void
    {
        $livreurs = $this->model->getLivreurs();
        $motos = $this->model->getMotos();
        $depots = $this->model->getDepots();
        $zones = $this->model->getZones();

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
