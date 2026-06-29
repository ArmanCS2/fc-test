<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateSponsors extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('sponsors')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('sign_contract', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('every_day', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('three_sequence_day', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('win_match_league', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('win_match_knockout', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('win_league', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('win_knockout', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('contract_period_day', 'tinyinteger', [
                'default' => '7',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('minscore', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('sponsors')->drop()->save();
    }
}
