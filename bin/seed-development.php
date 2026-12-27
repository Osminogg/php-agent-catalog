<?php

declare(strict_types=1);

use App\Core\Environment;

$projectRoot = dirname(__DIR__);
require $projectRoot . '/vendor/autoload.php';

Environment::load($projectRoot);

if (Environment::getString('APP_ENV', '') !== 'development') {
    throw new \RuntimeException('The db:seed command may only run in the development environment.');
}

$command = sprintf(
    '%s %s seed:run -e development',
    escapeshellarg(PHP_BINARY),
    escapeshellarg($projectRoot . '/vendor/bin/phinx'),
);

passthru($command, $exitCode);
exit($exitCode);
