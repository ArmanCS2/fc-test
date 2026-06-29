<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateSettings extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('settings')
            ->addColumn('id', 'smallinteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('title', 'string', [
                'default' => null,
                'limit' => 15,
                'null' => true,
            ])
            ->addColumn('value', 'string', [
                'default' => null,
                'limit' => 25,
                'null' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('settings')->drop()->save();
    }
}
