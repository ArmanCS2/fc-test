<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * QuestTask Entity
 *
 * @property int $id
 * @property int $quest_id
 * @property int|null $tutorial_id
 * @property string $controller
 * @property string $action
 * @property string|null $action_id
 * @property string|null $feature
 * @property string|null $feature_value
 * @property string $description
 * @property string $photo
 * @property string|null $precheck
 * @property int $num
 * @property int|null $unique
 */
class QuestTask extends Entity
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
        'tutorial_id' => true,
        'controller' => true,
        'action' => true,
        'action_id' => true,
        'feature' => true,
        'feature_value' => true,
        'description' => true,
        'photo' => true,
        'precheck' => true,
        'num' => true,
        'unique' => true,
    ];
}
