<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserPlayerAfterMatchCondition Entity
 *
 * @property int $id
 * @property int $match_id
 * @property int $userplayer_id
 * @property int $cond
 * @property int $teamwork
 * @property float $experience
 * @property int $confidence
 * @property int $injury
 */
class UserPlayerAfterMatchCondition extends Entity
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
        'match_id' => true,
        'userplayer_id' => true,
        'cond' => true,
        'teamwork' => true,
        'experience' => true,
        'confidence' => true,
        'injury' => true,
    ];
}
