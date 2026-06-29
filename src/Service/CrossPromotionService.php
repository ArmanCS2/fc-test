<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Core\Configure;
use Cake\ORM\Locator\LocatorAwareTrait;

class CrossPromotionService
{
    use LocatorAwareTrait;

    public function pickForPackage(string $packageName): array
    {
        $rows = $this->fetchTable('CrossPromotionTrackers')->find()
            ->where(['package' => $packageName, 'active' => 1])
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return [
                'isAvailabe' => false,
            ];
        }

        $indexRandom = random_int(0, count($rows) - 1);
        $select      = $rows[$indexRandom];
        $video       = (string)($select['video'] ?? '');

        $startUrl = $completeViewUrl = $clickUrl = null;
        foreach ($rows as $row) {
            if ((string)($row['video'] ?? '') !== $video) {
                continue;
            }
            $event = (string)($row['event'] ?? '');
            $link  = (string)($row['short_link'] ?? $row['shortLink'] ?? '');
            if ($event === 'start') {
                $startUrl = $link;
            } elseif ($event === 'completeView') {
                $completeViewUrl = $link;
            } elseif ($event === 'click') {
                $clickUrl = $link;
            }
        }

        $openUrls = [
            'shadowracer' => 'https://cafebazaar.ir/app/com.NoaGames.ShadowRacer/?l=fa',
            'vaneti'      => 'https://cafebazaar.ir/app/com.NoaGames.Vaneti/?l=fa',
            'profc'       => 'https://cafebazaar.ir/app/com.NoaGames.ProFC/?l=fa',
            'cafebazi'    => 'http://bit.ly/Caffeplay',
            'menchico'    => 'https://cafebazaar.ir/app/com.NoaGames.Menchico/?l=fa',
        ];

        $base = rtrim((string)Configure::read('App.fullBaseUrl'), '/');
        $videoBaseURL = $base . '/crossvideo/';

        return [
            'isAvailabe'              => true,
            'videoURL'                => $videoBaseURL . $video . '.mp4',
            'bannerURL'               => $videoBaseURL . $video . '_banner.mp4',
            'onClickURL'              => $openUrls[$video] ?? '',
            'clickTrackersURL'        => $clickUrl !== null && $clickUrl !== '' ? [$clickUrl] : [],
            'completeViewTrackersURL' => $completeViewUrl !== null && $completeViewUrl !== '' ? [$completeViewUrl] : [],
            'startPlayingTrackersURL' => $startUrl !== null && $startUrl !== '' ? [$startUrl] : [],
        ];
    }
}
