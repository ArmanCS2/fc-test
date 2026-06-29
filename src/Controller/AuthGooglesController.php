<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\CsrfTokenService;
use App\Service\RegisterNewUserService;
use Cake\Event\EventInterface;
use Google\Client as GoogleClient;

class AuthGooglesController extends AppController
{
    private const CLIENT_ID = '962458765025-hh5589obah5jnqlnd09d2ul71jgj4h7a.apps.googleusercontent.com';

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated([
            'index',
            'googleResp',
            'mobileGoogleLogin',
        ]);
    }

    public function index()
    {
        if ($this->Authentication->getIdentity()) {
            return $this->redirect($this->webLoginRedirectUrl());
        }

        $secretsFile = dirname(__DIR__, 3) . '/footballclub/fc/app/Config/client_secrets.json';
        $redirect = null;
        if (is_file($secretsFile)) {
            $decoded = json_decode((string)file_get_contents($secretsFile), true);
            $redirect = $decoded['web']['redirect_uris'][0] ?? null;
        }

        $this->viewBuilder()->setLayout('home');
        $this->set([
            'tocken'   => (new CsrfTokenService())->createToken(),
            'url'      => 'https://accounts.google.com/o/oauth2/v2/auth',
            'redirect' => $redirect,
        ]);
    }

    public function googleResp()
    {
        $this->autoRender = false;

        $code = $this->request->getQuery('code') ?? $this->request->getData('code');
        if (!$code) {
            if ($this->isLegacyApiRequest()) {
                $this->jsonFail('code missing');
            } else {
                return $this->redirect('/');
            }

            return null;
        }

        $client = $this->createGoogleClient();
        $client->authenticate((string)$code);
        $payload = $client->verifyIdToken();
        $email = is_array($payload) ? (string)($payload['email'] ?? '') : '';
        $verified = is_array($payload) && !empty($payload['email_verified']);

        if ($email === '' || !$verified) {
            if ($this->isLegacyApiRequest()) {
                $this->jsonFail('google server could not be reached');
            } else {
                $this->Flash->error(__('google server could not be reached'));
                return $this->redirect('/');
            }

            return null;
        }

        $this->loginOrRegisterByEmail($email);

        if ($this->isLegacyApiRequest()) {
            return null;
        }

        return $this->redirect($this->webLoginRedirectUrl());
    }

    public function mobileGoogleLogin()
    {
        $idToken = $this->request->getData('id_token');
        if (!$idToken) {
            $this->jsonFail('id_token not set');

            return;
        }

        try {
            $client = new GoogleClient(['client_id' => self::CLIENT_ID]);
            $payload = $client->verifyIdToken($idToken);
        } catch (\Exception $e) {
            $this->jsonFail('google server could not be reached');

            return;
        }

        if (!$payload) {
            $this->jsonFail('Invalid ID token');

            return;
        }

        $email = $payload['email'] ?? null;
        $emailVerified = $payload['email_verified'] ?? false;

        if (!$email || !$emailVerified) {
            $this->jsonFail('google server could not be reached');

            return;
        }

        $this->loginByGmail((string)$email);
    }

    private function loginOrRegisterByEmail(string $email): void
    {
        $users = $this->fetchTable('Users');
        $user = $users->find()->where(['username' => $email])->first();
        if (!$user) {
            $user = $users->find()->where(['gmail_account' => $email])->first();
        }

        if (!$user) {
            $service = new RegisterNewUserService();
            $result = $service->registerFull(['username' => $email]);
            if (($result['status'] ?? '') === 'success') {
                $user = $users->find()->where(['username' => $email])->first();
                if ($user) {
                    $users->updateAll(['gmail_account' => $email], ['id' => (int)$user->get('id')]);
                }
            }
        }

        if ($user) {
            $this->Authentication->setIdentity($user);
        }
    }

    private function loginByGmail(string $email): void
    {
        $identity = $this->Authentication->getIdentity();
        $currentUserId = $identity ? (int)$identity->get('id') : null;

        if ($currentUserId !== null) {
            $currentUser = $this->fetchTable('Users')->get($currentUserId);
            $hasPassword = !empty($currentUser->get('password'));

            if (!$hasPassword) {
                $existingByGmail = $this->fetchTable('Users')
                    ->find()
                    ->where(['gmail_account' => $email])
                    ->first();

                if ($existingByGmail) {
                    $this->Authentication->setIdentity($existingByGmail);
                    $this->jsonSuccess(null, 'Done');
                } else {
                    $this->fetchTable('Users')->updateAll(['gmail_account' => $email], ['id' => $currentUserId]);
                    $this->jsonSuccess(null, 'Done');
                }
            } else {
                $existingByGmail = $this->fetchTable('Users')
                    ->find()
                    ->where(['gmail_account' => $email])
                    ->first();

                if ($existingByGmail) {
                    $this->jsonFail('This gmail account already used');
                } else {
                    $this->fetchTable('Users')->updateAll(['gmail_account' => $email], ['id' => $currentUserId]);
                    $this->jsonSuccess(null, 'Done');
                }
            }
        } else {
            $userByGmail = $this->fetchTable('Users')
                ->find()
                ->where(['gmail_account' => $email])
                ->first();

            if ($userByGmail) {
                $this->Authentication->setIdentity($userByGmail);
                $this->jsonSuccess(null, 'Done');
            } else {
                $data = ['username' => $email];
                $service = new RegisterNewUserService();
                $result = $service->registerFull($data);

                if ($result['status'] === 'success') {
                    $newUser = $this->fetchTable('Users')->find()->where(['username' => $email])->first();
                    if ($newUser) {
                        $this->fetchTable('Users')->updateAll(['gmail_account' => $email], ['id' => (int)$newUser->get('id')]);
                        $this->Authentication->setIdentity($newUser);
                    }
                    $this->jsonSuccess(null, 'Done');
                } else {
                    $this->jsonFail($result['message']);
                }
            }
        }
    }

    private function createGoogleClient(): GoogleClient
    {
        $client = new GoogleClient();
        $secretsFile = dirname(__DIR__, 3) . '/footballclub/fc/app/Config/client_secrets.json';
        if (is_file($secretsFile)) {
            $client->setAuthConfig($secretsFile);
        }

        return $client;
    }
}
