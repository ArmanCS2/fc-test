<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateIssueCategories extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('issue_categories')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('user_role', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('issue_categories')->drop()->save();
    }
}
