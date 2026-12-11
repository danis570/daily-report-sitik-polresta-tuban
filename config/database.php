<?php

function getDatabaseConfig(): array
{
    return [
        'database' => [
            'prod' => [
                'dsn' => 'mysql:host=' . ($_ENV['DB_HOST'] ?? '') . ';port=' . ($_ENV['DB_PORT'] ?? '') . ';dbname=' . ($_ENV['DB_NAME'] ?? ''),
                'username' => $_ENV['DB_USER'] ?? '',
                'password' => $_ENV['DB_PASS'] ?? '',
            ],
            'dev' => [
                'dsn' => 'mysql:host=' . ($_ENV['DB_HOST_DEV'] ?? '') . ';port=' . ($_ENV['DB_PORT_DEV'] ?? '') . ';dbname=' . ($_ENV['DB_NAME_DEV'] ?? ''),
                'username' => $_ENV['DB_USER_DEV'] ?? '',
                'password' => $_ENV['DB_PASS_DEV'] ?? '',
            ]
        ]
    ];
}