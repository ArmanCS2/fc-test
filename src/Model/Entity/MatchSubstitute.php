<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MatchSubstitute Entity
 *
 * @property int $id
 * @property int $match_id
 * @property int $team_id
 * @property int $userplayer_id_bench
 * @property int $userplayer_id_in
 * @property string $side
 * @property int $time
 */
class MatchSubstitute extends Entity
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
        'userplayer_id_bench' => true,
        'userplayer_id_in' => true,
        'side' => true,
        'time' => true,
    ];
}
