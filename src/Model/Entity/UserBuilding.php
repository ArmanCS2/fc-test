<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserBuilding Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $userstadium_id
 * @property int $userstadium_maintenance_time
 * @property int $hospital_id
 * @property int $hospital_maintenance_time
 * @property int $trainingground_id
 * @property int $trainingground_maintenance_time
 * @property int $transport_id
 * @property int $transport_maintenance_time
 * @property int $rnd_id
 * @property int $rnd_maintenance_time
 * @property int $youthacademy_id
 * @property int $youthacademy_maintenance_time
 * @property int $managebuilding_id
 * @property int $managebuilding_maintenance_time
 * @property int $transferbuilding_id
 * @property int $transferbuilding_maintenance_time
 */
class UserBuilding extends Entity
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
        'userstadium_id' => true,
        'userstadium_maintenance_time' => true,
        'hospital_id' => true,
        'hospital_maintenance_time' => true,
        'trainingground_id' => true,
        'trainingground_maintenance_time' => true,
        'transport_id' => true,
        'transport_maintenance_time' => true,
        'rnd_id' => true,
        'rnd_maintenance_time' => true,
        'youthacademy_id' => true,
        'youthacademy_maintenance_time' => true,
        'managebuilding_id' => true,
        'managebuilding_maintenance_time' => true,
        'transferbuilding_id' => true,
        'transferbuilding_maintenance_time' => true,
    ];
}
