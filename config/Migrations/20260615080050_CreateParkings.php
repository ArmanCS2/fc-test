<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateParkings extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('parkings')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('stadium_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('level', 'char', [
                'default' => 'A',
                'limit' => 1,
                'null' => false,
            ])
            ->addColumn('income', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('capacity', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('fee_coin', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('parkings')->drop()->save();
    }
}
