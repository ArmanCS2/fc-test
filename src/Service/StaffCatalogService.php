<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;

/**
 * Cake2 Translate behavior parity for staff catalog rows (locale + i18n name/ability).
 */
class StaffCatalogService
{
  private const TRANSLATABLE = [
    'Trainer'             => ['name'],
    'Assistantcoach'      => ['name', 'ability'],
    'Doctor'              => ['name'],
    'Bodybuildingtrainer' => ['name'],
    'Transfermanager'     => ['name'],
    'Coachacademy'        => ['name'],
  ];

  public static function cake2Locale(?string $language = null): string
  {
    $language = strtolower(trim((string)($language ?? Configure::read('Config.language') ?? 'fa')));
    $map = [
      'fa'  => 'fas',
      'en'  => 'eng',
      'ara' => 'ara',
    ];

    return $map[$language] ?? $language;
  }

  public static function formatRow(?array $row, string $model): ?array
  {
    if ($row === null) {
      return null;
    }

    $id = (int)($row['id'] ?? 0);
    if ($id > 0) {
      $overlay = self::loadTranslationMap($model, [$id]);
      foreach ($overlay[$id] ?? [] as $field => $content) {
        $row[$field] = $content;
      }
    }

    $row['locale'] = self::cake2Locale();

    return $row;
  }

  /** @param array<int, array<string, mixed>> $rows */
  public static function formatList(array $rows, string $model): array
  {
    if ($rows === []) {
      return [];
    }

    $ids = array_values(array_filter(array_map(
      static fn(array $row): int => (int)($row['id'] ?? 0),
      $rows
    )));
    $overlay = self::loadTranslationMap($model, $ids);
    $locale = self::cake2Locale();
    $out = [];

    foreach ($rows as $row) {
      $id = (int)($row['id'] ?? 0);
      foreach ($overlay[$id] ?? [] as $field => $content) {
        $row[$field] = $content;
      }
      $row['locale'] = $locale;
      $out[] = $row;
    }

    return $out;
  }

  /**
   * Cake2 Userstaff::getAllUserStaff shape — omit staff keys when not hired.
   *
   * @param array<string, mixed> $userStaff
   */
  public static function formatUserStaff(array $userStaff): array
  {
    $models = [
      'trainer_id'             => ['model' => 'Trainer',             'key' => 'Trainer'],
      'assistantcoach_id'      => ['model' => 'Assistantcoach',      'key' => 'Assistantcoach'],
      'doctor_id'              => ['model' => 'Doctor',              'key' => 'Doctor'],
      'bodybuildingtrainer_id' => ['model' => 'Bodybuildingtrainer', 'key' => 'Bodybuildingtrainer'],
      'transfermanager_id'     => ['model' => 'Transfermanager',     'key' => 'Transfermanager'],
      'coachacademy_id'        => ['model' => 'Coachacademy',        'key' => 'Coachacademy'],
    ];

    $us = $userStaff['Userstaff'] ?? $userStaff;
    $result = ['Userstaff' => $us];

    foreach ($models as $col => $def) {
      $id = (int)($us[$col] ?? 0);
      if ($id <= 0) {
        continue;
      }

      $row = $userStaff[$def['key']] ?? null;
      if (is_array($row)) {
        $result[$def['key']] = self::formatRow($row, $def['model']);
      }
    }

    return $result;
  }

  /**
   * @param array<int> $ids
   * @return array<int, array<string, string>>
   */
  private static function loadTranslationMap(string $model, array $ids): array
  {
    $fields = self::TRANSLATABLE[$model] ?? [];
    $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
    if ($fields === [] || $ids === []) {
      return [];
    }

    $locale = self::cake2Locale();
    $conn = ConnectionManager::get('game');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $fieldPlaceholders = implode(',', array_fill(0, count($fields), '?'));

    $sql = "SELECT foreign_key, field, content FROM i18n
            WHERE locale = ? AND model = ? AND foreign_key IN ($placeholders) AND field IN ($fieldPlaceholders)";
    $params = array_merge([$locale, $model], $ids, $fields);

    try {
      $rows = $conn->execute($sql, $params)->fetchAll('assoc');
    } catch (\Throwable $e) {
      return [];
    }

    $map = [];
    foreach ($rows as $row) {
      $fk = (int)($row['foreign_key'] ?? 0);
      $field = (string)($row['field'] ?? '');
      if ($fk > 0 && $field !== '') {
        $map[$fk][$field] = (string)($row['content'] ?? '');
      }
    }

    return $map;
  }
}
