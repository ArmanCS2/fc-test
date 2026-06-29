<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;

class PlayersController extends AppController
{
    use AdminWebTrait;

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        if ((string)$this->request->getParam('action') === 'index') {
            $this->viewBuilder()->setLayout('admin');
        }
    }

    public function index()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $query = $this->fetchTable('Players')->find()
            ->select(['id', 'name']);
        $this->paginate = ['limit' => 20, 'order' => ['Players.id' => 'DESC']];
        $rows = $this->paginate($query);
        $this->set('players', $this->wrapLegacyRows($rows, 'Player'));
    }

    public function view(?int $id = null)
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $row = $this->fetchTable('Players')->find()
            ->where(['id' => (int)$id])
            ->enableHydration(false)
            ->first();
        if (!$row) {
            throw new NotFoundException('Invalid player');
        }
        $this->set('player', $this->wrapLegacyRow($row, 'Player'));
    }

    public function auctionPlayerCreator()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $season = (int)($this->fetchTable('Settings')->getSetting('season') ?? 0);
        $divisions = $this->fetchTable('Leagues')->find()
            ->select(['division'])
            ->where(['season' => $season])
            ->group(['division'])
            ->enableHydration(false)
            ->all()
            ->extract('division')
            ->toList();

        if ($divisions === []) {
            $divisions = [13];
        }

        $playersTable = $this->fetchTable('Players');
        $weights = ['GK' => 10, 'DEF' => 25, 'MID' => 50, 'ATT' => 15];

        for ($i = 0; $i < 100; $i++) {
            foreach ($divisions as $division) {
                $position = $this->randomWeightedPosition($weights);
                $playersTable->playerCreator($position, (int)$division);
            }
        }

        $this->response = $this->response
            ->withType('text/plain')
            ->withStringBody('done');
        $this->autoRender = false;
    }

    private function randomWeightedPosition(array $weights): string
    {
        $sum = array_sum($weights);
        $rand = rand(1, max(1, $sum));
        $cursor = 0;
        foreach ($weights as $position => $weight) {
            $cursor += (int)$weight;
            if ($rand <= $cursor) {
                return $position;
            }
        }

        return 'MID';
    }
}