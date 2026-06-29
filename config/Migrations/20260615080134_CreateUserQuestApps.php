<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserQuestApps extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_quest_apps')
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
            ->addColumn('quest_id', 'integer', [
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
                $this->index('user_id')
                    ->setName('user_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_quest_apps')->drop()->save();
    }
}
