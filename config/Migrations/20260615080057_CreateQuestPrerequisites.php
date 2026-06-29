<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateQuestPrerequisites extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('quest_prerequisites')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('quest_id', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('quest_id_prerequisite', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('level', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('quest_id')
                    ->setName('quest_id_UNIQUE')
                    ->setType('unique')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('quest_prerequisites')->drop()->save();
    }
}
