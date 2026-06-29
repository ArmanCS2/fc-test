<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * News Entity
 *
 * @property int $id
 * @property string $storename
 * @property string $version
 * @property string $title
 * @property string $content
 * @property string|null $image_url
 * @property string|null $intent
 * @property string|null $extra
 * @property string $intentaction
 */
class News extends Entity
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
        'storename' => true,
        'version' => true,
        'title' => true,
        'content' => true,
        'image_url' => true,
        'intent' => true,
        'extra' => true,
        'intentaction' => true,
    ];
}
