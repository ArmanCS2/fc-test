<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateQuestGivers extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('quest_givers')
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
                'limit' => 30,
                'null' => false,
            ])
            ->addColumn('description', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('photo', 'string', [
                'default' => null,
                'limit' => 127,
                'null' => false,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('quest_givers')->drop()->save();
    }
}
