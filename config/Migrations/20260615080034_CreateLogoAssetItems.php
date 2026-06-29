<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateLogoAssetItems extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('logo_asset_items')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('item_id', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('item_type', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('category', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('platform', 'string', [
                'default' => 'android',
                'limit' => 30,
                'null' => false,
            ])
            ->addColumn('bundle_id', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('asset_name', 'string', [
                'default' => null,
                'limit' => 150,
                'null' => false,
            ])
            ->addColumn('front_asset_name', 'string', [
                'default' => '',
                'limit' => 150,
                'null' => true,
            ])
            ->addColumn('texture_array_json', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('colors_json', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('depth', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('front_depth', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('can_be_none', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('use_base_color_index', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('sort_order', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('enabled', 'boolean', [
                'default' => true,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created_at', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('updated_at', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addIndex(
                $this->index([
                        'item_id',
                        'platform',
                    ])
                    ->setName('ux_item_platform')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index([
                        'category',
                        'platform',
                        'enabled',
                    ])
                    ->setName('idx_category_platform_enabled')
            )
            ->addIndex(
                $this->index([
                        'bundle_id',
                        'platform',
                    ])
                    ->setName('idx_bundle_platform')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('logo_asset_items')->drop()->save();
    }
}
