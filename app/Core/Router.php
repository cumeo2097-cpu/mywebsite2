<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = ['GET' => [], 'POST' => []];

    private const ALIASES = [
        '/signin' => '/login',
        '/login.php' => '/login',
        '/signup' => '/register',
        '/dashboard' => '/portal',
    ];

    public function get(string $pattern, array|callable $handler): void
    {
        $this->routes['GET'][] = [$pattern, $handler];
    }

    public function post(string $pattern, array|callable $handler): void
    {
        $this->routes['POST'][] = [$pattern, $handler];
    }

    public function dispatch(string $method, string $rawPath): void
    {
        $method = strtoupper($method);
        $path = '/' . trim($rawPath, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }
        if (isset(self::ALIASES[$path])) {
            $path = self::ALIASES[$path];
        }

        foreach ($this->routes[$method] ?? [] as [$pattern, $handler]) {
            $regex = preg_replace('#\{([a-zA-Z0-9_]+)\}#', '(?P<$1>[^/]+)', $pattern);
            $regex = '#^' . $regex . '$#';
            if (preg_match($regex, $path, $matches)) {
                $params = [];
                foreach ($matches as $k => $v) {
                    if (is_string($k)) {
                        $params[$k] = urldecode((string)$v);
                    }
                }
                if (is_array($handler)) {
                    [$cls, $fn] = $handler;
                    $inst = new $cls();
                    $inst->$fn($params);
                    return;
                }
                $handler($params);
                return;
            }
        }

        http_response_code(404);
        $title = '404 — Page Not Found | HOMEPRO®';
        $pageView = dirname(__DIR__) . '/Views/errors/404.php';
        require dirname(__DIR__) . '/Views/layouts/header.php';
        require $pageView;
        require dirname(__DIR__) . '/Views/layouts/footer.php';
    }
}
