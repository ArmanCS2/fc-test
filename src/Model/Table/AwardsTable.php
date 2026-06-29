<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class AwardsTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('awards');
        $this->hasMany('AwardGifts', ['foreignKey' => 'award_id']);
    }

    public function getAllAwardsWithState(): array
    {
        $time = time();
        $rows = $this->find()
            ->select(['id', 'starttime', 'endtime', 'name'])
            ->enableHydration(false)
            ->all()
            ->toList();

        $allAwards = [];
        $allAwardsId = [];

        foreach ($rows as $row) {
            $award = $row;
            if ((int)$award['starttime'] > $time) {
                $award['state'] = 0;
                $allAwardsId['notStart'][] = (int)$award['id'];
            } elseif ((int)$award['starttime'] < $time && (int)$award['endtime'] > $time) {
                $award['state'] = 1;
                $allAwardsId['started'][] = (int)$award['id'];
            } elseif ((int)$award['endtime'] < $time) {
                $award['state'] = 2;
                $allAwardsId['finished'][] = (int)$award['id'];
            } else {
                $award['state'] = 0;
            }
            $allAwards[] = ['Award' => $award];
        }

        if (isset($allAwardsId['started'])) {
            $awardId = $allAwardsId['started'][0];
        } elseif (isset($allAwardsId['notStart'])) {
            $awardId = $allAwardsId['notStart'][0];
        } else {
            $awardId = $allAwardsId['finished'][0] ?? 0;
        }

        return [
            'allAwards' => array_map(static fn($row) => $row['Award'], $allAwards),
            'awardId'   => (int)$awardId,
        ];
    }

    public function getAwardById(int $id): array
    {
        $row = $this->find()
            ->where(['Awards.id' => $id])
            ->contain([
                'AwardGifts' => [
                    'Users' => [
                        'UserTrophies',
                        'fields' => ['id', 'teamname', 'hasphoto', 'score'],
                    ],
                ],
            ])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return ['Award' => [], 'Awardgift' => []];
        }

        $award = $row;
        unset($award['award_gifts'], $award['awardgifts']);
        $award['state'] = $this->computeState((int)$award['starttime'], (int)$award['endtime']);

        $gifts = [];
        foreach ($row['award_gifts'] ?? $row['awardgifts'] ?? [] as $gift) {
            $gifts[] = $this->formatAwardGift($gift);
        }

        return [
            'Award'     => $award,
            'Awardgift' => $gifts,
        ];
    }

    private function computeState(int $starttime, int $endtime): int
    {
        $time = time();
        if ($starttime > $time) {
            return 0;
        }
        if ($starttime < $time && $endtime > $time) {
            return 1;
        }
        if ($endtime < $time) {
            return 2;
        }

        return 0;
    }

    private function formatAwardGift(array $gift): array
    {
        $user = $gift['user'] ?? [];
        $trophies = $user['user_trophies'] ?? [];
        unset($user['user_trophies']);
        $user['Usertrophy'] = $this->trophyCounts($trophies);

        $giftOut = $gift;
        unset($giftOut['user']);
        $giftOut['User'] = $user;

        return $giftOut;
    }

    private function trophyCounts(array $trophies): array
    {
        $counts = [
            'league_first_place'       => 0,
            'league_second_place'      => 0,
            'league_third_place'       => 0,
            'league_winner_of_winner'  => 0,
            'league_friendly'          => 0,
            'knockout'                 => 0,
        ];
        foreach ($trophies as $userTrophy) {
            $t = $userTrophy['trophy'] ?? '';
            if (isset($counts[$t])) {
                $counts[$t]++;
            }
        }

        return $counts;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('name')->maxLength('name', 100);
        $validator->allowEmptyString('howtowin');
        $validator->allowEmptyString('banner')->maxLength('banner', 50);
        $validator->allowEmptyString('starttime');
        $validator->allowEmptyString('endtime');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
