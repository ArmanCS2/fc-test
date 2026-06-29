<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateCoachAcademies extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('coach_academies')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('level', 'char', [
                'default' => 'A',
                'limit' => 1,
                'null' => false,
            ])
            ->addColumn('train_person', 'integer', [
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
            ->addColumn('fee_diamond', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('coach_academies')->drop()->save();
    }
}
