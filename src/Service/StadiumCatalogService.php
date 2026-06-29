<?php
declare(strict_types=1);

namespace App\Service;

/**
 * Cake2 Stadium::getBuilding() nested shape: { Stadium: {...}, Pitchgrass: [...], ... }.
 */
class StadiumCatalogService
{
  private const SUB_KEYS = [
    'Pitchgrass',
    'Dressing',
    'Museum',
    'Restaurant',
    'Scoreboard',
    'Parking',
    'Seat',
  ];

  /** @param array<int, array<string, mixed>> $rows */
  public static function wrapRows(array $rows): array
  {
    $result = [];
    foreach ($rows as $row) {
      $wrapped = ['Stadium' => []];
      foreach ($row as $key => $value) {
        if (in_array($key, self::SUB_KEYS, true)) {
          $wrapped[$key] = $value;
        } else {
          $wrapped['Stadium'][$key] = $value;
        }
      }
      foreach (self::SUB_KEYS as $subKey) {
        if (!isset($wrapped[$subKey])) {
          $wrapped[$subKey] = [];
        }
      }
      $result[] = $wrapped;
    }

    return $result;
  }
}
