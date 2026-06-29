<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserTaskItems extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_task_items')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('usertask_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('task_unique', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addIndex(
                $this->index([
                        'usertask_id',
                        'task_unique',
                    ])
                    ->setName('ux_usertask_taskunique')
                    ->setType('unique')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_task_items')->drop()->save();
    }
}
