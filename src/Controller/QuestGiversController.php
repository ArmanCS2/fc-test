<?php
declare(strict_types=1);

namespace App\Controller;

class QuestGiversController extends AppController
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

        $rows = $this->fetchTable('QuestGivers')->find()
            ->enableHydration(false)
            ->all()
            ->toList();
        $this->set('response', $this->wrapLegacyRows($rows, 'Questgiver'));
    }

    public function adminEditRecord()
    {
        if (!$this->requireAdminStaff()) {
            return;
        }

        $table = $this->fetchTable('QuestGivers');
        $data = $this->request->getData();
        if (!empty($data['Questgiver']) && is_array($data['Questgiver'])) {
            $data = $data['Questgiver'];
        }

        $entity = !empty($data['id'])
            ? $table->get((int)$data['id'])
            : $table->newEmptyEntity();
        $entity = $table->patchEntity($entity, $data);
        $saved = (bool)$table->save($entity);
        $this->set('response', $saved ? $this->wrapLegacyRow($entity->toArray(), 'Questgiver') : false);
    }
}
