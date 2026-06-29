<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property int $id
 * @property int $group_id
 * @property string|null $uuid
 * @property string|null $username
 * @property string|null $teamname
 * @property string|null $password
 * @property string|null $unique_id
 * @property string|null $gmail_account
 * @property int $bought_train_time
 * @property int $bought_rnd_point
 * @property int $coin
 * @property int $diamond
 * @property int $score
 * @property int $weeklyscore
 * @property int $awardscore
 * @property int|null $rndpoints
 * @property int $reputation
 * @property int $introducer
 * @property string $ip
 * @property int $registerdate
 * @property int $lastlogindate
 * @property int|null $promotiondate
 * @property int $lastsponsorseen
 * @property int $sequencelogin
 * @property string|null $emailvalidationcode
 * @property string|null $resetpass
 * @property int $hasphoto
 * @property string $language
 * @property int $tutorial_step
 * @property int $tutorial_task
 * @property int $tutorial_substage
 * @property string $app_version
 * @property int $state
 * @property int|null $user_experience
 *
 * @property \App\Model\Entity\Group $group
 * @property \App\Model\Entity\Team[] $teams
 */
class User extends Entity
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
        'group_id' => true,
        'uuid' => true,
        'username' => true,
        'teamname' => true,
        'password' => true,
        'unique_id' => true,
        'gmail_account' => true,
        'bought_train_time' => true,
        'bought_rnd_point' => true,
        'coin' => true,
        'diamond' => true,
        'score' => true,
        'weeklyscore' => true,
        'awardscore' => true,
        'rndpoints' => true,
        'reputation' => true,
        'introducer' => true,
        'ip' => true,
        'registerdate' => true,
        'lastlogindate' => true,
        'promotiondate' => true,
        'lastsponsorseen' => true,
        'sequencelogin' => true,
        'emailvalidationcode' => true,
        'resetpass' => true,
        'hasphoto' => true,
        'language' => true,
        'tutorial_step' => true,
        'tutorial_task' => true,
        'tutorial_substage' => true,
        'app_version' => true,
        'state' => true,
        'user_experience' => true,
        'group' => true,
        'teams' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];
}
