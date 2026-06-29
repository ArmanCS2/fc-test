<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateNotificationTasks extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('notification_tasks')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('job_id', 'string', [
                'default' => null,
                'limit' => 5,
                'null' => true,
            ])
            ->addColumn('user_ids', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('time', 'string', [
                'default' => 'now',
                'limit' => 128,
                'null' => false,
            ])
            ->addColumn('is_done', 'boolean', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('type', 'string', [
                'default' => null,
                'limit' => 127,
                'null' => false,
            ])
            ->addColumn('extra', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('title', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('content', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('sent_num', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('error', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('ok', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('notification_tasks')->drop()->save();
    }
}
