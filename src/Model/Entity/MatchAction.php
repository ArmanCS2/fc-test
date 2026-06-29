<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MatchAction Entity
 *
 * @property int $id
 * @property int $match_id
 * @property int $team_id
 * @property int $player_id
 * @property int $round
 * @property string $header
 * @property int|null $movex
 * @property int|null $movey
 * @property int|null $content
 */
class MatchAction extends Entity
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
        'match_id' => true,
        'team_id' => true,
        'player_id' => true,
        'round' => true,
        'header' => true,
        'movex' => true,
        'movey' => true,
        'content' => true,
    ];
}
