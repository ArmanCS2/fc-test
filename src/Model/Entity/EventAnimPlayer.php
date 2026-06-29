<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * EventAnimPlayer Entity
 *
 * @property int $id
 * @property string|null $position
 * @property string|null $foot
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
 * @property int $teamwork
 * @property int $stamina
 * @property int $confidence
 * @property int $wfaccuracy
 * @property int $wfusage
 * @property int $talent
 * @property int $gktake
 * @property int $gkthrow
 * @property int $gkhandle
 * @property int $gkreflex
 * @property int $form
 * @property int $cond
 * @property bool $iscaptain
 */
class EventAnimPlayer extends Entity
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
        'position' => true,
        'foot' => true,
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
        'teamwork' => true,
        'stamina' => true,
        'confidence' => true,
        'wfaccuracy' => true,
        'wfusage' => true,
        'talent' => true,
        'gktake' => true,
        'gkthrow' => true,
        'gkhandle' => true,
        'gkreflex' => true,
        'form' => true,
        'cond' => true,
        'iscaptain' => true,
    ];
}
