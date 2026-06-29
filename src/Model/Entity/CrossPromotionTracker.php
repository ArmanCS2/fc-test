<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CrossPromotionTracker Entity
 *
 * @property int $id
 * @property string|null $link
 * @property string|null $package
 * @property string|null $video
 * @property string|null $event
 * @property string|null $shortLink
 * @property bool $active
 */
class CrossPromotionTracker extends Entity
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
        'link' => true,
        'package' => true,
        'video' => true,
        'event' => true,
        'shortLink' => true,
        'active' => true,
    ];
}
