<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\Routing\Router;

class EventsTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('events');
        $this->hasMany('EventPlayers', ['foreignKey' => 'event_id']);
        $this->hasMany('EventReports', ['foreignKey' => 'event_id']);
    }

    /**
     * Legacy clip lookup for betterEngine (Cake2 Event::getEventFromDB shape).
     */
    public function getEventFromDB(
        string $startEvent,
        $startActorSide,
        $endEvent,
        $endActorSide,
        array $excludeIds = [],
        int $verify = 1
    ): array {
        $endEvents = is_array($endEvent) ? $endEvent : [$endEvent];
        $conditions = [
            'Events.startevent' => $startEvent,
            'Events.endevent IN' => $endEvents,
        ];
        if ($endActorSide !== null && $endActorSide !== '') {
            $endSideList = is_array($endActorSide) ? $endActorSide : [$endActorSide];
            $conditions['Events.startactorside'] = $startActorSide;
            $conditions['Events.endactorside IN'] = $endSideList;
        }
        if ($excludeIds !== []) {
            $conditions['Events.id NOT IN'] = $excludeIds;
        }

        $rows = $this->find()
            ->where($conditions)
            ->contain([
                'EventPlayers' => [
                    'EventAnimPlayers',
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $events = [];
        foreach ($rows as $row) {
            $eventPlayers = [];
            foreach ($row['event_players'] ?? [] as $eventPlayer) {
                $anim = $eventPlayer['event_anim_player'] ?? null;
                if (!$anim || !isset($anim['position'])) {
                    continue;
                }
                unset($eventPlayer['event_anim_player']);
                $eventPlayer['position'] = $anim['position'];
                $eventPlayers[] = ['Eventplayer' => $eventPlayer];
            }
            unset($row['event_players']);
            $events[] = [
                'Event'       => $row,
                'Eventplayer' => $eventPlayers,
            ];
        }

        return $events;
    }

    public function getEventsListForMobile(): array
    {
        $rows = $this->find()
            ->where(['Events.verify' => 0])
            ->contain([
                'EventPlayers' => [
                    'EventAnimPlayers',
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $players = [];
            foreach ($row['event_players'] ?? [] as $eventPlayer) {
                $anim = $eventPlayer['event_anim_player'] ?? [];
                unset($eventPlayer['event_anim_player']);
                $players[] = [
                    'Eventplayer' => $eventPlayer,
                    'Eventanimplayer' => $anim,
                ];
            }
            unset($row['event_players']);
            $result[] = [
                'Event'       => $row,
                'Eventplayer' => $players,
            ];
        }

        return $result;
    }

    public function existsByIdOrName(string $name): bool
    {
        if ($name === '') {
            return false;
        }
        if (ctype_digit($name)) {
            return $this->exists(['id' => (int)$name]);
        }

        return $this->exists(['name' => $name]);
    }

    public function getAnimationList(string $type, string $mode): array
    {
        $allowedTypes = [
            'all', 'normal', 'goal', 'out', 'corner', 'gktake', 'gkout', 'foul',
            'offside', 'shortfreekick', 'longfreekick', 'penalty',
        ];
        if (!in_array($type, $allowedTypes, true)) {
            return [
                'error' => 'Invalid animation type: ' . $type,
            ];
        }

        $conditions = [];
        if ($type === 'normal') {
            $conditions = [
                'Events.startevent' => 'none',
                'Events.endevent'   => 'none',
            ];
        } elseif (in_array($type, ['shortfreekick', 'longfreekick', 'penalty'], true)) {
            $conditions = ['Events.startfoul' => $type];
        } elseif ($type === 'gkout') {
            $conditions = ['Events.endevent' => 'gkout'];
        } elseif ($type !== 'all') {
            if ($mode === 'start_only') {
                $conditions = ['Events.startevent' => $type];
            } elseif ($mode === 'end_only') {
                $conditions = ['Events.endevent' => $type];
            } else {
                $conditions = [
                    'OR' => [
                        'Events.startevent' => $type,
                        'Events.endevent'   => $type,
                    ],
                ];
            }
        }

        $rows = $this->find()
            ->select([
                'id', 'name', 'startevent', 'startfoul', 'endevent',
                'startactorside', 'endactorside', 'ver', 'verify',
            ])
            ->where($conditions)
            ->orderAsc('Events.id')
            ->enableHydration(false)
            ->all()
            ->toList();

        $basePath = rtrim(Router::url('/', true), '/') . '/files/animations';
        $data = [];
        foreach ($rows as $event) {
            $fileName = !empty($event['name']) ? $event['name'] . '.gob' : $event['id'] . '.gob';
            $version = (int)($event['ver'] ?? 0);
            $path = $basePath . '/' . $fileName . '?' . $version;
            $data[] = [
                'id'             => (int)$event['id'],
                'name'           => $event['name'],
                'fileName'       => $fileName,
                'startevent'     => $event['startevent'],
                'startfoul'      => $event['startfoul'],
                'endevent'       => $event['endevent'],
                'startactorside' => $event['startactorside'],
                'endactorside'   => $event['endactorside'],
                'ver'            => $version,
                'verify'         => (int)$event['verify'],
                'path'           => $path,
                'backuppath'     => $path,
            ];
        }

        return $data;
    }

    public function reserveEmptyEvent(): int
    {
        $entity = $this->newEntity([
            'user_id'        => 0,
            'duration'       => 0,
            'verticalpos'    => 0,
            'horizontalpos'  => 0,
            'startevent'     => 'none',
            'startactorside' => null,
            'startsubject'   => null,
            'startobject'    => null,
            'startfoul'      => null,
            'foulkicker'     => null,
            'endevent'       => 'none',
            'endsubject'     => null,
            'endobject'      => null,
            'strategy'       => 'default',
            'ver'            => 0,
            'verify'         => 0,
        ]);
        $this->save($entity);

        return (int)$entity->get('id');
    }

    public function calculateEventAverageStat(int $eventId): float
    {
        $players = $this->EventPlayers->find()
            ->where(['event_id' => $eventId])
            ->contain(['EventAnimPlayers'])
            ->all();

        $count = $players->count();
        if ($count === 0) {
            return 0.0;
        }

        $sum = 0.0;
        foreach ($players as $player) {
            $anim = $player->event_anim_player ?? null;
            if ($anim) {
                $sum += $this->calculateEventAnimPlayerOverall($anim->toArray());
            }
        }

        return $sum / $count;
    }

    private function calculateEventAnimPlayerOverall(array $eventAnimplayer): float
    {
        $abilities = 'pacc+ dexterity+ stamina+ balance+ teamwork+ ';
        $position = $eventAnimplayer['position'] ?? '';
        switch ($position) {
            case 'GK':
                $abilities .= 'gktake+ gkreflex+ gkhandle+ gkthrow';
                break;
            case 'DEF':
                $abilities .= 'speed+ tackling+ control+ marking';
                break;
            case 'MID':
                $abilities .= 'speed+ curve+ placekick+ playmaking';
                break;
            case 'ATT':
                $abilities .= 'speed+ power+ accuracy+ placekick';
                break;
            default:
                return 0.0;
        }

        $eaOverall = 0.0;
        foreach (explode('+ ', $abilities) as $value) {
            if ($value !== '') {
                $eaOverall += (float)($eventAnimplayer[$value] ?? 0);
            }
        }
        $betterOveral = exp(($eaOverall - 250) / 750) * $eaOverall;
        $normalR = ($betterOveral - 250) / 2200;
        $normalR *= ($eventAnimplayer['cond'] / 200 + .5) * (1 + (($eventAnimplayer['form'] ?? 0) - 3) / 8);

        return $normalR;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('name')->maxLength('name', 50);
        $validator->allowEmptyString('duration');
        $validator->allowEmptyString('avgstat');
        $validator->allowEmptyString('verticalpos');
        $validator->allowEmptyString('horizontalpos');
        $validator->allowEmptyString('startactorside');
        $validator->allowEmptyString('startsubject')->maxLength('startsubject', 50);
        $validator->allowEmptyString('startobject')->maxLength('startobject', 50);
        $validator->allowEmptyString('endactorside');
        $validator->allowEmptyString('startevent');
        $validator->allowEmptyString('startfoul');
        $validator->allowEmptyString('foulkicker')->maxLength('foulkicker', 50);
        $validator->allowEmptyString('endevent');
        $validator->allowEmptyString('endsubject')->maxLength('endsubject', 50);
        $validator->allowEmptyString('endobject')->maxLength('endobject', 50);
        $validator->allowEmptyString('strategy');
        $validator->allowEmptyString('ver');
        $validator->allowEmptyString('verify');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
