<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateShopItems extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('shop_items')
            ->addColumn('id', 'smallinteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('itemtype', 'string', [
                'collation' => 'utf8_unicode_ci',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('itemname', 'string', [
                'collation' => 'utf8_bin',
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('storeid', 'string', [
                'collation' => 'utf8_bin',
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('diamond', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('discount', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('price', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('priceafterdiscount', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('currency', 'string', [
                'collation' => 'utf8_bin',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('storename', 'enum', [
                'values' => ['cafebazaar', 'myket', 'iranapps', 'googleplay', 'appstore', 'zarinpal'],
                'collation' => 'utf8_bin',
                'default' => null,
                'null' => false,
            ])
            ->addColumn('building', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('shop_items')->drop()->save();
    }
}
