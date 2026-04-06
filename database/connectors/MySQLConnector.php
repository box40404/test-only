<?php

namespace App\Database\Connectors;

use PDO;

interface PDOconnector
{
    public function connect(array $config): PDO;
}

class MySQLConnector implements PDOconnector
{
    public function connect(array $config): PDO {
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};port={$config['port']}";

        $pdo = new PDO($dsn, $config['user'], $config['password'], $config['options']);

        return $pdo;
    }
}