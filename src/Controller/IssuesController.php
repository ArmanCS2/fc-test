<?php
declare(strict_types=1);

namespace App\Controller;

class IssuesController extends AppController
{
    private function requireAuth(): ?array
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        return ['userId' => $userId, 'userInfo' => $userInfo];
    }

    private function userRole(int $groupId): string
    {
        $group = $this->fetchTable('Groups')->find()
            ->select(['name'])
            ->where(['id' => $groupId])
            ->enableHydration(false)
            ->first();

        return (string)($group['name'] ?? '');
    }

    public function getIssueList()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $issues = $this->fetchTable('Issues')->getIssueListForUser($auth['userId']);
        $this->set('response', [
            'status' => 'success',
            'data'   => $issues ?: null,
            'message'=> $issues ? null : 'There is no issue for this user.',
        ]);
    }

    public function getAllIssues()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $role = $this->userRole((int)($auth['userInfo']['group_id'] ?? 0));
        $issues = $this->fetchTable('Issues')->getAllIssuesForRole($role);

        if ($issues === []) {
            $this->jsonFail('There is no issue for this role.');
            return;
        }

        $this->set('response', ['status' => 'success', 'data' => $issues]);
    }

    public function submitNewIssueByUser()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $id = $this->fetchTable('Issues')->submitNewIssueByUser(
            $auth['userId'],
            (string)($auth['userInfo']['teamname'] ?? ''),
            trim((string)$this->request->getData('subject')),
            (string)$this->request->getData('explaination'),
            (int)$this->request->getData('issuecategoryid')
        );

        if ($id) {
            $this->jsonSuccess($id);
            return;
        }

        $this->jsonFail('fail');
    }

    public function changeTicketStatus()
    {
        $this->requireAuth();
        $this->fetchTable('Issues')->changeTicketStatus(
            (string)$this->request->getData('issueId'),
            (string)$this->request->getData('priority'),
            (string)$this->request->getData('state')
        );
        $this->set('response', ['status' => 'success', 'data' => null]);
    }

    public function submitRequest()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $id = $this->fetchTable('Issues')->submitAdminChangeRequest(
            $auth['userId'],
            $this->request->getData()
        );

        if ($id) {
            $this->jsonSuccess($id);
            return;
        }

        $this->jsonFail('fail');
    }

    public function submitNewIssue()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $id = $this->fetchTable('Issues')->submitAdminNewIssue(
            $auth['userId'],
            $this->request->getData()
        );

        if ($id) {
            $this->jsonSuccess($id);
            return;
        }

        $this->jsonFail('fail');
    }

    public function getIssue()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $issueId = (int)$this->request->getData('issueId');
        $data = $this->fetchTable('Issues')->getIssueDetail($issueId);

        $this->set('response', ['status' => 'success', 'data' => $data]);
    }
}
