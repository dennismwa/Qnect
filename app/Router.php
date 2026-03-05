<?php

declare(strict_types=1);

namespace App;

/**
 * Simple router: parses URL and dispatches to controller/action.
 * No .php in URLs.
 */
class Router
{
    private string $url;
    private string $method;
    private array $routes = [];

    public function __construct(string $url, string $method = 'GET')
    {
        $this->url = '/' . trim(parse_url($url, PHP_URL_PATH) ?: '', '/');
        $this->method = strtoupper($method);
    }

    public function get(string $path, string $handler): self
    {
        $this->routes[] = ['GET', $path, $handler];
        return $this;
    }

    public function post(string $path, string $handler): self
    {
        $this->routes[] = ['POST', $path, $handler];
        return $this;
    }

    public function dispatch(): void
    {
        foreach ($this->routes as $route) {
            [$routeMethod, $pattern, $handler] = $route;
            if ($this->method !== $routeMethod) {
                continue;
            }
            $params = $this->match($pattern);
            if ($params !== null) {
                $this->run($handler, $params);
                return;
            }
        }
        $this->notFound();
    }

    private function match(string $pattern): ?array
    {
        $pattern = '#^' . preg_replace('#\{([a-zA-Z_]+)\}#', '([^/]+)', $pattern) . '$#';
        if (preg_match($pattern, $this->url, $m)) {
            array_shift($m);
            return $m;
        }
        return null;
    }

    private function run(string $handler, array $params): void
    {
        if (str_contains($handler, '@')) {
            [$class, $method] = explode('@', $handler, 2);
            // Support Admin\DashboardController style
            if (str_starts_with($class, 'Admin\\')) {
                $class = "App\\Controllers\\" . $class;
            } else {
                $class = "App\\Controllers\\{$class}";
            }
            if (!class_exists($class)) {
                $this->notFound();
                return;
            }
            $controller = new $class();
            if (!method_exists($controller, $method)) {
                $this->notFound();
                return;
            }
            call_user_func_array([$controller, $method], $params);
            return;
        }
        call_user_func_array($handler, $params);
    }

    private function notFound(): void
    {
        http_response_code(404);
        (new Controllers\ErrorController())->notFound();
    }
}
