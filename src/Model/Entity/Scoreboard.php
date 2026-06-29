<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Scoreboard Entity
 *
 * @property int $id
 * @property int $stadium_id
 * @property string $level
 * @property int|null $fee_coin
 * @property int|null $distance_view
 */
class Scoreboard extends Entity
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
        'stadium_id' => true,
        'level' => true,
        'fee_coin' => true,
        'distance_view' => true,
    ];
}
