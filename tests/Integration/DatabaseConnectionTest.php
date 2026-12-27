<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Core\CompositionRoot;
use App\Core\Environment;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class DatabaseConnectionTest extends TestCase
{
    public function testPdoCanConnectToTheDedicatedTestDatabase(): void
    {
        if (Environment::getString('APP_ENV', 'development') !== 'testing') {
            throw new RuntimeException('Database integration tests require APP_ENV=testing.');
        }

        $connection = (new CompositionRoot(dirname(__DIR__, 2)))->createDatabaseConnection();
        $result = $connection->query('SELECT 1')->fetchColumn();

        self::assertSame(1, (int) $result);
    }
}
