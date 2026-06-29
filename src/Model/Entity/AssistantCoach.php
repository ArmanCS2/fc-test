<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AssistantCoach Entity
 *
 * @property int $id
 * @property string $name
 * @property string $level
 * @property string $ability
 * @property int $fee_coin
 * @property int $fee_diamond
 */
class AssistantCoach extends Entity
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
        'ability' => true,
        'fee_coin' => true,
        'fee_diamond' => true,
    ];
}
