<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserRankings extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_rankings')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('league_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('rank', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('time', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addIndex(
                $this->index([
                        'user_id',
                        'league_id',
                    ])
                    ->setName('ux_userrankings_user_league')
                    ->setType('unique')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_rankings')->drop()->save();
    }
}
