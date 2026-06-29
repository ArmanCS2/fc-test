<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

class LogoAssetCatalogService
{
    public static function buildCatalog(string $platform): array
    {
        $platform = strtolower(preg_replace('/[^a-zA-Z0-9_\-]/', '', $platform));
        if ($platform === '') {
            $platform = 'android';
        }

        $bundlesTable = TableRegistry::getTableLocator()->get('LogoAssetBundles');
        $itemsTable = TableRegistry::getTableLocator()->get('LogoAssetItems');
        $settingsTable = TableRegistry::getTableLocator()->get('LogoCatalogSettings');

        $bundles = $bundlesTable->find()
            ->select(['bundle_id', 'url', 'hash128', 'crc', 'version', 'size_bytes'])
            ->where(['platform' => $platform, 'enabled' => 1])
            ->orderAsc('bundle_id')
            ->enableHydration(false)
            ->all()
            ->toList();

        $items = $itemsTable->find()
            ->where(['platform' => $platform, 'enabled' => 1])
            ->orderAsc('sort_order')
            ->orderAsc('item_id')
            ->enableHydration(false)
            ->all()
            ->toList();

        $logoItems = [];
        $faceItems = [];
        foreach ($items as $item) {
            if (($item['category'] ?? '') === 'team_logo') {
                $logoItems[] = [
                    'item_id'    => $item['item_id'],
                    'item_type'  => $item['item_type'],
                    'bundle_id'  => $item['bundle_id'],
                    'asset_name' => $item['asset_name'],
                ];
            } elseif (($item['category'] ?? '') === 'player_face') {
                $colors = [];
                if (!empty($item['colors_json'])) {
                    $decoded = json_decode((string)$item['colors_json'], true);
                    if (is_array($decoded)) {
                        $colors = $decoded;
                    }
                }
                $textureArray = [];
                if (!empty($item['texture_array_json'])) {
                    $decodedArray = json_decode((string)$item['texture_array_json'], true);
                    if (is_array($decodedArray)) {
                        $textureArray = $decodedArray;
                    }
                }
                $faceItems[] = [
                    'item_id'                     => $item['item_id'],
                    'face_type'                   => $item['item_type'],
                    'bundle_id'                   => $item['bundle_id'],
                    'texture_asset_name'          => $item['asset_name'],
                    'front_texture_asset_name'    => $item['front_asset_name'],
                    'texture_array_asset_names'   => $textureArray,
                    'depth'                       => (int)($item['depth'] ?? 0),
                    'front_depth'                 => (int)($item['front_depth'] ?? 0),
                    'can_be_none'                 => (bool)($item['can_be_none'] ?? false),
                    'use_base_color_index'        => (bool)($item['use_base_color_index'] ?? false),
                    'colors'                      => $colors,
                ];
            }
        }

        $baseColors = ['#F3C29AFF', '#D99B73FF', '#8F5C3AFF'];
        $baseColorsSetting = $settingsTable->find()
            ->where(['name' => 'base_colors'])
            ->enableHydration(false)
            ->first();
        if (!empty($baseColorsSetting['value_json'])) {
            $decoded = json_decode((string)$baseColorsSetting['value_json'], true);
            if (is_array($decoded)) {
                $baseColors = $decoded;
            }
        }

        $catalogHash = md5(json_encode([$platform, $bundles, $items, $baseColors]));

        return [
            'version'      => 1,
            'catalog_hash' => $catalogHash,
            'platform'     => $platform,
            'bundles'      => $bundles,
            'logo_items'   => $logoItems,
            'face_items'   => $faceItems,
            'base_colors'  => $baseColors,
        ];
    }
}
