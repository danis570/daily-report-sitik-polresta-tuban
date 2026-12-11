<?php

namespace Danish\SiTikAttendanceGenerator\Middleware;

class AuthMiddleware
{
    public static function handle(): void
    {
        $path = parse_url(
            $_SERVER['REQUEST_URI'],
            PHP_URL_PATH
        );

        $publicRoutes = [
            '/login',
            '/logout',
        ];

        if (in_array($path, $publicRoutes, true)) {
            return;
        }

        if (empty($_SESSION['admin_authenticated'])) {
            header('Location: /login');
            exit;
        }
    }
}