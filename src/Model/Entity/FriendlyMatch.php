<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FriendlyMatch Entity
 *
 * @property int $id
 * @property int $from_team_id
 * @property int $to_team_id
 * @property int|null $match_id
 * @property int $time
 * @property string $state
 */
class FriendlyMatch extends Entity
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
        'from_team_id' => true,
        'to_team_id' => true,
        'match_id' => true,
        'time' => true,
        'state' => true,
    ];
}
