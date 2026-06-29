<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Sponsor Entity
 *
 * @property int $id
 * @property int $sign_contract
 * @property int $every_day
 * @property int $three_sequence_day
 * @property int $win_match_league
 * @property int $win_match_knockout
 * @property int $win_league
 * @property int $win_knockout
 * @property int $contract_period_day
 * @property int $minscore
 */
class Sponsor extends Entity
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
        'sign_contract' => true,
        'every_day' => true,
        'three_sequence_day' => true,
        'win_match_league' => true,
        'win_match_knockout' => true,
        'win_league' => true,
        'win_knockout' => true,
        'contract_period_day' => true,
        'minscore' => true,
    ];
}
