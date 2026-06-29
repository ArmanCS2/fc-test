<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateI18n extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('i18n')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('locale', 'string', [
                'default' => null,
                'limit' => 6,
                'null' => false,
            ])
            ->addColumn('model', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('foreign_key', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('field', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('content', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('locale')
                    ->setName('locale')
            )
            ->addIndex(
                $this->index('model')
                    ->setName('model')
            )
            ->addIndex(
                $this->index('foreign_key')
                    ->setName('row_id')
            )
            ->addIndex(
                $this->index('field')
                    ->setName('field')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('i18n')->drop()->save();
    }
}
