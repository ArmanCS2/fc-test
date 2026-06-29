<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserStaff Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property int $trainer_id
 * @property int $trainer_salary_time
 * @property int $assistantcoach_id
 * @property int $assistantcoach_salary_time
 * @property int $doctor_id
 * @property int $doctor_salary_time
 * @property int $bodybuildingtrainer_id
 * @property int $bodybuildingtrainer_salary_time
 * @property int|null $transfermanager_id
 * @property int $transfermanager_salary_time
 * @property int|null $coachacademy_id
 * @property int $coachacademy_salary_time
 */
class UserStaff extends Entity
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
        'trainer_id' => true,
        'trainer_salary_time' => true,
        'assistantcoach_id' => true,
        'assistantcoach_salary_time' => true,
        'doctor_id' => true,
        'doctor_salary_time' => true,
        'bodybuildingtrainer_id' => true,
        'bodybuildingtrainer_salary_time' => true,
        'transfermanager_id' => true,
        'transfermanager_salary_time' => true,
        'coachacademy_id' => true,
        'coachacademy_salary_time' => true,
    ];
}
