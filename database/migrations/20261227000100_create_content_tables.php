<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateContentTables extends AbstractMigration
{
    public function change(): void
    {
        $categories = $this->table('categories', [
            'id' => false,
            'primary_key' => ['id'],
        ]);
        $categories
            ->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false])
            ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('description', 'text', ['null' => true])
            ->addColumn('is_active', 'boolean', ['default' => true, 'null' => false])
            ->addTimestamps()
            ->create();

        $articles = $this->table('articles', [
            'id' => false,
            'primary_key' => ['id'],
        ]);
        $articles
            ->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false])
            ->addColumn('title', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('description', 'text', ['null' => true])
            ->addColumn('body', 'text', ['null' => false])
            ->addColumn('image_url', 'string', ['limit' => 2048, 'null' => true])
            ->addColumn('views', 'integer', ['signed' => false, 'default' => 0, 'null' => false])
            ->addColumn('is_active', 'boolean', ['default' => true, 'null' => false])
            ->addTimestamps()
            ->create();

        $articleCategories = $this->table('article_categories', [
            'id' => false,
            'primary_key' => ['article_id', 'category_id'],
        ]);
        $articleCategories
            ->addColumn('article_id', 'biginteger', ['signed' => false, 'null' => false])
            ->addColumn('category_id', 'biginteger', ['signed' => false, 'null' => false])
            ->addForeignKey('article_id', 'articles', 'id', [
                'delete' => 'CASCADE',
                'update' => 'CASCADE',
            ])
            ->addForeignKey('category_id', 'categories', 'id', [
                'delete' => 'CASCADE',
                'update' => 'CASCADE',
            ])
            ->addIndex(['category_id'])
            ->create();
    }
}
