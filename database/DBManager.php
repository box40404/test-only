<?php

namespace App\Database;

class DBManager
{
    private array $connections = [];

    public function __construct(
        private array $config
    ){}

    public function connect(?string $name = null) {
        $name = $name ?? $this->config['default'];
        if (isset($this->connections[$name])) {
            return $this->connections[$name];
        }

        if (!isset($this->config['connections'][$name])) {
            throw new \Exception("Config for connection $name not found");
        }

        $connectionConfig = $this->config['connections'][$name];
        $driver = $connectionConfig['driver'];

        $connector = new $driver();
        $connection = $connector->connect($connectionConfig);

        $this->connections[$name] = $connection;

        return $connection;
    }
}