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

    /** @param array{class-string, string} $callback */
    public function put(string $path, array $callback): void
    {
        $this->routes['PUT'][$path] = $callback;
    }

    /** @param array{class-string, string} $callback */
    public function patch(string $path, array $callback): void
    {
        $this->routes['PATCH'][$path] = $callback;
    }

    /** @param array{class-string, string} $callback */
    public function delete(string $path, array $callback): void
    {
        $this->routes['DELETE'][$path] = $callback;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $path = '/' . trim(is_string($requestPath) ? $requestPath : '', '/');

        foreach ($this->routes[$method] ?? [] as $route => [$controllerClass, $action]) {
            $pattern = '#^' . preg_replace('#\{\w+\}#', '([^/]+)', $route) . '$#';

            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                $controller = new $controllerClass();
                $controller->$action(...$matches);
                return;
            }
        }

        http_response_code(404);
        echo '404 - Page non trouvée';
    }
}
