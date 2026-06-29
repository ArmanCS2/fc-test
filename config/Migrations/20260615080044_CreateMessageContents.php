<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateMessageContents extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('message_contents')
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
            ->addColumn('message_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('content', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('date', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('message_id')
                    ->setName('message_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('message_contents')->drop()->save();
    }
}
