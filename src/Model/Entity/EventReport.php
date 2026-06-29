<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * EventReport Entity
 *
 * @property int $id
 * @property int $event_id
 * @property int|null $eventplayer_1
 * @property int|null $eventplayer_2
 * @property int $keyframe
 * @property string $reporttype
 */
class EventReport extends Entity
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
        'event_id' => true,
        'eventplayer_1' => true,
        'eventplayer_2' => true,
        'keyframe' => true,
        'reporttype' => true,
    ];
}
