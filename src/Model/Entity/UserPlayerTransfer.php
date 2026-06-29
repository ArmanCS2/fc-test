<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserPlayerTransfer Entity
 *
 * @property int $id
 * @property int $userplayer_id
 * @property int $buyer_team_id
 * @property int $seller_team_id
 * @property int $age
 * @property int $overall_power
 * @property int $fee_coin
 * @property int $fee_diamond
 * @property int $time
 */
class UserPlayerTransfer extends Entity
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
        'userplayer_id' => true,
        'buyer_team_id' => true,
        'seller_team_id' => true,
        'age' => true,
        'overall_power' => true,
        'fee_coin' => true,
        'fee_diamond' => true,
        'time' => true,
    ];
}
