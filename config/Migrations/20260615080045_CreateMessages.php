<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateMessages extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('messages')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('sender_user_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('receiver_user_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('subject', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('senddate', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('readdate', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('senderstate', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('receiverstate', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('type', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('sender_user_id')
                    ->setName('sender_user_id')
            )
            ->addIndex(
                $this->index('receiver_user_id')
                    ->setName('receiver_user_id')
            )
            ->addIndex(
                $this->index([
                        'receiver_user_id',
                        'receiverstate',
                        'type',
                    ])
                    ->setName('idx_receiver_state_type_id')
            )
            ->addIndex(
                $this->index([
                        'sender_user_id',
                        'senderstate',
                    ])
                    ->setName('idx_sender_state_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('messages')->drop()->save();
    }
}
