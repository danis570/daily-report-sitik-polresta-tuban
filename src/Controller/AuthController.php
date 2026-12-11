<?php

namespace Danish\SiTikAttendanceGenerator\Controller;

class AuthController
{
    public function login(): void
    {
        if (!empty($_SESSION['admin_authenticated'])) {
            header('Location: /');
            exit;
        }

        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        require_once __DIR__ . '/../View/auth/login.php';
    }

    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $csrfToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($csrfToken) ||
            !hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)
        ) {
            http_response_code(419);
            exit('Invalid CSRF token');
        }

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $storedUsername = $_ENV['AUTH_USERNAME'] ?? '';

        $encodedHash = $_ENV['AUTH_PASSWORD_HASH_BASE64'] ?? '';

        $passwordHash = base64_decode($encodedHash, true);

        $authenticated =
            is_string($username) &&
            is_string($password) &&
            is_string($passwordHash) &&
            $storedUsername !== '' &&
            hash_equals($storedUsername, $username) &&
            password_verify($password, $passwordHash);

        if (!$authenticated) {
            $_SESSION['login_error'] = 'Username atau password salah.';

            header('Location: /login');
            exit;
        }

        session_regenerate_id(true);

        $_SESSION['admin_authenticated'] = true;

        // Token CSRF baru setelah login.
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        header('Location: /');
        exit;
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $csrfToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($csrfToken) ||
            !hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)
        ) {
            http_response_code(419);
            exit('Invalid CSRF token');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => 'Lax',
                ]
            );
        }

        session_destroy();

        header('Location: /login');
        exit;
    }
}
