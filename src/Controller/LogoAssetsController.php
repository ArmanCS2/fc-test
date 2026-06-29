<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\DynamicLogoService;
use App\Service\LogoAssetCatalogService;
use Cake\Event\EventInterface;

class LogoAssetsController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['catalog']);
    }

    public function catalog()
    {
        $platform = (string)($this->request->getQuery('platform') ?? $this->request->getData('platform') ?? 'android');
        $data = LogoAssetCatalogService::buildCatalog($platform);

        $this->autoRender = false;
        DynamicLogoService::echoJson(DynamicLogoService::success($data));
    }
}
