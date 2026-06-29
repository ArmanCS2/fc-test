<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class QuestsController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['getAllTutorial']);
    }

    private function requireUserId(): ?int
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }

        return (int)$identity->get('id');
    }

    public function getAllTutorial()
    {
        $quests = $this->fetchTable('Quests')->getAllTutorialQuest();
        $this->set('response', [
            'status'  => 'success',
            'data'    => $quests,
            'message' => 'Done',
        ]);
    }

    public function getDescriptions()
    {
        if (!$this->request->is('post')) {
            $this->jsonFail('');
            return;
        }

        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $questId = (int)$this->request->getData('questid');
        $questsTable = $this->fetchTable('Quests');
        if (!$questsTable->validateQuestState($questId, $userId)) {
            $this->jsonFail('');
            return;
        }

        $userTasks = $this->fetchTable('UserTasks');
        $quest = $userTasks->getQuestForUser($questId, $userId);
        if (!$quest) {
            $this->jsonFail('');
            return;
        }

        if ((int)($quest['Usertask'][0]['state'] ?? 0) < 1) {
            $questsTable->setQuestState($questId, $userId, 1);
            $quest = $userTasks->getQuestForUser($questId, $userId);
            if (!$quest) {
                $this->jsonFail('');
                return;
            }
        }

        $qState = -1;
        foreach ($quest['Usertask'] as $key => $usertask) {
            if ($qState === -1 || $qState === 3) {
                $qState = (int)($usertask['state'] ?? 0);
            }
            $quest['Questtask'][$key]['state'] = $usertask['state'];
        }
        $quest['Quest']['state'] = $qState;

        if ($qState === 3 && !empty($quest['Quest']['description_passed'])) {
            $quest['Quest']['description'] = $quest['Quest']['description_passed'];
        }

        $this->set('response', $quest);
    }

    public function viewQuest()
    {
        if (!$this->request->is('post')) {
            $this->jsonFail('');
            return;
        }

        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $questId = (int)$this->request->getData('questid');
        $userTasks = $this->fetchTable('UserTasks');
        $quest = $userTasks->getQuestForUser($questId, $userId);
        if (!$quest) {
            $this->jsonFail('');
            return;
        }

        if ((int)($quest['Quest']['state'] ?? 0) > 0) {
            $this->jsonFail('already seen this quest.');
            return;
        }

        $this->fetchTable('Quests')->changeQuestState($userId, $quest, 1);
        $this->jsonSuccess();
    }

    public function acceptQuest()
    {
        if (!$this->request->is('post')) {
            $this->jsonFail('');
            return;
        }

        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $questId = (int)$this->request->getData('questid');
        $userTasks = $this->fetchTable('UserTasks');
        $quest = $userTasks->getQuestForUser($questId, $userId);
        if (!$quest) {
            $this->jsonFail('');
            return;
        }

        if ((int)($quest['Quest']['state'] ?? 0) > 1) {
            $this->jsonFail('already accepted this quest.');
            return;
        }

        $this->fetchTable('Quests')->changeQuestState($userId, $quest, 2);
        $this->jsonSuccess();
    }

    public function cancelTutorial()
    {
        if (!$this->request->is('post')) {
            $this->set('response', 'invalid');
            return;
        }

        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $userTasks = $this->fetchTable('UserTasks');
        $assigned = $userTasks->getTasksOfUserInState($userId, 0);
        $viewed = $userTasks->getTasksOfUserInState($userId, 1);
        $accepted = $userTasks->getTasksOfUserInState($userId, 2);

        $needle = 0;
        if ($accepted !== []) {
            $needle = (int)$accepted[0]['Quest']['id'];
        } elseif ($viewed !== []) {
            $needle = (int)$viewed[0]['Quest']['id'];
        } elseif ($assigned !== []) {
            $needle = (int)$assigned[0]['Quest']['id'];
        }

        if ($needle > 7) {
            $questsTable = $this->fetchTable('Quests');
            while ($needle && $needle !== 15) {
                $needle = $questsTable->abortQuest($userId, $needle);
            }
            $this->set('response', [
                'status'  => 'success',
                'data'    => null,
                'message' => 'Done',
            ]);
            return;
        }

        $this->set('response', 'invalid');
    }

    public function abortQuest()
    {
        if (!$this->request->is('post')) {
            $this->jsonFail('');
            return;
        }

        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $questId = (int)$this->request->getData('questid');
        $userTasks = $this->fetchTable('UserTasks');
        $quest = $userTasks->getQuestForUser($questId, $userId);
        if (!$quest) {
            $this->jsonFail('');
            return;
        }

        if ((int)($quest['Quest']['state'] ?? 0) <= 1) {
            $this->jsonFail('you cant abort after accepting quest.');
            return;
        }

        $this->fetchTable('Quests')->changeQuestState($userId, $quest, 4);
        $this->jsonSuccess();
    }

    public function getReward()
    {
        if (!$this->request->is('post')) {
            $this->jsonFail('');
            return;
        }

        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $questId = (int)$this->request->getData('questid');
        $userTasks = $this->fetchTable('UserTasks');
        $quest = $userTasks->getQuestForUser($questId, $userId);
        if (!$quest) {
            $this->jsonFail('');
            return;
        }

        if ((int)($quest['Quest']['state'] ?? 0) !== 3) {
            $this->jsonFail('quest not yet finished.');
            return;
        }

        $this->fetchTable('Quests')->changeQuestState($userId, $quest, 5);
        $this->set('response', [
            'status'  => 'success',
            'data'    => null,
            'message' => 'Done',
            'tasks'   => $userTasks->getActiveTaskOfUser($userId, 0, 1),
        ]);
    }
}
