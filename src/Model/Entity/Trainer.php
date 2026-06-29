<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Trainer Entity
 *
 * @property int $id
 * @property string $name
 * @property string $level
 * @property int $train_time
 * @property string $time_per_person
 * @property string $time_team
 * @property int $fee_coin
 * @property int $fee_diamond
 */
class Trainer extends Entity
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
        'train_time' => true,
        'time_per_person' => true,
        'time_team' => true,
        'fee_coin' => true,
        'fee_diamond' => true,
    ];
}
