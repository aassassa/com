<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, string $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, string $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        $path = $this->normalize($path);

        // Check for exact match first
        $handler = $this->routes[$method][$path] ?? null;
        
        // If no exact match, check for dynamic routes
        if ($handler === null) {
            $handler = $this->findDynamicRoute($method, $path);
        }

        if ($handler === null) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }

        [$controllerName, $action] = explode('@', $handler);
        $controllerClass = 'App\\Controllers\\' . $controllerName;

        if (!class_exists($controllerClass)) {
            http_response_code(500);
            echo 'Controller not found';
            return;
        }

        $controller = new $controllerClass();
        if (!method_exists($controller, $action)) {
            http_response_code(500);
            echo 'Action not found';
            return;
        }

        // Extract parameters from URL and pass them to the method
        $params = $this->extractParams($path);
        if (!empty($params)) {
            $controller->$action(...$params);
        } else {
            $controller->$action();
        }
    }

    private function findDynamicRoute(string $method, string $path): ?string
    {
        foreach ($this->routes[$method] as $route => $handler) {
            if ($this->matchDynamicRoute($route, $path)) {
                return $handler;
            }
        }
        return null;
    }

    private function matchDynamicRoute(string $route, string $path): bool
    {
        // Convert route pattern to regex
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $route);
        $pattern = '#^' . $pattern . '$#';
        
        return (bool) preg_match($pattern, $path);
    }

    private function extractParams(string $path): array
    {
        $params = [];
        
        // Extract conversation ID from /whatsapp/chat/{id}
        if (preg_match('#^/whatsapp/chat/(\d+)$#', $path, $matches)) {
            $params[] = (int)$matches[1];
        }
        
        // Extract conversation ID from /admin/conversation/{id}
        if (preg_match('#^/admin/conversation/(\d+)$#', $path, $matches)) {
            $params[] = (int)$matches[1];
        }
        
        // Extract user ID from /users/edit/{id}
        if (preg_match('#^/users/edit/(\d+)$#', $path, $matches)) {
            $params[] = (int)$matches[1];
        }
        
        // Extract user ID from /admin/users/edit/{id}
        if (preg_match('#^/admin/users/edit/(\d+)$#', $path, $matches)) {
            $params[] = (int)$matches[1];
        }
        
        return $params;
    }

    private function normalize(string $path): string
    {
        if ($path === '') { return '/'; }
        if ($path[0] !== '/') { $path = '/' . $path; }
        return rtrim($path, '/') ?: '/';
    }
}


