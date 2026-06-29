<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\DynamicLogoService;
use Cake\Event\EventInterface;

class TeamLogosController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated([
            'publicTeamLogoLayout',
            'loadTeamLogo',
            'saveTeamLogo',
        ]);
    }

    private function requireUserId(): ?int
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            return null;
        }
        return (int)$identity->get('id');
    }

    public function loadTeamLogoLayout()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            $this->disableAutoRender();
            DynamicLogoService::echoJson(DynamicLogoService::fail('please login'));
            return;
        }

        $teamLogo = $this->fetchTable('TeamLogos')->getLayoutByUserId($userId);
        if (!$teamLogo || empty($teamLogo['Teamlogo']['layout_data'])) {
            $this->disableAutoRender();
            DynamicLogoService::echoJson(DynamicLogoService::error('Logo not found.'));
            return;
        }

        $row = $teamLogo['Teamlogo'];
        $this->disableAutoRender();
        DynamicLogoService::echoJson(DynamicLogoService::success([
            'user_id'        => (int)$row['user_id'],
            'layout_data'    => DynamicLogoService::layoutDataForApi((string)$row['layout_data'], 'team_logo'),
            'layout_version' => (int)$row['layout_version'],
            'updated_at'     => (int)$row['updated_at'],
        ]));
    }

    public function saveTeamLogoLayout()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            $this->disableAutoRender();
            DynamicLogoService::echoJson(DynamicLogoService::fail('please login'));
            return;
        }

        $layoutData = (string)$this->request->getData('layoutData', '');
        $validationError = DynamicLogoService::validateLayoutData($layoutData, 'team_logo');
        if ($validationError !== null) {
            $this->disableAutoRender();
            DynamicLogoService::echoJson(DynamicLogoService::fail($validationError));
            return;
        }

        if (!$this->fetchTable('TeamLogos')->saveLayout($userId, $layoutData)) {
            $this->disableAutoRender();
            DynamicLogoService::echoJson(DynamicLogoService::fail('Logo save failed.'));
            return;
        }

        $this->disableAutoRender();
        DynamicLogoService::echoJson(DynamicLogoService::success([
            'user_id'        => $userId,
            'layout_version' => DynamicLogoService::LAYOUT_VERSION,
            'updated_at'     => time(),
        ]));
    }

    public function publicTeamLogoLayout()
    {
        $userId = (int)$this->request->getData('userId');
        if ($userId <= 0) {
            $this->disableAutoRender();
            DynamicLogoService::echoJson(DynamicLogoService::fail('Invalid user id.'));
            return;
        }

        $teamLogo = $this->fetchTable('TeamLogos')->getLayoutByUserId($userId);
        if (!$teamLogo || empty($teamLogo['Teamlogo']['layout_data'])) {
            $this->disableAutoRender();
            DynamicLogoService::echoJson(DynamicLogoService::error('Logo not found.'));
            return;
        }

        $row = $teamLogo['Teamlogo'];
        $this->disableAutoRender();
        DynamicLogoService::echoJson(DynamicLogoService::success([
            'user_id'        => (int)$row['user_id'],
            'layout_data'    => DynamicLogoService::layoutDataForApi((string)$row['layout_data'], 'team_logo'),
            'layout_version' => (int)$row['layout_version'],
            'updated_at'     => (int)$row['updated_at'],
        ]));
    }

    public function loadTeamLogo()
    {
        return $this->loadTeamLogoLayout();
    }

    public function saveTeamLogo()
    {
        return $this->saveTeamLogoLayout();
    }
}
