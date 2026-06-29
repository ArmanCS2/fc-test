<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreatePitchGrasses extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('pitch_grasses')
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
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('reduce_injury', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('pitch_grasses')->drop()->save();
    }
}
