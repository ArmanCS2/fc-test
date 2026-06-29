<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateLogoAssetBundles extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('logo_asset_bundles')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('bundle_id', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('platform', 'string', [
                'default' => 'android',
                'limit' => 30,
                'null' => false,
            ])
            ->addColumn('url', 'string', [
                'default' => null,
                'limit' => 512,
                'null' => false,
            ])
            ->addColumn('hash128', 'string', [
                'default' => '',
                'limit' => 64,
                'null' => true,
            ])
            ->addColumn('crc', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('version', 'integer', [
                'default' => '1',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('size_bytes', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => false,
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
                        'bundle_id',
                        'platform',
                    ])
                    ->setName('ux_bundle_platform')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index([
                        'platform',
                        'enabled',
                    ])
                    ->setName('idx_platform_enabled')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('logo_asset_bundles')->drop()->save();
    }
}
