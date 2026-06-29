<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Match record entity (`matches` table).
 *
 * Named MatchRecord because `match` is a reserved PHP keyword.
 *
 * @property int $id
 * @property int $home_team_id
 * @property int $away_team_id
 * @property int|null $league_id
 * @property int|null $season
 * @property string $matchtype
 * @property string $weather
 * @property int $homespectator
 * @property int $awayspectator
 * @property int $stadium_id
 * @property int $homekeepball
 * @property int $awaykeepball
 * @property int $matchtime
 * @property int|null $goalshome
 * @property int|null $goalsaway
 * @property string|null $endtype
 * @property int|null $penaltieshome
 * @property int|null $penaltiesaway
 * @property int|null $applytime
 * @property int $useraction
 * @property int|null $restaurant_income
 * @property int|null $museum_income
 * @property int|null $parking_income
 * @property int|null $ticket_income
 * @property int|null $transport_income
 * @property int $state
 */
class MatchRecord extends Entity
{
    protected array $_accessible = [
        'home_team_id' => true,
        'away_team_id' => true,
        'league_id' => true,
        'season' => true,
        'matchtype' => true,
        'weather' => true,
        'homespectator' => true,
        'awayspectator' => true,
        'stadium_id' => true,
        'homekeepball' => true,
        'awaykeepball' => true,
        'matchtime' => true,
        'goalshome' => true,
        'goalsaway' => true,
        'endtype' => true,
        'penaltieshome' => true,
        'penaltiesaway' => true,
        'applytime' => true,
        'useraction' => true,
        'restaurant_income' => true,
        'museum_income' => true,
        'parking_income' => true,
        'ticket_income' => true,
        'transport_income' => true,
        'state' => true,
    ];
}
