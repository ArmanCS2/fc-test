<?php
declare(strict_types=1);

namespace App\Controller;

class UserTasksController extends AppController
{
    public function getActiveTasks()
    {
        if (!$this->request->is('post')) {
            $this->jsonFail('');
            return;
        }

        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->response = $this->response
                ->withType('application/json')
                ->withStringBody('[]');
            $this->autoRender = false;
            return;
        }

        $tasks = $this->tasksOfUser ?? $this->fetchTable('UserTasks')->getActiveTaskOfUser((int)$identity->get('id'));
        $this->response = $this->response
            ->withType('application/json')
            ->withStringBody((string)json_encode($tasks));
        $this->autoRender = false;
    }
}
