<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserPlayer Entity
 *
 * @property int $id
 * @property int $team_id
 * @property int|null $player_id
 * @property string $name
 * @property int $age
 * @property string|null $position
 * @property int|null $shirtnumber
 * @property string|null $foot
 * @property float|null $experience
 * @property int $mentality
 * @property string $pacc
 * @property string $speed
 * @property string $power
 * @property string $accuracy
 * @property string $dexterity
 * @property string $placekick
 * @property string $tackling
 * @property string $curve
 * @property string $balance
 * @property string $amenity
 * @property string $control
 * @property string $marking
 * @property string $playmaking
 * @property string $gktake
 * @property string $gkreflex
 * @property string $gkhandle
 * @property string $gkthrow
 * @property string $teamwork
 * @property string $confidence
 * @property string $wfusage
 * @property string $stamina
 * @property int $talent
 * @property int|null $salary
 * @property int $salary_time
 * @property string $form
 * @property string $cond
 * @property float|null $injury
 * @property int $startinjurytime
 * @property int $endinjurytime
 * @property bool $suspended
 * @property string $location
 * @property int $placex
 * @property int $placey
 * @property bool $iscaptain
 * @property int $istrained
 * @property int|null $coin_price
 * @property int|null $diamond_price
 * @property int $time
 * @property int $howmanytimeplayed
 * @property int $hasphoto
 * @property int $agechecker
 * @property bool|null $isretired
 * @property int $state
 */
class UserPlayer extends Entity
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
        'team_id' => true,
        'player_id' => true,
        'name' => true,
        'age' => true,
        'position' => true,
        'shirtnumber' => true,
        'foot' => true,
        'experience' => true,
        'mentality' => true,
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
        'wfusage' => true,
        'stamina' => true,
        'talent' => true,
        'salary' => true,
        'salary_time' => true,
        'form' => true,
        'cond' => true,
        'injury' => true,
        'startinjurytime' => true,
        'endinjurytime' => true,
        'suspended' => true,
        'location' => true,
        'placex' => true,
        'placey' => true,
        'iscaptain' => true,
        'istrained' => true,
        'coin_price' => true,
        'diamond_price' => true,
        'time' => true,
        'howmanytimeplayed' => true,
        'hasphoto' => true,
        'agechecker' => true,
        'isretired' => true,
        'state' => true,
    ];
}
