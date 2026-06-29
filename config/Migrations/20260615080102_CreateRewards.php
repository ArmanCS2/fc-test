<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateRewards extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('rewards')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('player_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('description', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('resourcetype', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('rewards')->drop()->save();
    }
}
