<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Team Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $name
 * @property int $fanclub
 * @property int $fanhappiness
 * @property int|null $sponsor_id
 * @property string|null $homekit
 * @property string|null $awaykit
 * @property int $hasphoto
 * @property int $used_bought_trained_time
 * @property int $player_trained_time
 * @property int $player_transfers
 * @property int|null $state
 *
 * @property \App\Model\Entity\User $user
 */
class Team extends Entity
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
        'name' => true,
        'fanclub' => true,
        'fanhappiness' => true,
        'sponsor_id' => true,
        'homekit' => true,
        'awaykit' => true,
        'hasphoto' => true,
        'used_bought_trained_time' => true,
        'player_trained_time' => true,
        'player_transfers' => true,
        'state' => true,
        'user' => true,
    ];
}
