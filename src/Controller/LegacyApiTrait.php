<?php
declare(strict_types=1);

namespace App\Controller;

trait LegacyApiTrait
{
    protected function isLegacyApiRequest(): bool
    {
        if (!empty($_SERVER['HTTP_PROFCAGENT'])) {
            return true;
        }

        $accept = (string)($this->request->getHeaderLine('Accept') ?? '');
        if ($accept !== '' && str_contains($accept, 'application/json')) {
            return true;
        }

        return $this->request->is('json');
    }

    protected function webLoginRedirectUrl(): string
    {
        return '/managment';
    }

    protected function respondLegacyOrRedirect(bool $success, ?string $failFlashMessage = null)
    {
        if ($this->isLegacyApiRequest()) {
            if ($success) {
                $this->jsonSuccess(null, 'Done');
            } elseif ($failFlashMessage !== null) {
                $this->jsonFail($failFlashMessage);
            }
            return null;
        }

        if ($success) {
            return $this->redirect($this->webLoginRedirectUrl());
        }

        if ($failFlashMessage !== null) {
            $this->Flash->error($failFlashMessage, ['key' => 'login']);
        }

        return $this->redirect('/');
    }
}
