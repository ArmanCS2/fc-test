<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LogoAssetItem Entity
 *
 * @property int $id
 * @property string $item_id
 * @property string $item_type
 * @property string $category
 * @property string $platform
 * @property string $bundle_id
 * @property string $asset_name
 * @property string|null $front_asset_name
 * @property string|null $texture_array_json
 * @property string|null $colors_json
 * @property int $depth
 * @property int $front_depth
 * @property bool $can_be_none
 * @property bool $use_base_color_index
 * @property int $sort_order
 * @property bool $enabled
 * @property int $created_at
 * @property int $updated_at
 */
class LogoAssetItem extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'item_id' => true,
        'item_type' => true,
        'category' => true,
        'platform' => true,
        'bundle_id' => true,
        'asset_name' => true,
        'front_asset_name' => true,
        'texture_array_json' => true,
        'colors_json' => true,
        'depth' => true,
        'front_depth' => true,
        'can_be_none' => true,
        'use_base_color_index' => true,
        'sort_order' => true,
        'enabled' => true,
        'created_at' => true,
        'updated_at' => true,
    ];
}
