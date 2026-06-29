<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use App\Service\DynamicLogoService;

class TeamLogoDbsTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('team_logo_dbs');
    }

    public function getRandomLogo(): ?string
    {
        $count = $this->find()->where(['layout_data IS NOT' => null])->count();
        if ($count === 0) {
            return null;
        }
        $row = $this->find()
            ->select(['layout_data'])
            ->where(['layout_data IS NOT' => null])
            ->limit(1)
            ->offset(rand(0, $count - 1))
            ->first();

        return $row ? (string)$row->get('layout_data') : null;
    }

    public function saveLayout(int $id, string $layoutData): ?array
    {
        $now = time();
        $layoutData = DynamicLogoService::cleanLayoutData($layoutData);

        if ($id > 0) {
            $this->updateAll(
                [
                    'layout_data'    => $layoutData,
                    'layout_version' => DynamicLogoService::LAYOUT_VERSION,
                    'updated_at'     => $now,
                ],
                ['id' => $id]
            );

            return [
                'id'             => $id,
                'layout_version' => DynamicLogoService::LAYOUT_VERSION,
                'updated_at'     => $now,
            ];
        }

        $entity = $this->newEntity([
            'layout_data'    => $layoutData,
            'layout_version' => DynamicLogoService::LAYOUT_VERSION,
            'updated_at'     => $now,
        ]);
        if (!$this->save($entity)) {
            return null;
        }

        return [
            'id'             => (int)$entity->get('id'),
            'layout_version' => DynamicLogoService::LAYOUT_VERSION,
            'updated_at'     => $now,
        ];
    }

    public function getLayout(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        return $this->find()
            ->select(['id', 'layout_data', 'layout_version', 'updated_at'])
            ->where(['id' => $id])
            ->enableHydration(false)
            ->first() ?: null;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('data');
        $validator->allowEmptyString('layout_data');
        $validator->allowEmptyString('layout_version');
        $validator->allowEmptyString('updated_at');
        $validator->allowEmptyString('ismobile');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
