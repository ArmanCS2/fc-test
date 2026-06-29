<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateTransferBuildings extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('transfer_buildings')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('transfer_tax', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('level', 'char', [
                'default' => null,
                'limit' => 1,
                'null' => false,
            ])
            ->addColumn('maintenance_coin', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('maintenance_diamond', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('fee_coin', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('fee_diamond', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('rnd', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('transfer_buildings')->drop()->save();
    }
}
