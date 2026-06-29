<?php
declare(strict_types=1);

namespace App\Policy;

use App\Service\AclCheckService;
use Authorization\IdentityInterface;
use Authorization\Policy\RequestPolicyInterface;
use Cake\Core\Configure;
use Cake\Http\ServerRequest;

/**
 * Cake5 Authorization — delegates to legacy DB ACL (acos/aros).
 */
class AclRequestPolicy implements RequestPolicyInterface
{
    public function canAccess(?IdentityInterface $identity, ServerRequest $request): bool
    {
        $controller = (string)$request->getParam('controller');
        $action = (string)$request->getParam('action');
        if ($controller === '' || $action === '') {
            return true;
        }

        if ($this->isPublicRoute($controller, $action)) {
            return true;
        }

        if ($identity === null) {
            return true;
        }

        $groupId = (int)$identity->get('group_id');
        $plugin = $request->getParam('plugin');
        $pluginName = is_string($plugin) ? $plugin : null;

        return (new AclCheckService())->canAccess($groupId, $controller, $action, $pluginName);
    }

    private function isPublicRoute(string $controller, string $action): bool
    {
        /** @var list<string> $routes */
        $routes = Configure::read('Authorization.publicRoutes') ?? [];

        return in_array($controller . '.' . $action, $routes, true);
    }
}
