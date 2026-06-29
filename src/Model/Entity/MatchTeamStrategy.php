<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MatchTeamStrategy Entity
 *
 * @property int $id
 * @property int|null $match_id
 * @property int|null $team_id
 * @property string|null $strategy
 * @property int|null $RC
 * @property int|null $LC
 * @property int|null $LFK
 * @property int|null $SFK
 * @property int|null $PK
 * @property int|null $ATT
 * @property int|null $pressing
 * @property int|null $plsupport
 * @property int|null $suprange
 * @property int|null $defline
 * @property int|null $attdef
 * @property int $setbyengine
 */
class MatchTeamStrategy extends Entity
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
        'strategy' => true,
        'RC' => true,
        'LC' => true,
        'LFK' => true,
        'SFK' => true,
        'PK' => true,
        'ATT' => true,
        'pressing' => true,
        'plsupport' => true,
        'suprange' => true,
        'defline' => true,
        'attdef' => true,
        'setbyengine' => true,
    ];
}
