<?php
declare(strict_types=1);

namespace App\Controller;

class SettingsController extends AppController
{
    public function getSetting()
    {
        $title = (string)$this->request->getData('title');
        $value = $this->fetchTable('Settings')->getSetting($title);

        $this->set('response', [
            'status'  => 'success',
            'data'    => ['value' => $value],
            'message' => 'Done',
        ]);
    }
}
