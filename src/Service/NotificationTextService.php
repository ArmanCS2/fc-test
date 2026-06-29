<?php
declare(strict_types=1);

namespace App\Service;

class NotificationTextService
{
    public static function formatRow(array $row): ?array
    {
        $id = (int)($row['id'] ?? 0);
        $playerName = h((string)($row['playername'] ?? ''));
        $event = (string)($row['event'] ?? '');
        $teamName = h((string)($row['teamname'] ?? ''));
        $userplayerId = (int)($row['userplayer_id'] ?? 0);
        $time = (int)($row['time'] ?? 0);
        $state = (int)($row['state'] ?? 0);

        $text = null;
        switch ($event) {
            case '2 yellow cards':
                $text = __('%s  get 2 yellow cards be careful, try to substitute him.', $playerName);
                break;
            case 'red card':
                $text = __('%s  get red card be careful, you cant use him in this season anymore.', $playerName);
                break;
            case 'energy':
                $text = __('%s energy is low go to tactics page, substitute with full energy player.', $playerName);
                break;
            case 'spirit':
                $text = __('%s  spirit is going low go to tactics page, try to involve him in the main tactic.', $playerName);
                break;
            case 'age':
                $text = __('%s is getting old, try to find new player in this position.', $playerName);
                break;
            case 'injury':
                $text = __('%s  get injured try to heal him, check out the hospital page.', $playerName);
                break;
            case 'fans satisfaction':
                $text = __('Fans does not satisfy with your operation, go to stadium page.');
                break;
            case 'economic problem':
                $text = __('Your income is not enough to manage the club go to finance page.');
                break;
            case 'suspended':
                $text = __('%s  suspended, you cant use him in next match.', $playerName);
                break;
            case 'friend request':
                $text = __('%s  wants to be friend with you.Do you accept ?', $teamName);
                break;
            case 'friendly match request':
                $text = __('%s  requested friendly match.Do you accept ?', $teamName);
                break;
            case 'transfer player':
                $text = __('%s  transferred  to team %s successfully', $playerName, $teamName);
                break;
            case 'won auction':
                $text = __('%s transferred to your club successfully', $playerName);
                break;
        }

        if ($text === null) {
            return null;
        }

        return [
            'text'         => $text,
            'id'           => $id,
            'event'        => $event,
            'userplayerId' => $userplayerId,
            'time'         => $time,
            'state'        => $state,
        ];
    }

    public static function formatList(array $rows): array
    {
        $out = [];
        foreach ($rows as $row) {
            $formatted = self::formatRow($row);
            if ($formatted !== null) {
                $out[] = $formatted;
            }
        }

        return $out;
    }
}
