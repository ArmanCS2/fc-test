<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

trait AdminWebTrait
{
    protected function adminRoleName(int $groupId): ?string
    {
        if ($groupId < 1) {
            return null;
        }
        $row = $this->fetchTable('Groups')->find()
            ->select(['name'])
            ->where(['id' => $groupId])
            ->enableHydration(false)
            ->first();

        return $row ? (string)$row['name'] : null;
    }

    protected function requireAdminStaff(): bool
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return false;
        }
        $groupId = (int)$identity->get('group_id');
        if ($groupId < 1 || $groupId > 4) {
            $this->jsonFail('Access denied');
            return false;
        }

        return true;
    }

    protected function requireAdminSuperadmin(): bool
    {
        if (!$this->requireAdminStaff()) {
            return false;
        }
        $identity = $this->Authentication->getIdentity();
        if ((int)$identity->get('group_id') !== 1) {
            $this->jsonFail('Access denied');
            return false;
        }

        return true;
    }

  /**
   * @return bool|Response
   */
    protected function setupAdminWeb(bool $superadminOnly = false)
    {
        $this->viewBuilder()->setLayout('admin');
        $this->loadComponent('Flash');

        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            return $this->redirect('/');
        }

        $groupId = (int)$identity->get('group_id');
        if ($groupId < 1 || $groupId > 4) {
            $this->response = $this->response->withStatus(403)->withStringBody('Access denied');
            $this->autoRender = false;

            return false;
        }

        if ($superadminOnly && $groupId !== 1) {
            $this->response = $this->response->withStatus(403)->withStringBody('Access denied');
            $this->autoRender = false;

            return false;
        }

        $this->set('adminRole', $this->adminRoleName($groupId));

        return true;
    }

    protected function wrapLegacyRows(iterable $rows, string $modelName): array
    {
        $out = [];
        foreach ($rows as $row) {
            $data = is_array($row) ? $row : $row->toArray();
            $out[] = [$modelName => $data];
        }

        return $out;
    }

    protected function wrapLegacyRow(?array $row, string $modelName): ?array
    {
        if ($row === null) {
            return null;
        }

        return [$modelName => $row];
    }
}
