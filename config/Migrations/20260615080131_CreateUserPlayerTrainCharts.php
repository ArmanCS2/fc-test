<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserPlayerTrainCharts extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_player_train_charts')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('userplayer_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('ability', 'string', [
                'default' => null,
                'limit' => 40,
                'null' => false,
            ])
            ->addColumn('newvalue', 'float', [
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
                $this->index('userplayer_id')
                    ->setName('userplayer_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_player_train_charts')->drop()->save();
    }
}
