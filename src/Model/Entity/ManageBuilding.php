<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ManageBuilding Entity
 *
 * @property int $id
 * @property int|null $reputation
 * @property int $capacity
 * @property string $level
 * @property int $produce_coin_per_day
 * @property int|null $maintenance_coin
 * @property int $maintenance_diamond
 * @property int|null $fee_coin
 * @property int $fee_diamond
 * @property int $rnd
 */
class ManageBuilding extends Entity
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
        'reputation' => true,
        'capacity' => true,
        'level' => true,
        'produce_coin_per_day' => true,
        'maintenance_coin' => true,
        'maintenance_diamond' => true,
        'fee_coin' => true,
        'fee_diamond' => true,
        'rnd' => true,
    ];
}
