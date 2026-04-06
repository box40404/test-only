<?php

namespace App\Models;

use PDOException;

abstract class BaseModel
{
    protected PDOException $exception;
    protected int $lastInstertedId;

    public function __construct(
        protected \PDO $db
    ){}
}