<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;

class EventPlayersController extends AppController
{
    use AdminWebTrait;

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->viewBuilder()->setLayout('admin');
        $this->Authentication->allowUnauthenticated([]);
    }

    public function index()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $query = $this->fetchTable('EventPlayers')->find();
        $this->paginate = ['limit' => 20, 'order' => ['EventPlayers.id' => 'DESC']];
        $rows = $this->paginate($query);
        $this->set('eventplayers', $this->wrapLegacyRows($rows, 'Eventplayer'));
    }

    public function view(?int $id = null)
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $row = $this->fetchTable('EventPlayers')->find()
            ->where(['id' => (int)$id])
            ->enableHydration(false)
            ->first();
        if (!$row) {
            throw new NotFoundException('Invalid eventplayer');
        }
        $this->set('eventplayer', $this->wrapLegacyRow($row, 'Eventplayer'));
    }

    public function add()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $table = $this->fetchTable('EventPlayers');
        $entity = $table->newEmptyEntity();

        if ($this->request->is('post')) {
            $entity = $table->patchEntity($entity, $this->request->getData());
            if ($table->save($entity)) {
                $this->Flash->success('The eventplayer has been saved.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('The eventplayer could not be saved. Please, try again.');
        }

        $events = $this->fetchTable('Events')->find('list', keyField: 'id', valueField: 'name')->toArray();
        $eventanimplayers = $this->fetchTable('EventAnimPlayers')->find('list', keyField: 'id', valueField: 'id')->toArray();
        $this->set(compact('events', 'eventanimplayers'));
    }

    public function edit(?int $id = null)
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $table = $this->fetchTable('EventPlayers');
        $entity = $table->get((int)$id);

        if ($this->request->is(['post', 'put', 'patch'])) {
            $entity = $table->patchEntity($entity, $this->request->getData());
            if ($table->save($entity)) {
                $this->Flash->success('The eventplayer has been saved.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('The eventplayer could not be saved. Please, try again.');
        }

        $events = $this->fetchTable('Events')->find('list', keyField: 'id', valueField: 'name')->toArray();
        $eventanimplayers = $this->fetchTable('EventAnimPlayers')->find('list', keyField: 'id', valueField: 'id')->toArray();
        $this->set(compact('events', 'eventanimplayers'));
        $this->set('eventplayer', $this->wrapLegacyRow($entity->toArray(), 'Eventplayer'));
        $this->request = $this->request->withParsedBody(array_merge(
            $this->request->getData(),
            ['Eventplayer' => $entity->toArray()]
        ));
    }

    public function delete(?int $id = null)
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $this->request->allowMethod(['post', 'delete']);
        $table = $this->fetchTable('EventPlayers');
        $entity = $table->get((int)$id);
        if ($table->delete($entity)) {
            $this->Flash->success('The eventplayer has been deleted.');
        } else {
            $this->Flash->error('The eventplayer could not be deleted. Please, try again.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
