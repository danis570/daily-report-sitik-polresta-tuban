<?php

namespace Danish\SiTikAttendanceGenerator\App;

class Router
{
    public static array $routes = [];

    private static array $middlewares = [];

    public static function before(array $middleware): void
    {
        self::$middlewares[] = $middleware;
    }

    public static function get(string $path, array $controller): void
    {
        self::addRoute('GET', $path, $controller);
    }

    public static function post(string $path, array $controller): void
    {
        self::addRoute('POST', $path, $controller);
    }

    private static function addRoute(
        string $method,
        string $path,
        array $controller
    ): void {
        self::$routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
        ];
    }

    public static function run(): void
    {
        // Menjalankan middleware sebelum routing.
        foreach (self::$middlewares as $middleware) {
            [$class, $method] = $middleware;

            $instance = new $class();
            $instance->$method();
        }

        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        foreach (self::$routes as $route) {

            if ($method !== $route['method']) {
                continue;
            }

            // Mengubah parameter {day} menjadi regex.
            $pattern = preg_replace_callback(
                '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
                fn($matches) => '(?P<' . $matches[1] . '>[^/]+)',
                $route['path']
            );

            $pattern = '#^' . $pattern . '$#';

            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }

            $params = array_filter(
                $matches,
                fn($key) => is_string($key),
                ARRAY_FILTER_USE_KEY
            );

            [$controller, $func] = $route['controller'];

            $instance = new $controller();

            $instance->$func(...array_values($params));

            return;
        }

        http_response_code(404);
        echo 'Controller Not Found';
    }
}
