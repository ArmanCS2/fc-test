<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateNews extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('news')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('storename', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('version', 'string', [
                'default' => null,
                'limit' => 25,
                'null' => false,
            ])
            ->addColumn('title', 'string', [
                'collation' => 'utf8_unicode_ci',
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('content', 'text', [
                'collation' => 'utf8_general_ci',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('image_url', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('intent', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('extra', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('intentaction', 'string', [
                'default' => 'android.intent.action.VIEW',
                'limit' => 100,
                'null' => false,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('news')->drop()->save();
    }
}
