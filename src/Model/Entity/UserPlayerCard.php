<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserPlayerCard Entity
 *
 * @property int $id
 * @property int $userplayer_id
 * @property int|null $team_id
 * @property int|null $match_id
 * @property string $matchtype
 * @property string $card
 * @property int $bothcard
 * @property int $time
 */
class UserPlayerCard extends Entity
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
        'match_id' => true,
        'matchtype' => true,
        'card' => true,
        'bothcard' => true,
        'time' => true,
    ];
}
