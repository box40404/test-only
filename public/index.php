<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\DBManager;
use Core\Router;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$config = require __DIR__ . '/../config/database.php';

$dbManager = new DBManager($config);
$db = $dbManager->connect();

$router = new Router();
$router->setDependency('db', $db);

require_once __DIR__ . '/../routes/web.php';

$router->resolve($_SERVER["REQUEST_METHOD"], $_SERVER['REQUEST_URI']);