<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\CrossPromotionService;
use Cake\Event\EventInterface;

class CrossPromotionTrackersController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['crossPromotion']);
    }

    public function crossPromotion()
    {
        $packageName = (string)$this->request->getData('packageName');
        $data        = (new CrossPromotionService())->pickForPackage($packageName);
        $this->jsonSuccess($data);
    }
}
