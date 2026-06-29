<?php
declare(strict_types=1);

namespace App\Controller;

class QuestTasksController extends AppController
{
    use AdminWebTrait;

    public function index(): void
    {
    }

    public function adminGetRecords()
    {
        if (!$this->requireAdminStaff()) {
            return;
        }

        $rows = $this->fetchTable('QuestTasks')->find()
            ->enableHydration(false)
            ->all()
            ->toList();
        $this->set('response', $this->wrapLegacyRows($rows, 'Questtask'));
    }

    public function adminEditRecord()
    {
        if (!$this->requireAdminStaff()) {
            return;
        }

        $table = $this->fetchTable('QuestTasks');
        $data = $this->request->getData();
        if (!empty($data['Questtask']) && is_array($data['Questtask'])) {
            $data = $data['Questtask'];
        }

        $entity = !empty($data['id'])
            ? $table->get((int)$data['id'])
            : $table->newEmptyEntity();
        $entity = $table->patchEntity($entity, $data);
        $saved = (bool)$table->save($entity);
        $this->set('response', $saved ? $this->wrapLegacyRow($entity->toArray(), 'Questtask') : false);
    }
}
