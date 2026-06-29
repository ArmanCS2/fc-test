<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateAwardGifts extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('award_gifts')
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
            ->addColumn('award_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('reward', 'string', [
                'default' => null,
                'limit' => 250,
                'null' => false,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('award_gifts')->drop()->save();
    }
}
