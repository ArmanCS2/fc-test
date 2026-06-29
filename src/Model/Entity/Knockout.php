<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Knockout Entity
 *
 * @property int $id
 * @property int|null $knockout_id
 * @property int $league_id
 * @property int|null $home_match_id
 * @property int|null $away_match_id
 * @property int|null $home_team_id
 * @property int|null $away_team_id
 * @property int $level
 * @property int $grp
 * @property string|null $side
 */
class Knockout extends Entity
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
        'knockout_id' => true,
        'league_id' => true,
        'home_match_id' => true,
        'away_match_id' => true,
        'home_team_id' => true,
        'away_team_id' => true,
        'level' => true,
        'grp' => true,
        'side' => true,
    ];
}
