<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Service\LocaleService;
use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class UserSponsorsTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_sponsors');
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
        $this->belongsTo('Sponsors', ['foreignKey' => 'sponsor_id']);
    }

    public function getContract(int $userId): ?array
    {
        $row = $this->find()
            ->where(['user_id' => $userId])
            ->contain(['Sponsors'])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return null;
        }

        $sponsor = $row['sponsor'] ?? null;
        unset($row['sponsor']);

        return [
            'Usersponsor' => $row,
            'Sponsor'     => $sponsor,
        ];
    }

    public function giveSponsorReward(): int
    {
        $now = time();
        $rows = $this->find()
            ->select(['user_id'])
            ->where([
                'sponsor_id IN' => [1, 4],
                'expiretime >=' => $now,
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return 0;
        }

        $usersTable = $this->fetchTable('Users');
        $conn = $this->getConnection();
        $conn->begin();

        try {
            foreach ($rows as $row) {
                $userId = (int)$row['user_id'];
                $description = LocaleService::withUserLanguage($userId, function () {
                    return __('daily sponsor reward');
                });
                $usersTable->updateUserInfo([
                    'user_id'     => $userId,
                    'diamond'     => 1,
                    'service'     => 'sponsor_reward',
                    'description' => $description,
                ]);
            }
            $conn->commit();

            return count($rows);
        } catch (\Throwable $e) {
            $conn->rollback();
            return 0;
        }
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('sponsor_id');
        $validator->allowEmptyString('expiretime');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['sponsor_id'], 'Sponsors'), [
            'errorField' => 'sponsor_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
