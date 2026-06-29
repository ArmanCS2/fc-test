<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Issue Entity
 *
 * @property int $id
 * @property int|null $requsteruser_id
 * @property int $user_id
 * @property int $issuecategory_id
 * @property string $subject
 * @property string|null $teamname
 * @property int $userstate
 * @property int $coin
 * @property int $diamond
 * @property int $score
 * @property int $weeklyscore
 * @property int $rnd
 * @property int $date
 * @property int $priority
 * @property int $state
 */
class Issue extends Entity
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
        'requsteruser_id' => true,
        'user_id' => true,
        'issuecategory_id' => true,
        'subject' => true,
        'teamname' => true,
        'userstate' => true,
        'coin' => true,
        'diamond' => true,
        'score' => true,
        'weeklyscore' => true,
        'rnd' => true,
        'date' => true,
        'priority' => true,
        'state' => true,
        'issue_tracks' => true,
    ];
}
