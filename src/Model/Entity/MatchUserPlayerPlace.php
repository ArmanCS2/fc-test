<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MatchUserPlayerPlace Entity
 *
 * @property int $id
 * @property int $match_id
 * @property int $team_id
 * @property int $userplayer_id
 * @property int $cond
 * @property int $confidence
 * @property int $power
 * @property int $form
 * @property string|null $location
 * @property int|null $placex
 * @property int|null $placey
 * @property bool $iscaptain
 * @property int $overall_power
 * @property bool $setbyengine
 */
class MatchUserPlayerPlace extends Entity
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
        'team_id' => true,
        'userplayer_id' => true,
        'cond' => true,
        'confidence' => true,
        'power' => true,
        'form' => true,
        'location' => true,
        'placex' => true,
        'placey' => true,
        'iscaptain' => true,
        'overall_power' => true,
        'setbyengine' => true,
    ];
}
