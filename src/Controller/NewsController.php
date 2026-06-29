<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class NewsController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['getNews']);
    }

    public function getNews()
    {
        $storename = (string)$this->request->getData('storename');
        $version = (string)$this->request->getData('version');
        $news = $this->fetchTable('News')->findForStore($storename, $version);

        $this->rawBody((string)json_encode([
            'status' => 'success',
            'data'   => $news,
        ], JSON_UNESCAPED_UNICODE));
    }

    public function getAllNews()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $news = $this->fetchTable('News')->findAllLegacy();
        $this->response = $this->response
            ->withType('application/json')
            ->withStringBody((string)json_encode($news));
        $this->autoRender = false;
    }

    public function removeNews()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $id = (int)$this->request->getData('newsId');
        $this->fetchTable('News')->delete($id);

        $this->response = $this->response
            ->withType('application/json')
            ->withStringBody((string)json_encode('done'));
        $this->autoRender = false;
    }
}
