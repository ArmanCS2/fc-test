<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * League Entity
 *
 * @property int $id
 * @property int $season
 * @property string $type
 * @property int $division
 * @property int $grp
 * @property int $starttime
 * @property int $endtime
 */
class League extends Entity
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
        'season' => true,
        'type' => true,
        'division' => true,
        'grp' => true,
        'starttime' => true,
        'endtime' => true,
    ];
}
