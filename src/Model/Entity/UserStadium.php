<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserStadium Entity
 *
 * @property int $id
 * @property int|null $stadium_id
 * @property int|null $pitchgrass_id
 * @property int|null $seat_id
 * @property int|null $restaurant_id
 * @property int|null $scoreboard_id
 * @property int|null $dressing_id
 * @property int|null $museum_id
 * @property int|null $parking_id
 */
class UserStadium extends Entity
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
        'stadium_id' => true,
        'pitchgrass_id' => true,
        'seat_id' => true,
        'restaurant_id' => true,
        'scoreboard_id' => true,
        'dressing_id' => true,
        'museum_id' => true,
        'parking_id' => true,
    ];
}
