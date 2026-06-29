<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

class DynamicLogoService
{
    const LAYOUT_VERSION = 1;
    const MAX_JSON_LENGTH = 50000;
    const MAX_ITEMS = 100;

    public static function validateLayoutData(string $layoutData, ?string $expectedType = null): ?string
    {
        $layoutData = trim($layoutData);

        if ($layoutData === '') {
            return __('Logo data is empty.');
        }

        if (strlen($layoutData) > self::MAX_JSON_LENGTH) {
            return __('Logo data is too large.');
        }

        $decoded = json_decode($layoutData, true);

        if (!is_array($decoded)) {
            return __('Invalid logo json.');
        }

        if (!isset($decoded['version']) || !is_numeric($decoded['version'])) {
            if ($expectedType !== 'player_face') {
                return __('Invalid logo version.');
            }
        }

        if ($expectedType !== null) {
            if (!isset($decoded['layout_type'])) {
                if ($expectedType !== 'player_face') {
                    return __('Invalid logo layout type.');
                }
            } elseif ($decoded['layout_type'] !== $expectedType) {
                return __('Invalid logo layout type.');
            }
        }

        if (!isset($decoded['items']) || !is_array($decoded['items'])) {
            return __('Invalid logo items.');
        }

        if (count($decoded['items']) > self::MAX_ITEMS) {
            return __('Too many logo items.');
        }

        foreach ($decoded['items'] as $item) {
            if (!is_array($item)) {
                return __('Invalid logo item.');
            }

            if (!isset($item['item_id']) || !preg_match('/^[a-zA-Z0-9_\-\.]+$/', $item['item_id'])) {
                return __('Invalid logo item id.');
            }

            if (!isset($item['item_type']) || !preg_match('/^[a-zA-Z0-9_\-\.]+$/', $item['item_type'])) {
                return __('Invalid logo item type.');
            }

            if (isset($decoded['layout_type']) && $decoded['layout_type'] === 'team_logo') {
                foreach (['x', 'y', 'z'] as $key) {
                    if (!isset($item[$key]) || !is_numeric($item[$key])) {
                        return __('Invalid logo item position.');
                    }
                }

                if (!isset($item['scale']) || !is_numeric($item['scale']) || $item['scale'] <= 0 || $item['scale'] > 20) {
                    return __('Invalid logo item scale.');
                }

                if (!isset($item['rotation']) || !is_numeric($item['rotation'])) {
                    return __('Invalid logo item rotation.');
                }
            }

            if (isset($item['color']) && !preg_match('/^#[0-9A-Fa-f]{8}$/', $item['color'])) {
                return __('Invalid logo item color.');
            }

            if (isset($item['edge_color']) && !preg_match('/^#[0-9A-Fa-f]{8}$/', $item['edge_color'])) {
                return __('Invalid logo item edge color.');
            }
        }

        return null;
    }

    public static function fallbackPlayerLogoLayout(): string
    {
        return json_encode([
            'version' => self::LAYOUT_VERSION,
            'layout_type' => 'player_face',
            'base_color_index' => 0,
            'items' => [
                ['item_id' => 'Head1', 'item_type' => 'Head', 'color_index' => 0, 'scale_index' => 1, 'y_index' => 1],
                ['item_id' => 'Eyes1', 'item_type' => 'Eyes', 'color_index' => 0, 'scale_index' => 1, 'y_index' => 1],
                ['item_id' => 'Nose1', 'item_type' => 'Nose', 'color_index' => 0, 'scale_index' => 1, 'y_index' => 1],
                ['item_id' => 'Lip1', 'item_type' => 'Lip', 'color_index' => 0, 'scale_index' => 1, 'y_index' => 1],
                ['item_id' => 'Hairs1', 'item_type' => 'Hairs', 'color_index' => 0, 'scale_index' => 1, 'y_index' => 1],
                ['item_id' => 'Shirt1', 'item_type' => 'Shirt', 'color_index' => 0, 'scale_index' => 1, 'y_index' => 1],
            ],
        ]);
    }

    public static function defaultHomeKitLayoutData(): string
    {
        return json_encode(self::defaultHomeKitLayoutItem());
    }

    public static function defaultHomeKitLayoutItem(): array
    {
        return [
            'item_id' => 'Shirt1',
            'item_type' => 'Shirt',
            'color' => '#FFFFFFFF',
            'edge_color' => '#000000FF',
            'color_index' => 0,
        ];
    }

    public static function normalizeHomeKitLayoutData(string $homeKit, ?string $fallbackHomeKit = null): string
    {
        $fallbackItem = self::homeKitLayoutItemFromData($fallbackHomeKit, self::defaultHomeKitLayoutItem());
        $shirtItem = self::homeKitLayoutItemFromData($homeKit, $fallbackItem);
        return json_encode(self::normalizeShirtLayoutItem($shirtItem, $fallbackItem));
    }

