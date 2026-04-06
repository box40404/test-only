<?php

namespace Core;

class Router
{
    private array $routes = [];
    private array $dependencies = [];

    public function get(string $path, array $handler): Route
    {
        $route = new Route('GET', $path, $handler);

        $this->routes[] = $route;

        return $route;
    }

    public function post(string $path, array $handler): Route
    {
        $route = new Route('POST', $path, $handler);

        $this->routes[] = $route;

        return $route;
    }

    public function resolve(string $method, string $uri)
    {
        $path = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes as $route) {
            if ($route->getMethod() == $method and $route->getPath() == $path ) {
                if ($route->isAuthRequired() and !isset($_SESSION['user_id'])) {
                    header("Location: {$route->getRedirectPath()}");
                    exit;
                }
                $handler = $route->getHandler();
                break;
            }
        }

        if (!isset($handler)) {
            http_response_code(404);
            return;
        }

        [$controllerClass, $methodName] = $handler;

        if (class_exists($controllerClass)) {
            $controller = new $controllerClass(...array_values($this->dependencies));
            if (method_exists($controller, $methodName)) {
                $reflection = new \ReflectionMethod($controller, $methodName);
                $params = $reflection->getParameters();
                if (!empty($params) and $params[0]->getName() == 'request') {
                    $requestData = ($method === 'POST') ? $_POST : $_GET;
                    return $controller->$methodName($requestData);
                }
                return $controller->$methodName();
            }
        }

        throw new \Exception("Controller {$controllerClass} or its method {$methodName} not found");
    }

    public function setDependency(string $name, $value): void
    {
        $this->dependencies[$name] = $value;
    }
}