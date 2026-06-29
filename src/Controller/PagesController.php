<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Event\EventInterface;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\View\Exception\MissingTemplateException;

class PagesController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['display']);
    }

    protected function hasGameWebView(): bool
    {
        $action = (string)$this->request->getParam('action');
        if ($action === 'display') {
            $path = $this->request->getParam('pass');
            if (is_array($path) && $path !== []) {
                $template = ROOT . DS . 'templates' . DS . 'Pages' . DS . implode(DS, $path) . '.php';
                if (is_file($template)) {
                    return true;
                }
            }
        }

        return parent::hasGameWebView();
    }

    public function display(string ...$path): ?Response
    {
        if (!$path) {
            return $this->redirect('/');
        }
        if (in_array('..', $path, true) || in_array('.', $path, true)) {
            throw new ForbiddenException();
        }

        $page = $subpage = null;
        if (!empty($path[0])) {
            $page = $path[0];
        }
        if (!empty($path[1])) {
            $subpage = $path[1];
        }

        $this->set(compact('page', 'subpage'));
        $this->set('title', ucfirst((string)end($path)));

        $identity = $this->Authentication->getIdentity();
        $this->viewBuilder()->setLayout($identity ? 'default' : 'home');
        $this->set('response', [
            'status'  => 'success',
            'data'    => null,
            'message' => '',
        ]);

        try {
            return $this->render(implode('/', $path));
        } catch (MissingTemplateException $exception) {
            if (Configure::read('debug')) {
                throw $exception;
            }
            throw new NotFoundException();
        }
    }
}
