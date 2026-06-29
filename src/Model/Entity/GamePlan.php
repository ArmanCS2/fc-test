<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * GamePlan Entity
 *
 * @property int $id
 * @property int $userplayer_id
 * @property int $team_id
 * @property int $placex
 * @property int|null $posx
 * @property int $placey
 * @property int|null $posy
 * @property int $iscaptain
 * @property int|null $percentage
 */
class GamePlan extends Entity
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
        'userplayer_id' => true,
        'team_id' => true,
        'placex' => true,
        'posx' => true,
        'placey' => true,
        'posy' => true,
        'iscaptain' => true,
        'percentage' => true,
    ];
}
