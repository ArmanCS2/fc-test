<?php
declare(strict_types=1);

namespace App\Controller;

class IssueCategoriesController extends AppController
{
    public function showAllCategory()
    {
        $categories = $this->fetchTable('IssueCategories')->getSupportCategories();
        $this->set('response', [
            'status' => 'success',
            'data'   => $categories,
        ]);
    }

    public function adminRoleData()
    {
        if (!$this->requireSuperadmin()) {
            return;
        }

        $data = $this->fetchTable('IssueCategories')->getAdminRoleData();
        $this->set('response', [
            'status' => 'success',
            'data'   => $data,
        ]);
    }

    public function saveAdminRoles()
    {
        if (!$this->requireSuperadmin()) {
            return;
        }

        $rolesById = $this->request->getData('roles');
        if (!is_array($rolesById) || $rolesById === []) {
            $this->jsonFail('Invalid data');
            return;
        }

        $this->fetchTable('IssueCategories')->saveAdminRoles($rolesById);
        $this->set('response', [
            'status'  => 'success',
            'message' => 'Done',
        ]);
    }
}
