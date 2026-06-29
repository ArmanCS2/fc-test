<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LogoAssetBundle Entity
 *
 * @property int $id
 * @property string $bundle_id
 * @property string $platform
 * @property string $url
 * @property string|null $hash128
 * @property int $crc
 * @property int $version
 * @property int $size_bytes
 * @property bool $enabled
 * @property int $created_at
 * @property int $updated_at
 */
class LogoAssetBundle extends Entity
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
        'bundle_id' => true,
        'platform' => true,
        'url' => true,
        'hash128' => true,
        'crc' => true,
        'version' => true,
        'size_bytes' => true,
        'enabled' => true,
        'created_at' => true,
        'updated_at' => true,
    ];
}