    public static function homeKitLayoutDataFromPlayerLayout(string $layoutData, ?string $fallbackHomeKit = null): string
    {
        $fallbackItem = self::homeKitLayoutItemFromData($fallbackHomeKit, self::defaultHomeKitLayoutItem());
        $layout = json_decode(trim($layoutData), true);

        if (!is_array($layout) || empty($layout['items']) || !is_array($layout['items'])) {
            return json_encode($fallbackItem);
        }

        foreach ($layout['items'] as $item) {
            if (!is_array($item) || empty($item['item_type']) || strtolower($item['item_type']) !== 'shirt') {
                continue;
            }
            return json_encode(self::normalizeShirtLayoutItem($item, $fallbackItem));
        }

        return json_encode($fallbackItem);
    }

    public static function normalizePlayerFaceLayoutData(string $layoutData, ?string $homeKit = null): string
    {
        $layoutData = trim($layoutData);
        $layout = json_decode($layoutData, true);

        if (!is_array($layout)) {
            $layout = json_decode(self::fallbackPlayerLogoLayout(), true);
        }

        $layout['version'] = self::LAYOUT_VERSION;
        $layout['layout_type'] = 'player_face';

        if (!isset($layout['base_color_index']) || !is_numeric($layout['base_color_index'])) {
            $layout['base_color_index'] = 0;
        } else {
            $layout['base_color_index'] = max(0, (int)$layout['base_color_index']);
        }

        if (empty($layout['items']) || !is_array($layout['items'])) {
            $layout['items'] = [];
        }

        $resolvedHomeKit = $homeKit !== null
            ? self::normalizeHomeKitLayoutData($homeKit)
            : self::homeKitLayoutDataFromPlayerLayout($layoutData, self::defaultHomeKitLayoutData());

        $items = [];
        foreach ($layout['items'] as $item) {
            if (!is_array($item) || empty($item['item_id']) || empty($item['item_type'])) {
                continue;
            }

            if (strtolower($item['item_type']) === 'shirt') {
                continue;
            }

            if (!isset($item['color_index']) || !is_numeric($item['color_index'])) {
                $item['color_index'] = 0;
            }
            if (!isset($item['scale_index']) || !is_numeric($item['scale_index'])) {
                $item['scale_index'] = 1;
            }
            if (!isset($item['y_index']) || !is_numeric($item['y_index'])) {
                $item['y_index'] = 1;
            }
            if (!isset($item['x']) || !is_numeric($item['x'])) {
                $item['x'] = 0;
            }
            if (!isset($item['y']) || !is_numeric($item['y'])) {
                $item['y'] = (int)$item['y_index'];
            }
            if (!isset($item['z']) || !is_numeric($item['z'])) {
                $item['z'] = 0;
            }
            if (!isset($item['scale']) || !is_numeric($item['scale'])) {
                $item['scale'] = (int)$item['scale_index'];
            }
            if (!isset($item['rotation']) || !is_numeric($item['rotation'])) {
                $item['rotation'] = 0;
            }
            if (empty($item['color']) || !self::isValidColor8((string)$item['color'])) {
                $item['color'] = '#FFFFFFFF';
            }
            if (empty($item['edge_color']) || !self::isValidColor8((string)$item['edge_color'])) {
                $item['edge_color'] = '#000000FF';
            }

            $items[] = $item;
        }

        $items[] = self::shirtLayoutItemFromHomeKit($resolvedHomeKit);
        $layout['items'] = $items;

        return json_encode($layout);
    }

    private static function homeKitLayoutItemFromData(?string $homeKit, ?array $fallbackItem = null): array
    {
        if ($fallbackItem === null) {
            $fallbackItem = self::defaultHomeKitLayoutItem();
        }

        if ($homeKit === null || $homeKit === '') {
            return self::normalizeShirtLayoutItem($fallbackItem, self::defaultHomeKitLayoutItem());
        }

        $decoded = json_decode($homeKit, true);
        if (is_array($decoded)) {
            return self::normalizeShirtLayoutItem($decoded, $fallbackItem);
        }

        // Legacy: plain item_id string
        if (self::isSafeStableId($homeKit)) {
            $legacy = $fallbackItem;
            $legacy['item_id'] = $homeKit;
            return self::normalizeShirtLayoutItem($legacy, $fallbackItem);
        }

        return self::normalizeShirtLayoutItem($fallbackItem, self::defaultHomeKitLayoutItem());
    }

