<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Message Entity
 *
 * @property int $id
 * @property int $sender_user_id
 * @property int $receiver_user_id
 * @property string $subject
 * @property int $senddate
 * @property int|null $readdate
 * @property int $senderstate
 * @property int $receiverstate
 * @property int $type
 */
class Message extends Entity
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
        'sender_user_id' => true,
        'receiver_user_id' => true,
        'subject' => true,
        'senddate' => true,
        'readdate' => true,
        'senderstate' => true,
        'receiverstate' => true,
        'type' => true,
    ];
}
