<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserPlayerCards extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_player_cards')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('userplayer_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('match_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('matchtype', 'string', [
                'default' => 'league',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('card', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('bothcard', 'tinyinteger', [
                'default' => '0',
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
                $this->index('userplayer_id')
                    ->setName('userplayer_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_player_cards')->drop()->save();
    }
}
