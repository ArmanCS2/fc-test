<?php
declare(strict_types=1);

namespace App\Controller;

class IssueTracksController extends AppController
{
    public function saveReply()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $issueId = (int)$this->request->getData('issueId');
        $content = (string)$this->request->getData('replycontent');
        $state = (int)$this->request->getData('state');

        $this->fetchTable('IssueTracks')->saveReply(
            (int)$identity->get('id'),
            $issueId,
            $content,
            $state
        );

        $this->set('response', [
            'status' => 'success',
            'data'   => null,
        ]);
    }
}
