<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class IssueCategoriesTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('issue_categories');
    }

    public function getSupportCategories(): array
    {
        $rows = $this->find()
            ->orderAsc('IssueCategories.id')
            ->enableHydration(false)
            ->all()
            ->toList();

        unset($rows[5]);

        return array_values($rows);
    }

    public function getAdminRoleData(): array
    {
        $categories = $this->find()
            ->select(['id', 'name', 'user_role'])
            ->orderAsc('IssueCategories.id')
            ->enableHydration(false)
            ->all()
            ->toList();

        $roles = $this->fetchTable('Groups')->find()
            ->select(['id', 'name'])
            ->where(['Groups.id NOT IN' => [5, 6]])
            ->orderAsc('Groups.id')
            ->enableHydration(false)
            ->all()
            ->toList();

        return [
            'categories' => $categories,
            'roles'      => $roles,
        ];
    }

    public function saveAdminRoles(array $rolesById): bool
    {
        if ($rolesById === []) {
            return false;
        }

        $allowedRoles = $this->fetchTable('Groups')->find('list', [
            'keyField'   => 'id',
            'valueField' => 'name',
        ])
            ->where(['Groups.id NOT IN' => [5, 6]])
            ->toArray();

        $allowedNames = array_values($allowedRoles);

        foreach ($rolesById as $id => $roleString) {
            $categoryId = (int)$id;
            if (!$this->exists(['id' => $categoryId])) {
                continue;
            }
            $picked = array_filter(array_map('trim', explode(',', (string)$roleString)));
            $picked = array_values(array_intersect($picked, $allowedNames));
            $this->updateAll(
                ['user_role' => implode(',', $picked)],
                ['id' => $categoryId]
            );
        }

        return true;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('name')->maxLength('name', 50);
        $validator->allowEmptyString('user_role')->maxLength('user_role', 100);

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
