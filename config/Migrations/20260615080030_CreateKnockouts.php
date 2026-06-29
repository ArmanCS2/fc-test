<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateKnockouts extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('knockouts')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('knockout_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('league_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('home_match_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('away_match_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('home_team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('away_team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('level', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('grp', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('side', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('away_match_id')
                    ->setName('away_match_id')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('home_match_id')
                    ->setName('home_match_id')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('league_id')
                    ->setName('league_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('knockouts')->drop()->save();
    }
}