    private static function shirtLayoutItemFromHomeKit(string $homeKit): array
    {
        $shirt = self::homeKitLayoutItemFromData($homeKit, self::defaultHomeKitLayoutItem());

        if (!isset($shirt['scale_index'])) $shirt['scale_index'] = 1;
        if (!isset($shirt['y_index'])) $shirt['y_index'] = 1;
        if (!isset($shirt['x'])) $shirt['x'] = 0;
        if (!isset($shirt['y'])) $shirt['y'] = 1;
        if (!isset($shirt['z'])) $shirt['z'] = 0;
        if (!isset($shirt['scale'])) $shirt['scale'] = 1;
        if (!isset($shirt['rotation'])) $shirt['rotation'] = 0;

        return $shirt;
    }

    private static function normalizeShirtLayoutItem(array $shirtItem, ?array $fallbackItem = null): array
    {
        if ($fallbackItem === null) {
            $fallbackItem = self::defaultHomeKitLayoutItem();
        }

        $itemId = isset($shirtItem['item_id']) ? trim((string)$shirtItem['item_id']) : '';
        if (!self::isSafeStableId($itemId)) {
            $itemId = isset($fallbackItem['item_id']) && self::isSafeStableId($fallbackItem['item_id'])
                ? trim((string)$fallbackItem['item_id'])
                : 'Shirt1';
        }

        $colorIndex = isset($shirtItem['color_index']) && is_numeric($shirtItem['color_index'])
            ? (int)$shirtItem['color_index']
            : (isset($fallbackItem['color_index']) && is_numeric($fallbackItem['color_index']) ? (int)$fallbackItem['color_index'] : 0);
        if ($colorIndex < 0) $colorIndex = 0;

        $color = isset($shirtItem['color']) && self::isValidColor8($shirtItem['color'])
            ? (string)$shirtItem['color']
            : (isset($fallbackItem['color']) && self::isValidColor8($fallbackItem['color']) ? (string)$fallbackItem['color'] : '#FFFFFFFF');

        $edgeColor = isset($shirtItem['edge_color']) && self::isValidColor8($shirtItem['edge_color'])
            ? (string)$shirtItem['edge_color']
            : (isset($fallbackItem['edge_color']) && self::isValidColor8($fallbackItem['edge_color']) ? (string)$fallbackItem['edge_color'] : '#000000FF');

        $normalized = [
            'item_id' => $itemId,
            'item_type' => 'Shirt',
            'color' => $color,
            'edge_color' => $edgeColor,
            'color_index' => $colorIndex,
        ];

        foreach (['scale_index', 'y_index'] as $k) {
            if (isset($shirtItem[$k]) && is_numeric($shirtItem[$k])) {
                $normalized[$k] = (int)$shirtItem[$k];
            }
        }
        foreach (['x', 'y', 'z', 'scale', 'rotation'] as $k) {
            if (isset($shirtItem[$k]) && is_numeric($shirtItem[$k])) {
                $normalized[$k] = (float)$shirtItem[$k];
            }
        }

        return $normalized;
    }

    private static function isSafeStableId(string $value): bool
    {
        $value = trim($value);
        if ($value === '') return false;
        return (bool)preg_match('/^[a-zA-Z0-9_\-]+$/', $value);
    }

    private static function isValidColor8(string $value): bool
    {
        return strlen($value) === 9 && $value[0] === '#' && ctype_xdigit(substr($value, 1));
    }

    public static function success(mixed $data = null, ?string $message = null): array
    {
        return [
            'status'  => 'success',
            'data'    => $data,
            'message' => $message ?? 'Done',
        ];
    }

    public static function fail(string $message, mixed $data = null): array
    {
        return [
            'status'  => 'fail',
            'data'    => $data,
            'message' => $message,
        ];
    }

    public static function error(string $message, mixed $data = null): array
    {
        return [
            'status'  => 'error',
            'data'    => $data,
            'message' => $message,
        ];
    }

    public static function echoJson(array $response): void
    {
        echo json_encode($response);
    }

    public static function cleanLayoutData(string $layoutData): string
    {
        return trim($layoutData);
    }

    /**
     * Unity deserializes layout_data as DynamicLogoLayout JSON (not base64).
     * Legacy DB rows may store base64 web-editor payloads — normalize for API output.
     */
    public static function layoutDataForApi(string $layoutData, string $type = 'team_logo'): string
    {
        $layoutData = trim($layoutData);
        if ($layoutData === '') {
            return $type === 'player_face'
                ? self::fallbackPlayerLogoLayout()
                : self::defaultTeamLogoLayoutJson();
        }

        if (self::isDynamicLogoLayoutJson($layoutData)) {
            return $layoutData;
        }

        $decodedBinary = base64_decode($layoutData, true);
        if ($decodedBinary !== false && $decodedBinary !== '' && self::isDynamicLogoLayoutJson($decodedBinary)) {
            return $decodedBinary;
        }

        return $type === 'player_face'
            ? self::fallbackPlayerLogoLayout()
            : self::defaultTeamLogoLayoutJson();
    }

