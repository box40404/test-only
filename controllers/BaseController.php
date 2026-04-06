<?php

namespace App\Controllers;

use PDO;

abstract class BaseController
{
    public function __construct(
        protected PDO $db
    ){}

    protected function render(string $view, array $data = [])
    {
        $flashData = $_SESSION['flash_data'] ?? [];
        unset($_SESSION['flash_data']);

        $extractData = array_merge($flashData, $data);

        extract($extractData);

        $viewPath = __DIR__ . "/../views/$view.php";

        if (!file_exists($viewPath)) {
            throw new \Exception("View $view not found on path $viewPath");
        }

        require $viewPath;
    }

    protected function redirect(string $path)
    {
        header("Location: $path");
    }

    protected function flash(array $data)
    {
        $_SESSION['flash_data'] = $data;
    }
}