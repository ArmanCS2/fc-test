<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserDeposit Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $deposit
 * @property int $depperiod
 * @property int|null $profit
 * @property int $time
 */
class UserDeposit extends Entity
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
        'user_id' => true,
        'deposit' => true,
        'depperiod' => true,
        'profit' => true,
        'time' => true,
    ];
}
