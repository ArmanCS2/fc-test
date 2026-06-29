<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Quest Entity
 *
 * @property int $id
 * @property int $questgiver_id
 * @property string|null $title
 * @property string $description
 * @property string|null $description_passed
 * @property string|null $photo
 * @property bool $isinformer
 * @property bool $skippable
 * @property bool $enabled
 */
class Quest extends Entity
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
        'questgiver_id' => true,
        'title' => true,
        'description' => true,
        'description_passed' => true,
        'photo' => true,
        'isinformer' => true,
        'skippable' => true,
        'enabled' => true,
    ];
}
