<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MatchEvent Entity
 *
 * @property int $id
 * @property int|null $match_id
 * @property int|null $userplayer_id
 * @property int|null $team_id
 * @property string $type
 * @property int $owngoal
 * @property int|null $bothcard
 * @property int $duration
 * @property int|null $time
 */
class MatchEvent extends Entity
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
        'team_id' => true,
        'type' => true,
        'owngoal' => true,
        'bothcard' => true,
        'duration' => true,
        'time' => true,
    ];
}
