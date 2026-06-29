<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

/**
 * Applies default group ACL rules (Cake2 UsersController::initAcosDB).
 * Requires aco tree synced (root "controllers" node must exist).
 */
class AclInitService
{
    public function applyDefaultRules(): void
    {
        $this->allow(1, 'controllers');

        $this->allow(2, 'controllers');
        foreach ($this->adminDenyPaths() as $path) {
            $this->deny(2, $path);
        }

        $this->allow(3, 'controllers');
        foreach (array_merge($this->adminDenyPaths(), $this->eventDenyPaths()) as $path) {
            $this->deny(3, $path);
        }

        $this->deny(4, 'controllers');
        $this->allow(4, 'controllers/admins/paymentlist');
        $this->allow(4, 'controllers/banks/showPaymentList');
        foreach ($this->eventDenyPaths() as $path) {
            $this->deny(4, $path);
        }

        $this->allow(5, 'controllers');
        $this->deny(5, 'controllers/Admins');
        $this->deny(5, 'controllers/Teamlogodbdbs/saveTeamlogodb');
        $this->deny(5, 'controllers/Playerlogodbs/savePlayerLogo');
        foreach ($this->eventDenyPaths() as $path) {
            $this->deny(5, $path);
        }

        $this->deny(6, 'controllers');
        $this->allow(6, 'controllers/Leaguetables');
        $this->allow(6, 'controllers/users/logout');
        foreach ($this->eventDenyPaths() as $path) {
            $this->deny(6, $path);
        }

        $this->deny(7, 'controllers');
        $this->allow(7, 'controllers/Leaguetables');
        $this->allow(7, 'controllers/Messages');
        $this->allow(7, 'controllers/Issues');
        $this->allow(7, 'controllers/users/logout');
        foreach ($this->eventDenyPaths() as $path) {
            $this->deny(7, $path);
        }
    }

    private function adminDenyPaths(): array
    {
        return [
            'controllers/banks/showPaymentList',
            'controllers/admins/paymentlist',
            'controllers/admins/issueCategorySettings',
            'controllers/issuecategories/adminRoleData',
            'controllers/issuecategories/saveAdminRoles',
        ];
    }

    private function eventDenyPaths(): array
    {
        return [
            'controllers/events',
            'controllers/eventplayers',
            'controllers/eventanimplayers',
            'controllers/eventreports',
        ];
    }

    private function allow(int $groupId, string $acoPath): void
    {
        $this->setPermission($groupId, $acoPath, true);
    }

    private function deny(int $groupId, string $acoPath): void
    {
        $this->setPermission($groupId, $acoPath, false);
    }

    private function setPermission(int $groupId, string $acoPath, bool $allow): void
    {
        $aroId = $this->findGroupAroId($groupId);
        $acoId = $this->findAcoIdByPath($acoPath);
        if ($aroId === null || $acoId === null) {
            return;
        }

        $value = $allow ? '1' : '-1';
        $table = TableRegistry::getTableLocator()->get('ArosAcos');
        $existing = $table->find()
            ->where(['aro_id' => $aroId, 'aco_id' => $acoId])
            ->first();

        if ($existing) {
            $table->updateAll(
                ['_create' => $value, '_read' => $value, '_update' => $value, '_delete' => $value],
                ['id' => $existing->get('id')]
            );
            return;
        }

        $table->save($table->newEntity([
            'aro_id'   => $aroId,
            'aco_id'   => $acoId,
            '_create'  => $value,
            '_read'    => $value,
            '_update'  => $value,
            '_delete'  => $value,
        ]));
    }

    private function findGroupAroId(int $groupId): ?int
    {
        $aros = TableRegistry::getTableLocator()->get('Aros');
        foreach (['Group', 'Groups'] as $model) {
            $row = $aros->find()
                ->select(['id'])
                ->where(['model' => $model, 'foreign_key' => $groupId])
                ->enableHydration(false)
                ->first();
            if ($row) {
                return (int)$row['id'];
            }
        }

        return null;
    }

    private function findAcoIdByPath(string $path): ?int
    {
        $parts = array_values(array_filter(explode('/', $path)));
        if ($parts === []) {
            return null;
        }

        $acos = TableRegistry::getTableLocator()->get('Acos');
        $parentId = null;
        foreach ($parts as $alias) {
            $conditions = ['alias' => $alias];
            if ($parentId === null) {
                $conditions['OR'] = [
                    'parent_id IS' => null,
                    'parent_id'    => 0,
                ];
            } else {
                $conditions['parent_id'] = $parentId;
            }

            $row = $acos->find()
                ->select(['id'])
                ->where($conditions)
                ->enableHydration(false)
                ->first();
            if (!$row) {
                return null;
            }
            $parentId = (int)$row['id'];
        }

        return $parentId;
    }
}
