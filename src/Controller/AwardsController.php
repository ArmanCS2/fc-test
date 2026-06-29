<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class AwardsController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['index', 'getAward']);
    }

    public function index()
    {
        $awardsTable = $this->fetchTable('Awards');
        $list = $awardsTable->getAllAwardsWithState();
        $awardInfo = $list['awardId'] > 0
            ? $awardsTable->getAwardById($list['awardId'])
            : ['Award' => [], 'Awardgift' => []];

        $this->set('response', [
            'status'  => 'success',
            'data'    => [
                'allAwards' => $list['allAwards'],
                'awardInfo' => $awardInfo,
            ],
            'message' => 'Done',
        ]);
    }

    public function getAward()
    {
        $id = (int)$this->request->getData('id');
        $awardInfo = $this->fetchTable('Awards')->getAwardById($id);

        $this->set('response', [
            'status'  => 'success',
            'data'    => $awardInfo,
            'message' => 'Done',
        ]);
    }
}
