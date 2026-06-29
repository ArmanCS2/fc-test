<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Player Entity
 *
 * @property int $id
 * @property int $type
 * @property string $name
 * @property int $age
 * @property string $position
 * @property string|null $foot
 * @property int $talent
 * @property int $mentality
 * @property int $coin_price
 * @property int $diamond_price
 * @property int $pspeed
 * @property int $pacc
 * @property int $speed
 * @property int $power
 * @property int $accuracy
 * @property int $dexterity
 * @property int $placekick
 * @property int $tackling
 * @property int $curve
 * @property int $balance
 * @property int $amenity
 * @property int $control
 * @property int $marking
 * @property int $playmaking
 * @property int $gktake
 * @property int $gkreflex
 * @property int $gkhandle
 * @property int $gkthrow
 * @property int $teamwork
 * @property int $confidence
 * @property int $wfaccuracy
 * @property int $wfusage
 * @property int $stamina
 * @property int $potential
 * @property int $salary
 * @property int $division
 */
class Player extends Entity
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
        'type' => true,
        'name' => true,
        'age' => true,
        'position' => true,
        'foot' => true,
        'talent' => true,
        'mentality' => true,
        'coin_price' => true,
        'diamond_price' => true,
        'pspeed' => true,
        'pacc' => true,
        'speed' => true,
        'power' => true,
        'accuracy' => true,
        'dexterity' => true,
        'placekick' => true,
        'tackling' => true,
        'curve' => true,
        'balance' => true,
        'amenity' => true,
        'control' => true,
        'marking' => true,
        'playmaking' => true,
        'gktake' => true,
        'gkreflex' => true,
        'gkhandle' => true,
        'gkthrow' => true,
        'teamwork' => true,
        'confidence' => true,
        'wfaccuracy' => true,
        'wfusage' => true,
        'stamina' => true,
        'potential' => true,
        'salary' => true,
        'division' => true,
    ];
}
