<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\DynamicLogoService;

class UserPlayerLogosController extends AppController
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
        $teamId = (int)($userInfo['team_id'] ?? 0);
        return ['userId' => $userId, 'teamId' => $teamId, 'userInfo' => $userInfo];
    }

    public function savePlayerLogoLayout()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $teamId = $auth['teamId'];
        $userplayerId = (int)$this->request->getData('userplayerId');
        $layoutData   = (string)$this->request->getData('layoutData', '');
        $requestedHomeKit = $this->request->getData('homeKit');

        if ($userplayerId <= 0) {
            $this->jsonFail('Invalid player id.');
            return;
        }

        $validationError = DynamicLogoService::validateLayoutData($layoutData, 'player_face');
        if ($validationError !== null) {
            $this->jsonFail($validationError);
            return;
        }

        // ORM: verify player belongs to team
        $player = $this->fetchTable('UserPlayers')->find()
            ->where(['id' => $userplayerId, 'team_id' => $teamId])
            ->enableHydration(false)
            ->first();

        if (!$player) {
            $this->jsonFail('This player is not for this team.');
            return;
        }

        $logosTable = $this->fetchTable('UserPlayerLogos');
        $currentHomeKit = $logosTable->getHomeKitForPlayerId($userplayerId);

        // New clients send homeKit explicitly; old clients embed Shirt item inside layoutData
        if ($requestedHomeKit !== null && $requestedHomeKit !== '') {
            $homeKit = DynamicLogoService::normalizeHomeKitLayoutData((string)$requestedHomeKit, $currentHomeKit);
        } else {
            $homeKit = DynamicLogoService::homeKitLayoutDataFromPlayerLayout($layoutData, $currentHomeKit);
        }

        $layoutData = DynamicLogoService::normalizePlayerFaceLayoutData($layoutData, $homeKit);

        // If homeKit changed, update team's homekit column
        if ($homeKit !== DynamicLogoService::normalizeHomeKitLayoutData($currentHomeKit)) {
            $this->fetchTable('Teams')->updateHomekit($teamId, $homeKit);
        }

        if (!$logosTable->saveLayout($userplayerId, $layoutData, $homeKit)) {
            $this->jsonFail('Player logo save failed.');
            return;
        }

        $this->jsonSuccess([
            'userplayer_id'  => $userplayerId,
            'layout_data'    => $layoutData,
            'layout_version' => DynamicLogoService::LAYOUT_VERSION,
            'updated_at'     => time(),
            'homekit'        => $homeKit,
        ]);
    }

    public function getUserPlayerLogoLayout()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $userplayerId = (int)$this->request->getData('userplayerId');

        if ($userplayerId <= 0) {
            $this->jsonFail('Invalid player id.');
            return;
        }

        $logosTable = $this->fetchTable('UserPlayerLogos');
        $logo = $logosTable->ensureLayoutForUserplayerId($userplayerId);

        if (!$logo || empty($logo['layout_data'])) {
            $this->jsonFail('Logo not found.');
            return;
        }

        $this->jsonSuccess([
            'userplayer_id'  => (int)$logo['userplayer_id'],
            'layout_data'    => DynamicLogoService::layoutDataForApi((string)$logo['layout_data'], 'player_face'),
            'layout_version' => (int)$logo['layout_version'],
            'updated_at'     => (int)$logo['updated_at'],
            'homekit'        => $logosTable->getHomeKitForPlayerId($userplayerId),
        ]);
    }

    /** Legacy URL alias → savePlayerLogoLayout */
    public function savePlayerLogo()
    {
        return $this->savePlayerLogoLayout();
    }

    /** Legacy URL alias → getUserPlayerLogoLayout */
    public function getUserplayerFace()
    {
        return $this->getUserPlayerLogoLayout();
    }
}
