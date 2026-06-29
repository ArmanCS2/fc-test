<?php
declare(strict_types=1);

namespace App\Controller;

trait GameWebTrait
{
    /**
     * @return array{userId: int, teamId: int}|false
     */
    protected function gameAuth(): array|false
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            if ($this->isLegacyApiRequest()) {
                $this->jsonFail('please login');
            }

            return false;
        }

        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);

        return [
            'userId' => $userId,
            'teamId' => (int)($userInfo['team_id'] ?? 0),
        ];
    }

    protected function deliverGamePage(mixed $data, string $message = 'Done'): void
    {
        if ($this->isLegacyApiRequest()) {
            $this->jsonSuccess($data, $message);

            return;
        }

        $this->viewBuilder()->setLayout('default');
        $this->set('response', [
            'status'  => 'success',
            'message' => $message === 'Done' ? __('Done') : $message,
            'data'    => $data,
        ]);
    }
}
