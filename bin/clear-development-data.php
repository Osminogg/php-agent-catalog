<?php

declare(strict_types=1);

use App\Core\Environment;
use App\Core\PdoConnectionFactory;
use App\Database\ContentTableCleaner;

$projectRoot = dirname(__DIR__);
require $projectRoot . '/vendor/autoload.php';

Environment::load($projectRoot);

if (Environment::getString('APP_ENV', '') !== 'development') {
    throw new \RuntimeException('The db:clear command may only run in the development environment.');
}

$connectionFactory = new PdoConnectionFactory(
    host: Environment::getString('DB_HOST', '127.0.0.1'),
    database: Environment::getString('DB_DATABASE'),
    username: Environment::getString('DB_USERNAME'),
    password: Environment::getString('DB_PASSWORD'),
    port: (int) Environment::getString('DB_CONNECTION_PORT', '3306'),
);
$connection = $connectionFactory->create();
(new ContentTableCleaner())->clear($connection);
