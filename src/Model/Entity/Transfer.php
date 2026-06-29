<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Transfer Entity
 *
 * @property int $id
 * @property int|null $userplayer_id
 * @property int|null $player_id
 * @property string $type
 * @property int $mindivision
 * @property int $maxdivision
 * @property int $mincoin
 * @property int $mindiamond
 * @property int $starttime
 * @property int $endtime
 * @property int $extratime
 * @property int $registered_user
 * @property int $state
 */
class Transfer extends Entity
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
        'player_id' => true,
        'type' => true,
        'mindivision' => true,
        'maxdivision' => true,
        'mincoin' => true,
        'mindiamond' => true,
        'starttime' => true,
        'endtime' => true,
        'extratime' => true,
        'registered_user' => true,
        'state' => true,
    ];
}
