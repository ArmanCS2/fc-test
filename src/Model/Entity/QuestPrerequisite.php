<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * QuestPrerequisite Entity
 *
 * @property int $id
 * @property int $quest_id
 * @property int|null $quest_id_prerequisite
 * @property int|null $level
 */
class QuestPrerequisite extends Entity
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
        'quest_id' => true,
        'quest_id_prerequisite' => true,
        'level' => true,
    ];
}
