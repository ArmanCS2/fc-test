<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateDressings extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('dressings')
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
            ->addColumn('fee_coin', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('recover_energy', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('stadium_id')
                    ->setName('FK_DRESSING_REFERENCE_STADIUMS')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('dressings')->drop()->save();
    }
}
