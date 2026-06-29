<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateAcos extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('acos')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('parent_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('model', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('foreign_key', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('alias', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('lft', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('rght', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addIndex(
                $this->index([
                        'lft',
                        'rght',
                    ])
                    ->setName('idx_acos_lft_rght')
            )
            ->addIndex(
                $this->index('alias')
                    ->setName('idx_acos_alias')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('acos')->drop()->save();
    }
}
