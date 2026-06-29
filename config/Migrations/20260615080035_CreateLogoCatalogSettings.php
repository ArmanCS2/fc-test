<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateLogoCatalogSettings extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('logo_catalog_settings')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('value_json', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('updated_at', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addIndex(
                $this->index('name')
                    ->setName('ux_name')
                    ->setType('unique')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('logo_catalog_settings')->drop()->save();
    }
}
