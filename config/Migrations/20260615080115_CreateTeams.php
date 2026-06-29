<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateTeams extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('teams')
            ->addColumn('id', 'integer', [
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
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 250,
                'null' => true,
            ])
            ->addColumn('fanclub', 'integer', [
                'default' => '1000',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('fanhappiness', 'smallinteger', [
                'default' => '100',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('sponsor_id', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('homekit', 'char', [
                'default' => 'Shirt1-1.PNG',
                'limit' => 15,
                'null' => true,
            ])
            ->addColumn('awaykit', 'char', [
                'default' => 'Shirt1-5.PNG',
                'limit' => 15,
                'null' => true,
            ])
            ->addColumn('hasphoto', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('used_bought_trained_time', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('player_trained_time', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('team_trained_time', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('player_transfers', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('state', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('user_id')
                    ->setName('user_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('teams')->drop()->save();
    }
}
