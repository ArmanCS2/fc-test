<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserAlert Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $emailsubject
 * @property string|null $emailtemplate
 * @property int $sendtype
 * @property int $alerttype
 * @property int $state
 */
class UserAlert extends Entity
{
    protected array $_accessible = [
        'user_id' => true,
        'emailsubject' => true,
        'emailtemplate' => true,
        'sendtype' => true,
        'alerttype' => true,
        'state' => true,
    ];
}
