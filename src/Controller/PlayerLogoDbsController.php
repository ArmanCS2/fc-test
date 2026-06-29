<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\DynamicLogoService;

class PlayerLogoDbsController extends AppController
{
    public function savePlayerLogoDbLayout()
    {
        $id = (int)$this->request->getData('id');
        $layoutData = (string)$this->request->getData('layoutData');

        $validationError = DynamicLogoService::validateLayoutData($layoutData, 'player_face');
        if ($validationError !== null) {
            $this->autoRender = false;
            DynamicLogoService::echoJson(DynamicLogoService::fail($validationError));
            return;
        }

        $saved = $this->fetchTable('PlayerLogoDbs')->saveLayout($id, $layoutData);
        $this->autoRender = false;
        if (!$saved) {
            DynamicLogoService::echoJson(DynamicLogoService::fail('Template save failed.'));
            return;
        }

        DynamicLogoService::echoJson(DynamicLogoService::success($saved));
    }

    public function getPlayerLogoDbLayout()
    {
        $id = (int)$this->request->getData('id');
        $row = $this->fetchTable('PlayerLogoDbs')->getLayout($id);
        $this->autoRender = false;
        if (!$row) {
            DynamicLogoService::echoJson(DynamicLogoService::error('Template not found.'));
            return;
        }

        DynamicLogoService::echoJson(DynamicLogoService::success($row));
    }

    public function savePlayerLogo()
    {
        return $this->savePlayerLogoDbLayout();
    }
}
