<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;

class EventAnimPlayersController extends AppController
{
    use AdminWebTrait;

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->viewBuilder()->setLayout('admin');
        $this->Authentication->allowUnauthenticated(['getAllEventanimplayers']);
    }

    public function index()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $query = $this->fetchTable('EventAnimPlayers')->find();
        $this->paginate = ['limit' => 20, 'order' => ['EventAnimPlayers.id' => 'DESC']];
        $rows = $this->paginate($query);
        $this->set('eventanimplayers', $this->wrapLegacyRows($rows, 'Eventanimplayer'));
    }

    public function getAllEventanimplayers()
    {
        $this->autoRender = false;
        $rows = $this->fetchTable('EventAnimPlayers')->find()
            ->enableHydration(false)
            ->all()
            ->toList();
        $this->rawBody((string)json_encode($rows), 'application/json');
    }

    public function view(?int $id = null)
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $row = $this->fetchTable('EventAnimPlayers')->find()
            ->where(['id' => (int)$id])
            ->enableHydration(false)
            ->first();
        if (!$row) {
            throw new NotFoundException('Invalid eventanimplayer');
        }
        $this->set('eventanimplayer', $this->wrapLegacyRow($row, 'Eventanimplayer'));
    }

    public function add()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $table = $this->fetchTable('EventAnimPlayers');
        $entity = $table->newEmptyEntity();

        if ($this->request->is('post')) {
            $entity = $table->patchEntity($entity, $this->request->getData());
            if ($table->save($entity)) {
                $this->Flash->success('The eventanimplayer has been saved.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('The eventanimplayer could not be saved. Please, try again.');
        }
    }

    public function edit(?int $id = null)
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $table = $this->fetchTable('EventAnimPlayers');
        $entity = $table->get((int)$id);

        if ($this->request->is(['post', 'put', 'patch'])) {
            $entity = $table->patchEntity($entity, $this->request->getData());
            if ($table->save($entity)) {
                $this->Flash->success('The eventanimplayer has been saved.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('The eventanimplayer could not be saved. Please, try again.');
        }

        $this->set('eventanimplayer', $this->wrapLegacyRow($entity->toArray(), 'Eventanimplayer'));
        $this->request = $this->request->withParsedBody(array_merge(
            $this->request->getData(),
            ['Eventanimplayer' => $entity->toArray()]
        ));
    }

    public function delete(?int $id = null)
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $this->request->allowMethod(['post', 'delete']);
        $table = $this->fetchTable('EventAnimPlayers');
        $entity = $table->get((int)$id);
        if ($table->delete($entity)) {
            $this->Flash->success('The eventanimplayer has been deleted.');
        } else {
            $this->Flash->error('The eventanimplayer could not be deleted. Please, try again.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
