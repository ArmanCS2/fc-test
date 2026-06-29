<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use App\Service\DynamicLogoService;

class TeamLogosTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('team_logos');
        $this->setPrimaryKey('user_id');
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
    }

    public function getLayoutByUserId(int $userId): ?array
    {
        $row = $this->find()
            ->select(['user_id', 'layout_data', 'data', 'layout_version', 'updated_at'])
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return null;
        }

        if (empty($row['layout_data']) && !empty($row['data'])) {
            $row['layout_data'] = $row['data'];
        }
        $row['layout_version'] = (int)($row['layout_version'] ?? DynamicLogoService::LAYOUT_VERSION);
        $row['updated_at'] = (int)($row['updated_at'] ?? 0);

        return ['Teamlogo' => $row];
    }

    /**
     * @param array<int|string> $userIds
     * @return array<int, array<string, mixed>>
     */
    public function getLayoutsByUserIds(array $userIds): array
    {
        $userIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        if ($userIds === []) {
            return [];
        }

        $rows = $this->find()
            ->select(['user_id', 'layout_data', 'data', 'layout_version', 'updated_at'])
            ->where(['user_id IN' => $userIds])
            ->enableHydration(false)
            ->all()
            ->toList();

        $byUserId = [];
        foreach ($rows as $row) {
            if (empty($row['layout_data']) && !empty($row['data'])) {
                $row['layout_data'] = $row['data'];
            }
            $row['layout_version'] = (int)($row['layout_version'] ?? DynamicLogoService::LAYOUT_VERSION);
            $row['updated_at'] = (int)($row['updated_at'] ?? 0);
            unset($row['data']);
            $byUserId[(int)$row['user_id']] = $row;
        }

        return $byUserId;
    }

    public function saveLayout(int $userId, string $layoutData): bool
    {
        $layoutData = DynamicLogoService::cleanLayoutData($layoutData);
        $now = time();

        $existing = $this->find()->where(['user_id' => $userId])->first();
        if ($existing) {
            $existing->set([
                'layout_data'    => $layoutData,
                'layout_version' => DynamicLogoService::LAYOUT_VERSION,
                'updated_at'     => $now,
            ]);
            return (bool)$this->save($existing);
        }

        return (bool)$this->save($this->newEntity([
            'user_id'        => $userId,
            'layout_data'    => $layoutData,
            'layout_version' => DynamicLogoService::LAYOUT_VERSION,
            'updated_at'     => $now,
        ]));
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('data');
        $validator->allowEmptyString('layout_data');
        $validator->allowEmptyString('layout_version');
        $validator->allowEmptyString('updated_at');
        $validator->allowEmptyString('ismobile');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
