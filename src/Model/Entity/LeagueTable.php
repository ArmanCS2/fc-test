<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LeagueTable Entity
 *
 * @property int $id
 * @property int $league_id
 * @property int $team_id
 * @property int $play
 * @property int $win
 * @property int $draw
 * @property int $loss
 * @property int $goalsfor
 * @property int $goalsagainst
 * @property int $points
 * @property string $revenue
 */
class LeagueTable extends Entity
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
        'league_id' => true,
        'team_id' => true,
        'play' => true,
        'win' => true,
        'draw' => true,
        'loss' => true,
        'goalsfor' => true,
        'goalsagainst' => true,
        'points' => true,
        'revenue' => true,
    ];
}
