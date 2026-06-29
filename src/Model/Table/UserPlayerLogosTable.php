<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use App\Service\DynamicLogoService;
use Cake\Datasource\ConnectionManager;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;

class UserPlayerLogosTable extends Table
{
    use LocatorAwareTrait;
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_player_logos');
        $this->setPrimaryKey('userplayer_id');
        $this->belongsTo('UserPlayers', ['foreignKey' => 'userplayer_id']);
    }

    public function getLayoutByUserplayerId(int $userplayerId): ?array
    {
        $row = $this->find()
            ->select(['userplayer_id', 'layout_data', 'layout_version', 'updated_at'])
            ->where(['userplayer_id' => $userplayerId])
            ->enableHydration(false)
            ->first();

        return $row ? ['Userplayerlogo' => $row] : null;
    }

    public function normalizeLayoutRow(?array $row): ?array
    {
        if (!$row) {
            return null;
        }
        $logo = $row['Userplayerlogo'] ?? $row;
        if (empty($logo['userplayer_id'])) {
            return null;
        }

        return [
            'userplayer_id'  => (string)$logo['userplayer_id'],
            'layout_data'    => (string)($logo['layout_data'] ?? ''),
            'layout_version' => (string)($logo['layout_version'] ?? DynamicLogoService::LAYOUT_VERSION),
            'updated_at'     => (string)($logo['updated_at'] ?? '0'),
        ];
    }

    public function getHomeKitForPlayerId(int $userplayerId): string
    {
        if ($userplayerId <= 0) {
            return DynamicLogoService::defaultHomeKitLayoutData();
        }

        $row = $this->UserPlayers->find()
            ->select(['Teams.homekit'])
            ->where(['UserPlayers.id' => $userplayerId])
            ->contain(['Teams'])
            ->enableHydration(false)
            ->first();

        $homekit = $row['team']['homekit'] ?? $row['Teams']['homekit'] ?? null;
        if ($homekit) {
            return DynamicLogoService::normalizeHomeKitLayoutData((string)$homekit);
        }

        return DynamicLogoService::defaultHomeKitLayoutData();
    }

    public function ensureLayoutForUserplayerId(int $userplayerId): ?array
    {
        if ($userplayerId <= 0) {
            return null;
        }

        $homeKit = $this->getHomeKitForPlayerId($userplayerId);
        $logo = $this->getLayoutByUserplayerId($userplayerId);

        if ($logo && !empty($logo['Userplayerlogo']['layout_data'])) {
            $fixed = DynamicLogoService::normalizePlayerFaceLayoutData(
                (string)$logo['Userplayerlogo']['layout_data'],
                $homeKit
            );
            if ($fixed !== $logo['Userplayerlogo']['layout_data']) {
                $this->saveLayout($userplayerId, $fixed, $homeKit);
                $logo['Userplayerlogo']['layout_data'] = $fixed;
                $logo['Userplayerlogo']['layout_version'] = DynamicLogoService::LAYOUT_VERSION;
                $logo['Userplayerlogo']['updated_at'] = time();
            }

            return $this->normalizeLayoutRow($logo);
        }

        $layoutData = DynamicLogoService::normalizePlayerFaceLayoutData(
            $this->pickRandomLayoutData(),
            $homeKit
        );

        if (!$this->saveLayout($userplayerId, $layoutData, $homeKit)) {
            Log::error('ensureLayoutForUserplayerId: save failed userplayer_id=' . $userplayerId);
            return $this->normalizeLayoutRow($logo);
        }

        return $this->normalizeLayoutRow($this->getLayoutByUserplayerId($userplayerId));
    }

    public function saveLayout(int $userplayerId, string $layoutData, ?string $homeKit = null): bool
    {
        if ($userplayerId <= 0) {
            return false;
        }

        if ($homeKit === null) {
            $homeKit = $this->getHomeKitForPlayerId($userplayerId);
        }

        $layoutData = DynamicLogoService::normalizePlayerFaceLayoutData($layoutData, $homeKit);
        $now = time();
        $version = DynamicLogoService::LAYOUT_VERSION;

        $conn = ConnectionManager::get('game');
        $sql = 'INSERT INTO user_player_logos (userplayer_id, data, layout_data, layout_version, updated_at) '
            . 'VALUES (?, ?, ?, ?, ?) '
            . 'ON DUPLICATE KEY UPDATE layout_data = VALUES(layout_data), layout_version = VALUES(layout_version), updated_at = VALUES(updated_at)';

        return $conn->execute($sql, [$userplayerId, '', $layoutData, $version, $now])->rowCount() >= 0;
    }

    private function pickRandomLayoutData(): string
    {
        $faces = $this->fetchTable('PlayerLogoDbs')->getRandomFaces(1);
        if ($faces !== [] && !empty($faces[0]['layout_data'])) {
            return (string)$faces[0]['layout_data'];
        }

        Log::warning('pickRandomLayoutData: using fallback player layout');
        return DynamicLogoService::fallbackPlayerLogoLayout();
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('userplayer_id');
        $validator->allowEmptyString('data');
        $validator->allowEmptyString('layout_data');
        $validator->allowEmptyString('layout_version');
        $validator->allowEmptyString('updated_at');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['userplayer_id'], 'UserPlayers'), [
            'errorField' => 'userplayer_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
