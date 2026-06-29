<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateLeagueTables extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('league_tables')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('league_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('play', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('win', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('draw', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('loss', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('goalsfor', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('goalsagainst', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('points', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('revenue', 'char', [
                'default' => '',
                'limit' => 30,
                'null' => false,
            ])
            ->addIndex(
                $this->index([
                        'league_id',
                        'team_id',
                    ])
                    ->setName('ux_league_team')
                    ->setType('unique')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('league_tables')->drop()->save();
    }
}
