<?php

declare(strict_types=1);

namespace App\Database;

use PDO;
use Throwable;

final class ContentTableCleaner
{
    public function clear(PDO $connection): void
    {
        $connection->beginTransaction();

        try {
            $connection->exec('DELETE FROM article_categories');
            $connection->exec('DELETE FROM articles');
            $connection->exec('DELETE FROM categories');
            $connection->commit();
        } catch (Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }

            throw $exception;
        }
    }
}
