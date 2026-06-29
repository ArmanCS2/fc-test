<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateMatchStops extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('match_stops')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('match_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('time', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('type', 'string', [
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('gamedata', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('matchdata', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('match_id')
                    ->setName('match_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('match_stops')->drop()->save();
    }
}
