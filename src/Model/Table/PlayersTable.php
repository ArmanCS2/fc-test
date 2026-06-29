<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class PlayersTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('players');
    }

    public function playerList(): array
    {
        return $this->find()
            ->select(['id', 'name', 'position'])
            ->where(['name !=' => ''])
            ->all()
            ->toArray();
    }

    public function playerCreator(string $position, int $division = 13): void
    {
        $abilities = 'pacc dexterity stamina balance teamwork ';
        switch ($position) {
            case 'GK':
                $abilities .= 'gktake gkreflex gkhandle gkthrow';
                break;
            case 'DEF':
                $abilities .= 'speed tackling control marking';
                break;
            case 'MID':
                $abilities .= 'speed curve placekick playmaking';
                break;
            case 'ATT':
                $abilities .= 'speed power accuracy placekick';
                break;
            default:
                $abilities .= 'speed power accuracy placekick';
        }

        $divisionPowers = [
            1 => 90, 2 => 85, 3 => 80, 4 => 75, 5 => 70, 6 => 65,
            7 => 60, 8 => 55, 9 => 50, 10 => 45, 11 => 40,
        ];
        $divisionPower = $divisionPowers[$division] ?? 30;

        $player = [];
        foreach (explode(' ', trim($abilities)) as $ability) {
            if ($ability !== '') {
                $player[$ability] = $divisionPower + rand(-5, 5);
            }
        }

        $age = rand(18, 31);
        $player['age'] = $age;
        $player['position'] = $position;
        $player['foot'] = rand(0, 1) === 0 ? 'l' : 'r';
        $player['talent'] = 7;
        $player['amenity'] = rand(30, 100);
        $overallPower = $this->overallPower($player);
        $player['coin_price'] = $this->mapValue($overallPower, 200, 1000, 50000, 1000000) * (18 / $age);
        $player['diamond_price'] = $this->mapValue($overallPower, 200, 1000, 1, 20);
        $player['salary'] = $this->calculateSalary($overallPower, $age, (float)$player['talent'], (float)$player['amenity']);
        $player['division'] = $division;

        $this->save($this->newEntity($player));
    }

    private function overallPower(array $player): float
    {
        $sum = 0.0;
        $count = 0;
        foreach ($player as $key => $value) {
            if (!in_array($key, ['age', 'position', 'foot', 'talent', 'amenity', 'coin_price', 'diamond_price', 'salary', 'division'], true)
                && is_numeric($value)) {
                $sum += (float)$value;
                $count++;
            }
        }

        return $count > 0 ? $sum / $count : 0.0;
    }

    private function mapValue(float $value, float $fromLow, float $fromHigh, float $toLow, float $toHigh): float
    {
        if ($fromHigh === $fromLow) {
            return $toLow;
        }

        return $toLow + ($value - $fromLow) * ($toHigh - $toLow) / ($fromHigh - $fromLow);
    }

    private function calculateSalary(float $power, int $age, float $talent, float $amenity): float
    {
        $base = $power * 50;
        $ageFactor = max(0.5, min(1.2, $age / 25));
        $talentFactor = max(0.5, $talent / 10);
        $amenityFactor = max(0.5, $amenity / 100);

        return round($base * $ageFactor * $talentFactor * $amenityFactor, 2);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('type');
        $validator->allowEmptyString('name')->maxLength('name', 100);
        $validator->allowEmptyString('age');
        $validator->allowEmptyString('position');
        $validator->allowEmptyString('foot');
        $validator->allowEmptyString('talent');
        $validator->allowEmptyString('mentality');
        $validator->allowEmptyString('coin_price');
        $validator->allowEmptyString('diamond_price');
        $validator->allowEmptyString('pspeed');
        $validator->allowEmptyString('pacc');
        $validator->allowEmptyString('speed');
        $validator->allowEmptyString('power');
        $validator->allowEmptyString('accuracy');
        $validator->allowEmptyString('dexterity');
        $validator->allowEmptyString('placekick');
        $validator->allowEmptyString('tackling');
        $validator->allowEmptyString('curve');
        $validator->allowEmptyString('balance');
        $validator->allowEmptyString('amenity');
        $validator->allowEmptyString('control');
        $validator->allowEmptyString('marking');
        $validator->allowEmptyString('playmaking');
        $validator->allowEmptyString('gktake');
        $validator->allowEmptyString('gkreflex');
        $validator->allowEmptyString('gkhandle');
        $validator->allowEmptyString('gkthrow');
        $validator->allowEmptyString('teamwork');
        $validator->allowEmptyString('confidence');
        $validator->allowEmptyString('wfaccuracy');
        $validator->allowEmptyString('wfusage');
        $validator->allowEmptyString('stamina');
        $validator->allowEmptyString('potential');
        $validator->allowEmptyString('salary');
        $validator->allowEmptyString('division');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
