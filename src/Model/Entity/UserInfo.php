<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserInfo Entity
 *
 * @property int $user_id
 * @property string $name
 * @property string $family
 * @property int $sex
 * @property int $birthday
 * @property string $cellphone
 * @property string|null $address
 * @property string $country
 */
class UserInfo extends Entity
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
        'name' => true,
        'family' => true,
        'sex' => true,
        'birthday' => true,
        'cellphone' => true,
        'address' => true,
        'country' => true,
    ];
}
