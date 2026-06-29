<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateFinances extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('finances')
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
            ->addColumn('amount', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('newamount', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('currency', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('description', 'string', [
                'default' => null,
                'limit' => 250,
                'null' => true,
            ])
            ->addColumn('type', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('service', 'string', [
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
            ->addIndex(
                $this->index('user_id')
                    ->setName('FK_FINANCES_REFERENCE_USERS')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('finances')->drop()->save();
    }
}
