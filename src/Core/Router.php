<?php
declare(strict_types=1);

namespace App\Core;
final class Router
{
    private array $routes = [];
    public function get(string $pattern, callable $handler): void { $this->routes[] = ['GET', $pattern, $handler]; }
    public function dispatch(string $method, string $path): void
    {
        foreach ($this->routes as [$verb, $pattern, $handler]) {
            if ($verb === $method && preg_match($pattern, $path, $matches)) { array_shift($matches); $handler(...$matches); return; }
        }
        http_response_code(404); render('404', ['path' => $path]);
    }
}
