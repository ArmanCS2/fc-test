<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateFriends extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('friends')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('requester_user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('second_user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('date', 'integer', [
                'default' => null,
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
                $this->index('requester_user_id')
                    ->setName('requester_user_id')
            )
            ->addIndex(
                $this->index('second_user_id')
                    ->setName('second_user_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('friends')->drop()->save();
    }
}
