<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateTrainers extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('trainers')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('level', 'char', [
                'default' => null,
                'limit' => 1,
                'null' => false,
            ])
            ->addColumn('train_time', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('time_per_person', 'string', [
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('time_team', 'string', [
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('fee_coin', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('fee_diamond', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('trainers')->drop()->save();
    }
}
