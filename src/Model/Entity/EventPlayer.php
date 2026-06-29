<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * EventPlayer Entity
 *
 * @property int $id
 * @property int $event_id
 * @property int $eventanimplayer_id
 * @property string $gname
 * @property string $importance
 * @property string|null $verticalpos
 * @property string|null $horizontalpos
 */
class EventPlayer extends Entity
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
        'eventanimplayer_id' => true,
        'gname' => true,
        'importance' => true,
        'verticalpos' => true,
        'horizontalpos' => true,
    ];
}
