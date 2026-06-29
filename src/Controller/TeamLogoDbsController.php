<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\DynamicLogoService;

class TeamLogoDbsController extends AppController
{
    public function saveTeamLogoDbLayout()
    {
        $id = (int)$this->request->getData('id');
        $layoutData = (string)$this->request->getData('layoutData');

        $validationError = DynamicLogoService::validateLayoutData($layoutData, 'team_logo');
        if ($validationError !== null) {
            $this->autoRender = false;
            DynamicLogoService::echoJson(DynamicLogoService::fail($validationError));
            return;
        }

        $saved = $this->fetchTable('TeamLogoDbs')->saveLayout($id, $layoutData);
        $this->autoRender = false;
        if (!$saved) {
            DynamicLogoService::echoJson(DynamicLogoService::fail('Template save failed.'));
            return;
        }

        DynamicLogoService::echoJson(DynamicLogoService::success($saved));
    }

    public function getTeamLogoDbLayout()
    {
        $id = (int)$this->request->getData('id');
        if ($id <= 0) {
            $this->autoRender = false;
            DynamicLogoService::echoJson(DynamicLogoService::fail('Invalid template id.'));
            return;
        }

        $row = $this->fetchTable('TeamLogoDbs')->getLayout($id);
        $this->autoRender = false;
        if (!$row) {
            DynamicLogoService::echoJson(DynamicLogoService::error('Template not found.'));
            return;
        }

        DynamicLogoService::echoJson(DynamicLogoService::success($row));
    }

    public function saveTeamLogoDb()
    {
        return $this->saveTeamLogoDbLayout();
    }
}
