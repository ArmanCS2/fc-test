<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserNotification Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $userplayer_id
 * @property string|null $playername
 * @property string|null $teamname
 * @property string $event
 * @property int $time
 * @property int $push
 * @property int $state
 */
class UserNotification extends Entity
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
        'userplayer_id' => true,
        'playername' => true,
        'teamname' => true,
        'event' => true,
        'time' => true,
        'push' => true,
        'state' => true,
    ];
}
