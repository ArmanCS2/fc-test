<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreatePlayerLogoDbs extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('player_logo_dbs')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('data', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('layout_data', 'text', [
                'default' => null,
                'limit' => 16777215,
                'null' => true,
            ])
            ->addColumn('layout_version', 'smallinteger', [
                'default' => '1',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('updated_at', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('player_logo_dbs')->drop()->save();
    }
}
