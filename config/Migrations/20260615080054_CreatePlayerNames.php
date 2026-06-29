<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreatePlayerNames extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('player_names')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('type', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 30,
                'null' => false,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('player_names')->drop()->save();
    }
}
