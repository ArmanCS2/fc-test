<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * TeamLogo Entity
 *
 * @property int $user_id
 * @property string $data
 * @property string|null $layout_data
 * @property int $layout_version
 * @property int $updated_at
 * @property bool $ismobile
 */
class TeamLogo extends Entity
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
        'user_id' => true,
        'data' => true,
        'layout_data' => true,
        'layout_version' => true,
        'updated_at' => true,
        'ismobile' => true,
    ];
}
