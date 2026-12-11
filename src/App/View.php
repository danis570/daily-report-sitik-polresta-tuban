<?php

namespace Danish\SiTikAttendanceGenerator\App;

class View
{
    public static function render(string $path, array $data)
    {
        extract($data);

        require __DIR__ . '/../View/Layout/header.php';
        require __DIR__ . '/../View/' . $path . '.php';
        require __DIR__ . '/../View/Layout/footer.php';
    }

    public static function redirect(string $path)
    {
        header("Location: $path");
        exit();
    }

    public static function flashMessage(string $message, string $type = 'success'): void
    {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type
        ];
    }
}
