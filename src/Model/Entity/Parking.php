<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Parking Entity
 *
 * @property int $id
 * @property int $stadium_id
 * @property string $level
 * @property int|null $income
 * @property int|null $capacity
 * @property int|null $fee_coin
 */
class Parking extends Entity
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
        'income' => true,
        'capacity' => true,
        'fee_coin' => true,
    ];
}
