<?php

declare(strict_types=1);

use App\Core\CompositionRoot;
use App\Core\Environment;
use App\Core\ErrorHandler;
use App\Core\Request;

require dirname(__DIR__) . '/vendor/autoload.php';

$projectRoot = dirname(__DIR__);
$compositionRoot = new CompositionRoot($projectRoot);
$logger = $compositionRoot->createLogger();
$errorHandler = new ErrorHandler($logger, false);

try {
    Environment::load($projectRoot);
    $errorHandler = new ErrorHandler(
        $logger,
        Environment::getString('APP_ENV', 'production') !== 'production',
    );

    $compositionRoot->createDatabaseConnection();
    $request = Request::fromGlobals();
    $router = $compositionRoot->createRouter($errorHandler);
    $response = $router->dispatch($request);
} catch (Throwable $exception) {
    $response = $errorHandler->internalServerError($exception);
}

$response->send();
