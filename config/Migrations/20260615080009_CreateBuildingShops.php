<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateBuildingShops extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('building_shops')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('coin', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('sales', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('fee', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('building_shops')->drop()->save();
    }
}
