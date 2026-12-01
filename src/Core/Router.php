<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, array<string, array{class-string, string}>> */
    private array $routes = [];

    /** @param array{class-string, string} $callback */
    public function get(string $path, array $callback): void
    {
        $this->routes['GET'][$path] = $callback;
    }

    /** @param array{class-string, string} $callback */
    public function post(string $path, array $callback): void
    {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $path = '/' . trim(is_string($requestPath) ? $requestPath : '', '/');

        if (isset($this->routes[$method][$path])) {
            [$controllerClass, $action] = $this->routes[$method][$path];
            $controller = new $controllerClass();
            $controller->$action();
            return;
        }

        http_response_code(404);
        echo '404 - Page non trouvée';
    }
}
