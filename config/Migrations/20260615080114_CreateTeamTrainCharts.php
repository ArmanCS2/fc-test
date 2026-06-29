<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateTeamTrainCharts extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('team_train_charts')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('ability', 'string', [
                'default' => null,
                'limit' => 20,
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
                $this->index('team_id')
                    ->setName('team_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('team_train_charts')->drop()->save();
    }
}
