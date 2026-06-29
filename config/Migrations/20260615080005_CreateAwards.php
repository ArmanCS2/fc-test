<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateAwards extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('awards')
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
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('howtowin', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('banner', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('starttime', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('endtime', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('awards')->drop()->save();
    }
}
