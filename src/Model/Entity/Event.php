<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Event Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property int $duration
 * @property float $avgstat
 * @property string $verticalpos
 * @property string $horizontalpos
 * @property string|null $startactorside
 * @property string|null $startsubject
 * @property string|null $startobject
 * @property string|null $endactorside
 * @property string $startevent
 * @property string|null $startfoul
 * @property string|null $foulkicker
 * @property string $endevent
 * @property string|null $endsubject
 * @property string|null $endobject
 * @property string $strategy
 * @property int $ver
 * @property int $verify
 */
class Event extends Entity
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
        'duration' => true,
        'avgstat' => true,
        'verticalpos' => true,
        'horizontalpos' => true,
        'startactorside' => true,
        'startsubject' => true,
        'startobject' => true,
        'endactorside' => true,
        'startevent' => true,
        'startfoul' => true,
        'foulkicker' => true,
        'endevent' => true,
        'endsubject' => true,
        'endobject' => true,
        'strategy' => true,
        'ver' => true,
        'verify' => true,
    ];
}
