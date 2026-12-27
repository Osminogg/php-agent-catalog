<?php

declare(strict_types=1);

namespace App\Core;

use FastRoute\Dispatcher;
use LogicException;

final readonly class Router
{
    public function __construct(
        private Dispatcher $dispatcher,
        private ErrorHandler $errorHandler,
    ) {
    }

    public function dispatch(Request $request): Response
    {
        $uriPath = parse_url($request->uri, PHP_URL_PATH);

        if (!is_string($uriPath) || $uriPath === '') {
            return $this->errorHandler->badRequest();
        }

        $routeInfo = $this->dispatcher->dispatch($request->method, rawurldecode($uriPath));

        return match ($routeInfo[0]) {
            Dispatcher::FOUND => $this->invokeHandler($routeInfo[1], $request->withRouteParams($routeInfo[2])),
            Dispatcher::METHOD_NOT_ALLOWED => $this->errorHandler->methodNotAllowed($routeInfo[1]),
            default => $this->errorHandler->notFound(),
        };
    }

    /**
     * @param callable(Request): mixed $handler
     */
    private function invokeHandler(callable $handler, Request $request): Response
    {
        $response = $handler($request);

        if (!$response instanceof Response) {
            throw new LogicException('Route handlers must return a Response instance.');
        }

        return $response;
    }

}
