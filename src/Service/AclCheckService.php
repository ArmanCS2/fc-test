<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Log\Log;
use Cake\ORM\TableRegistry;
use Cake\Utility\Inflector;

/**
 * Read-only ACL check against legacy acos / aros / aros_acos tables (Cake2 DbAcl).
 */
class AclCheckService
{
  private const PERM_KEYS = ['_create', '_read', '_update', '_delete'];

    public function canAccess(int $groupId, string $controller, string $action, ?string $plugin = null): bool
    {
        if ($groupId === 1) {
            return true;
        }

        $acoPath = $this->buildAcoPath($controller, $action, $plugin);
        $aroId = $this->findGroupAroId($groupId);
        if ($aroId === null) {
            Log::warning("ACL: no ARO for group_id={$groupId}");

            return false;
        }

        $acoIds = $this->resolveAcoIdsForPath($acoPath);
        if ($acoIds === []) {
            Log::debug("ACL: no ACO path for {$acoPath}, allowing (sync aco tree to tighten)");

            return true;
        }

        return $this->checkPermissions($aroId, $acoIds);
    }

    public function buildAcoPath(string $controller, string $action, ?string $plugin = null): string
    {
        $pluginPrefix = $plugin !== null && $plugin !== ''
            ? Inflector::camelize($plugin) . '/'
            : '';

        return 'controllers/' . $pluginPrefix . Inflector::camelize($controller) . '/' . $action;
    }

    /**
     * @return list<int>
     */
    private function resolveAcoIdsForPath(string $path): array
    {
        $parts = array_values(array_filter(explode('/', $path)));
        if ($parts === []) {
            return [];
        }

        $acos = TableRegistry::getTableLocator()->get('Acos');
        $parentId = null;
        $ids = [];

        foreach ($parts as $alias) {
            $row = $this->findAcoChildByAlias($acos, $alias, $parentId);
            if ($row === null) {
                break;
            }
            $ids[] = (int)$row['id'];
            $parentId = (int)$row['id'];
        }

        return $ids;
    }

    /**
     * @param \App\Model\Table\AcosTable $acos
     * @return array{id: int, alias: string}|null
     */
    private function findAcoChildByAlias($acos, string $alias, ?int $parentId): ?array
    {
        $conditions = [];
        if ($parentId === null) {
            $conditions['OR'] = [
                'parent_id IS' => null,
                'parent_id'    => 0,
            ];
        } else {
            $conditions['parent_id'] = $parentId;
        }

        $rows = $acos->find()
            ->select(['id', 'alias'])
            ->where($conditions)
            ->enableHydration(false)
            ->all();

        foreach ($rows as $row) {
            if (strcasecmp((string)$row['alias'], $alias) === 0) {
                return ['id' => (int)$row['id'], 'alias' => (string)$row['alias']];
            }
        }

        return null;
    }

    private function checkPermissions(int $aroId, array $acoIds): bool
    {
        $table = TableRegistry::getTableLocator()->get('ArosAcos');
        $acos = TableRegistry::getTableLocator()->get('Acos');

        $acoRows = $acos->find()
            ->select(['id', 'lft'])
            ->where(['id IN' => $acoIds])
            ->enableHydration(false)
            ->all()
            ->toList();

        usort($acoRows, static fn(array $a, array $b): int => ($b['lft'] ?? 0) <=> ($a['lft'] ?? 0));
        $orderedIds = array_map(static fn(array $row): int => (int)$row['id'], $acoRows);

        $inherited = [];
        foreach ($orderedIds as $acoId) {
            $perm = $table->find()
                ->where(['aro_id' => $aroId, 'aco_id' => $acoId])
                ->enableHydration(false)
                ->first();

            if (!$perm) {
                continue;
            }

            foreach (self::PERM_KEYS as $key) {
                $value = (int)($perm[$key] ?? 0);
                if ($value === -1 && !isset($inherited[$key])) {
                    return false;
                }
                if ($value === 1) {
                    $inherited[$key] = 1;
                }
            }
        }

        return count($inherited) === count(self::PERM_KEYS);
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
}