    public static function defaultTeamLogoLayoutJson(): string
    {
        return json_encode([
            'version'     => 1,
            'layout_type' => 'team_logo',
            'items'       => [
                [
                    'item_id'   => 'Circle1',
                    'item_type' => 'Circle',
                    'x'         => 0,
                    'y'         => 0,
                    'z'         => 0,
                    'scale'     => 1,
                    'rotation'  => 0,
                    'color'     => '#FF0000FF',
                ],
            ],
        ], JSON_UNESCAPED_UNICODE);
    }

    private static function isDynamicLogoLayoutJson(string $json): bool
    {
        $decoded = json_decode($json, true);

        return is_array($decoded)
            && isset($decoded['version'], $decoded['items'])
            && is_array($decoded['items']);
    }

    /**
     * @param array<int|string> $userplayerIds
     * @return array<int, array<string, mixed>>
     */
    public static function getPlayerLogosByUserplayerIds(array $userplayerIds): array
    {
        $userplayerIds = array_values(array_unique(array_filter(array_map('intval', $userplayerIds))));
        if ($userplayerIds === []) {
            return [];
        }

        $table = TableRegistry::getTableLocator()->get('UserPlayerLogos');
        $byPlayerId = [];

        foreach ($userplayerIds as $userplayerId) {
            $logo = $table->ensureLayoutForUserplayerId($userplayerId);
            if ($logo !== null) {
                $byPlayerId[(int)$logo['userplayer_id']] = $logo;
            }
        }

        return $byPlayerId;
    }

    public static function collectUserIdsFromRows(array $rows): array
    {
        $userIds = [];
        foreach ($rows as $row) {
            foreach (['Team', 'Home', 'Away'] as $alias) {
                if (!empty($row[$alias]['user_id'])) {
                    $userIds[] = (int)$row[$alias]['user_id'];
                }
            }
        }

        return array_values(array_unique(array_filter($userIds)));
    }

    /**
     * @param array<int|string> $userIds
     * @return array<int, array<string, mixed>>
     */
    public static function getTeamLogosByUserIds(array $userIds): array
    {
        $userIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        if ($userIds === []) {
            return [];
        }

        $table = TableRegistry::getTableLocator()->get('TeamLogos');
        if (method_exists($table, 'getLayoutsByUserIds')) {
            return $table->getLayoutsByUserIds($userIds);
        }

        $byUserId = [];
        foreach ($userIds as $userId) {
            $logo = $table->getLayoutByUserId($userId);
            if ($logo !== null && !empty($logo['Teamlogo']['user_id'])) {
                $byUserId[(int)$logo['Teamlogo']['user_id']] = $logo['Teamlogo'];
            }
        }

        return $byUserId;
    }

    public static function attachTeamLogosToRows(array $rows): array
    {
        if ($rows === []) {
            return $rows;
        }

        $logoByUserId = self::getTeamLogosByUserIds(self::collectUserIdsFromRows($rows));
        foreach ($rows as $key => $row) {
            foreach (['Team', 'Home', 'Away'] as $alias) {
                if (!empty($rows[$key][$alias]['user_id'])) {
                    $uid = (int)$rows[$key][$alias]['user_id'];
                    $rows[$key][$alias]['Teamlogo'] = $logoByUserId[$uid] ?? null;
                }
            }
        }

        return $rows;
    }

    public static function attachTeamLogoToTeamInfo(array $teamInfo): array
    {
        if (empty($teamInfo['Team']['user_id'])) {
            return $teamInfo;
        }

        $uid = (int)$teamInfo['Team']['user_id'];
        $logos = self::getTeamLogosByUserIds([$uid]);
        $teamInfo['Team']['Teamlogo'] = $logos[$uid] ?? null;

        return $teamInfo;
    }

    public static function attachTeamLogoToUserProfile(array $userProfile): array
    {
        if (empty($userProfile['User']['id'])) {
            return $userProfile;
        }

        $uid = (int)$userProfile['User']['id'];
        $logos = self::getTeamLogosByUserIds([$uid]);
        if (!isset($userProfile['Team'])) {
            $userProfile['Team'] = [];
        }
        if (!isset($userProfile['Team']['info'])) {
            $userProfile['Team']['info'] = [];
        }
        $userProfile['Team']['info']['Teamlogo'] = $logos[$uid] ?? null;

        return $userProfile;
    }
}
