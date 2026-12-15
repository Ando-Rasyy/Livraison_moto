<?php

namespace app\models;

use PDO;

class Database extends PDO
{
    public function __construct(array $config)
    {
        $dsn = 'mysql:host=' . $config['host']
            . ';dbname=' . $config['dbname']
            . ';charset=utf8mb4';

        parent::__construct(
            $dsn,
            $config['user'],
            $config['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }
}
