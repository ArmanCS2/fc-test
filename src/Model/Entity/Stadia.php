<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Stadia Entity
 *
 * @property int $id
 * @property string|null $name
 * @property string $level
 * @property int|null $capacity
 * @property int $ticket_price
 * @property int|null $maintenance_coin
 * @property int|null $maintenance_diamond
 * @property int|null $fee_coin
 * @property int $fee_diamond
 * @property int $rnd
 */
class Stadia extends Entity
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
        'name' => true,
        'level' => true,
        'capacity' => true,
        'ticket_price' => true,
        'maintenance_coin' => true,
        'maintenance_diamond' => true,
        'fee_coin' => true,
        'fee_diamond' => true,
        'rnd' => true,
    ];
}
