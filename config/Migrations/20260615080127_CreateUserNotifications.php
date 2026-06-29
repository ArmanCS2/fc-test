<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserNotifications extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_notifications')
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
            ->addColumn('userplayer_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('playername', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('teamname', 'string', [
                'default' => null,
                'limit' => 30,
                'null' => true,
            ])
            ->addColumn('event', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('time', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('push', 'tinyinteger', [
                'default' => '1',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('state', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addIndex(
                $this->index([
                        'userplayer_id',
                        'event',
                    ])
                    ->setName('idx_userplayer_event')
            )
            ->addIndex(
                $this->index([
                        'push',
                        'event',
                    ])
                    ->setName('idx_push_event_id')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('user_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_notifications')->drop()->save();
    }
}
