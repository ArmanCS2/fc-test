<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MatchStop Entity
 *
 * @property int $id
 * @property int $match_id
 * @property int $time
 * @property string $type
 * @property string|null $gamedata
 * @property string|null $matchdata
 */
class MatchStop extends Entity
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
        'time' => true,
        'type' => true,
        'gamedata' => true,
        'matchdata' => true,
    ];
}
