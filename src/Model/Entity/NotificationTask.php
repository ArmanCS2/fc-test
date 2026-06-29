<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * NotificationTask Entity
 *
 * @property int $id
 * @property string|null $job_id
 * @property string $user_ids
 * @property string $time
 * @property bool $is_done
 * @property string $type
 * @property string|null $extra
 * @property string $title
 * @property string $content
 * @property int $sent_num
 * @property int $error
 * @property int $ok
 */
class NotificationTask extends Entity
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
        'job_id' => true,
        'user_ids' => true,
        'time' => true,
        'is_done' => true,
        'type' => true,
        'extra' => true,
        'title' => true,
        'content' => true,
        'sent_num' => true,
        'error' => true,
        'ok' => true,
    ];
}
