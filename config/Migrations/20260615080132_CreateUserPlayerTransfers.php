<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserPlayerTransfers extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_player_transfers')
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
            ->addColumn('buyer_team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('seller_team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('age', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('overall_power', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('fee_coin', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('fee_diamond', 'smallinteger', [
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
                        'buyer_team_id',
                        'time',
                    ])
                    ->setName('idx_buyer_team_time')
            )
            ->addIndex(
                $this->index([
                        'seller_team_id',
                        'time',
                    ])
                    ->setName('idx_seller_team_time')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_player_transfers')->drop()->save();
    }
}
