<?php

declare(strict_types=1);

$environmentValue = static function (string $name, string $default): string {
    if (isset($_ENV[$name])) {
        return (string) $_ENV[$name];
    }

    $value = getenv($name);

    return $value === false ? $default : $value;
};

return [
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/database/migrations',
        'seeds' => '%%PHINX_CONFIG_DIR%%/database/seeds',
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => 'development',
        'development' => [
            'adapter' => 'mysql',
            'host' => $environmentValue('DB_HOST', '127.0.0.1'),
            'name' => $environmentValue('DB_DATABASE', 'app'),
            'user' => $environmentValue('DB_USERNAME', 'app'),
            'pass' => $environmentValue('DB_PASSWORD', 'app'),
            'port' => (int) $environmentValue('DB_CONNECTION_PORT', '3306'),
            'charset' => 'utf8mb4',
        ],
        'testing' => [
            'adapter' => 'mysql',
            'host' => $environmentValue('DB_HOST', '127.0.0.1'),
            'name' => $environmentValue('DB_TEST_DATABASE', 'app_test'),
            'user' => $environmentValue('DB_TEST_USERNAME', 'app_test'),
            'pass' => $environmentValue('DB_TEST_PASSWORD', 'app_test'),
            'port' => (int) $environmentValue('DB_CONNECTION_PORT', '3306'),
            'charset' => 'utf8mb4',
        ],
    ],
];
