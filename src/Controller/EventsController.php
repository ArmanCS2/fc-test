<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class EventsController extends AppController
{
    use AdminWebTrait;

    private const WEB_ACTIONS = ['index', 'view', 'add', 'edit', 'admin_index', 'admin_add', 'admin_edit', 'admin_view'];

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated([
            'getEventsList',
            'animationList',
            'versionCheck',
            'reserveEventId',
        ]);

        if (in_array((string)$this->request->getParam('action'), self::WEB_ACTIONS, true)) {
            $this->viewBuilder()->setLayout('admin');
        }
    }

    public function getEventsList()
    {
        $result = $this->fetchTable('Events')->getEventsListForMobile();
        $this->set('response', [
            'status' => 'success',
            'data'   => $result,
        ]);
    }

    public function getEvent()
    {
        $startEvent = (string)$this->request->getData('startevent');
        $startActorSide = $this->request->getData('startactorside');
        $startActorSide = $startActorSide === 'NULL' ? null : (string)$startActorSide;
        $endEvent = (string)$this->request->getData('endevent');
        $endActorSide = $this->request->getData('endactorside');
        $endActorSide = $endActorSide === 'NULL' ? null : (string)$endActorSide;
        $verify = (int)$this->request->getData('verify');

        $events = $this->fetchTable('Events')->getEventFromDB(
            $startEvent,
            $startActorSide,
            $endEvent,
            $endActorSide,
            [],
            $verify
        );

        if ($events === []) {
            $this->set('response', [
                'status'  => 'fail',
                'data'    => null,
                'message' => 'no query',
            ]);
            return;
        }

        $results = [];
        foreach ($events as $event) {
            $players = $event['Eventplayer'] ?? [];
            $homePlayer = $this->getOriginalInPlayers($players, 'home');
            $awayPlayer = $this->getOriginalInPlayers($players, 'away');
            $countHome = $this->countTeamPlayer($homePlayer);
            $countAway = $this->countTeamPlayer($awayPlayer);
            $key = $countHome . '-' . $countAway;
            $results[$key] = ($results[$key] ?? 0) + 1;
        }

        $tactic = [];
        foreach ($results as $key => $count) {
            $tactic[] = ['tactic' => $key, 'count' => $count];
        }

        $this->set('response', [
            'status' => 'success',
            'data'   => ['result' => $tactic],
        ]);
    }

    public function animationTactic()
    {
        $startEvent = (string)$this->request->getData('startEvent');
        $endEvent = (string)$this->request->getData('endEvent');
        $startActorSide = (string)$this->request->getData('startactorside');
        $endActorSide = (string)$this->request->getData('endactorside');

        $data = $this->fetchTable('Events')->getEventFromDB(
            $startEvent,
            $startActorSide,
            $endEvent,
            $endActorSide,
            [0]
        );

        $this->set('response', [
            'status' => 'success',
            'data'   => $data,
        ]);
    }

    public function animationList()
    {
        $type = strtolower(trim((string)($this->request->getData('type') ?? $this->request->getQuery('type') ?? '')));
        $mode = strtolower(trim((string)($this->request->getData('mode') ?? $this->request->getQuery('mode') ?? 'start_or_end')));

        $data = $this->fetchTable('Events')->getAnimationList($type, $mode);
        if (isset($data['error'])) {
            $this->set('response', [
                'status'  => 'fail',
                'message' => $data['error'],
                'data'    => [],
            ]);
            return;
        }

        $this->set('response', [
            'status'  => 'success',
            'message' => 'Done',
            'data'    => $data,
        ]);
    }

    public function versionCheck(?string $eventName = null)
    {
        $name = (string)($eventName ?? '');
        $found = $this->fetchTable('Events')->existsByIdOrName($name);
        $this->set('response', [
            'status' => 'success',
            'data'   => ['found' => $found],
        ]);
    }

    public function getSelection()
    {
        $eventId = (int)$this->request->getData('id');
        $data = $this->fetchTable('EventPlayers')->getEventPlayers($eventId);
        $this->set('response', [
            'status' => 'success',
            'data'   => $data,
        ]);
    }

    public function reserveEventId()
    {
        if (($_SERVER['HTTP_AUTH'] ?? '') !== 'admin@fc@123') {
            return;
        }

        $eventId = $this->fetchTable('Events')->reserveEmptyEvent();
        $this->set('response', [
            'status' => 'success',
            'data'   => ['id' => $eventId],
        ]);
    }

    public function save()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $playersRaw = $this->request->getData('players');
        $playersSelection = is_string($playersRaw) ? json_decode($playersRaw) : $playersRaw;
        if (!is_array($playersSelection) && !($playersSelection instanceof \Traversable)) {
            $playersSelection = [];
        }

        $eventPlayers = $this->fetchTable('EventPlayers');
        foreach ($playersSelection as $playerSelection) {
            $playerId = (int)(is_object($playerSelection) ? $playerSelection->id : ($playerSelection['id'] ?? 0));
            if ($playerId <= 0) {
                continue;
            }
            $row = $eventPlayers->find()
                ->select(['id'])
                ->where(['id' => $playerId])
                ->first();
            if (!$row) {
                continue;
            }
            $eventPlayers->updateAll(
                [
                    'eventanimplayer_id' => (int)(is_object($playerSelection) ? $playerSelection->eap_id : ($playerSelection['eap_id'] ?? 0)),
                    'importance'         => (string)(is_object($playerSelection) ? $playerSelection->importance : ($playerSelection['importance'] ?? '')),
                    'verticalpos'        => (string)(is_object($playerSelection) ? $playerSelection->verticalpos : ($playerSelection['verticalpos'] ?? '')),
                    'horizontalpos'      => (string)(is_object($playerSelection) ? $playerSelection->horizontalpos : ($playerSelection['horizontalpos'] ?? '')),
                ],
                ['id' => $playerId]
            );
        }

        $nullIfNull = static function ($value) {
            return $value === 'NULL' || $value === null ? null : (string)$value;
        };

        $eventId = (int)$this->request->getData('id');
        $eventsTable = $this->fetchTable('Events');
        $eventsTable->updateAll(
            [
                'name'            => (string)$this->request->getData('eventname'),
                'duration'        => (int)$this->request->getData('duration'),
                'avgstat'         => $eventsTable->calculateEventAverageStat($eventId),
                'verticalpos'     => (string)$this->request->getData('verticalpos'),
                'horizontalpos'   => (string)$this->request->getData('horizontalpos'),
                'startactorside'  => $nullIfNull($this->request->getData('startactorside')),
                'startsubject'    => (string)$this->request->getData('startsubject'),
                'startobject'     => (string)$this->request->getData('startobject'),
                'endactorside'    => $nullIfNull($this->request->getData('endactorside')),
                'startevent'      => (string)$this->request->getData('startevent'),
                'startfoul'       => $nullIfNull($this->request->getData('startfoul')),
                'foulkicker'      => $nullIfNull($this->request->getData('foulkicker')),
                'endevent'        => (string)$this->request->getData('endevent'),
                'endsubject'      => (string)$this->request->getData('endsubject'),
                'endobject'       => (string)$this->request->getData('endobject'),
                'strategy'        => (string)$this->request->getData('strategy'),
            ],
            ['id' => $eventId]
        );

        $this->set('response', ['status' => 'success']);
    }

    public function index()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $query = $this->fetchTable('Events')->find();
        $this->paginate = ['limit' => 20, 'order' => ['Events.id' => 'DESC']];
        $rows = $this->paginate($query);
        $this->set('events', $this->wrapLegacyRows($rows, 'Event'));
    }

    public function view(?int $id = null)
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $row = $this->fetchTable('Events')->find()
            ->where(['id' => (int)$id])
            ->enableHydration(false)
            ->first();
        if (!$row) {
            throw new \Cake\Http\Exception\NotFoundException('Invalid event');
        }
        $this->set('event', $this->wrapLegacyRow($row, 'Event'));
    }

    public function edit(?int $id = null)
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $table = $this->fetchTable('Events');
        $entity = $table->get((int)$id);

        if ($this->request->is(['post', 'put', 'patch'])) {
            $entity = $table->patchEntity($entity, $this->request->getData());
            if ($table->save($entity)) {
                $this->Flash->success('The event has been saved.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('The event could not be saved. Please, try again.');
        }

        $this->set('event', $this->wrapLegacyRow($entity->toArray(), 'Event'));
    }

    public function add()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        if (!empty($_FILES['gpack']['tmp_name'])) {
            $this->importGpack($_FILES['gpack']);
            return;
        }
    }

    private function importGpack(array $file): void
    {
        $name = (string)($file['name'] ?? '');
        if (!str_ends_with(strtolower($name), '.gpack')) {
            die('File do not have a valid format');
        }

        $fileName = basename($name, '.gpack');
        $zip = new \ZipArchive();
        if ($zip->open((string)$file['tmp_name']) !== true) {
            die('Can not open gpack');
        }

        $tempPath = TMP . 'goblin';
        if (!is_dir($tempPath)) {
            mkdir($tempPath, 0775, true);
        }
        $zip->extractTo($tempPath);
        $zip->close();

        $eventDataRaw = file_get_contents($tempPath . DS . "{$fileName}.eventData");
        $eventPlayersRaw = file_get_contents($tempPath . DS . "{$fileName}.eventPlayers");
        if ($eventDataRaw === false || $eventPlayersRaw === false) {
            die('Can not open eventData/eventPlayers file');
        }

        $eventData = json_decode($eventDataRaw, true);
        $eventPlayers = json_decode($eventPlayersRaw, true);
        if (!is_array($eventData) || !is_array($eventPlayers)) {
            die('Invalid gpack payload');
        }

        $eventId = (int)$eventData['id'];
        $gobSrc = $tempPath . DS . "{$fileName}.gob";
        $gobDstDir = WWW_ROOT . 'files' . DS . 'animations';
        if (!is_dir($gobDstDir)) {
            mkdir($gobDstDir, 0775, true);
        }
        copy($gobSrc, $gobDstDir . DS . "{$eventId}.gob");

        $eventsTable = $this->fetchTable('Events');
        $eventRow = $eventsTable->find()->where(['id' => $eventId])->enableHydration(false)->first();
        $version = (int)($eventRow['ver'] ?? 0) + 1;

        $nullOrVal = static function ($value) {
            if ($value === 'NULL' || $value === null) {
                return null;
            }
            return (string)$value;
        };

        $eventsTable->updateAll([
            'user_id'        => (int)($this->Authentication->getIdentity()?->get('id') ?? 0),
            'duration'       => (int)($eventData['duration'] ?? 0),
            'verticalpos'    => $nullOrVal($eventData['vertiacalPosition'] ?? null),
            'horizontalpos'  => $nullOrVal($eventData['horizontalPosition'] ?? null),
            'startevent'     => $nullOrVal($eventData['StartEvent'] ?? null),
            'startactorside' => $nullOrVal($eventData['StartActorside'] ?? null),
            'startsubject'   => $nullOrVal($eventData['StartSubject'] ?? null),
            'startobject'    => $nullOrVal($eventData['StartObject'] ?? null),
            'startfoul'      => $nullOrVal($eventData['StartFoul'] ?? null),
            'foulkicker'     => $nullOrVal($eventData['FoulKicker'] ?? null),
            'endevent'       => $nullOrVal($eventData['EndEvent'] ?? null),
            'endactorside'   => $nullOrVal($eventData['EndActorside'] ?? null),
            'endsubject'     => $nullOrVal($eventData['EndSubject'] ?? null),
            'endobject'      => $nullOrVal($eventData['EndObject'] ?? null),
            'strategy'       => (string)($eventData['Strategy'] ?? 'default'),
            'ver'            => $version,
            'verify'         => 1,
        ], ['id' => $eventId]);

        $eventPlayersTable = $this->fetchTable('EventPlayers');
        $eventPlayersTable->deleteAll(['event_id' => $eventId]);
        foreach ($eventPlayers as $eventPlayer) {
            if (!is_array($eventPlayer)) {
                continue;
            }
            $eventPlayer['event_id'] = $eventId;
            $entity = $eventPlayersTable->newEntity($eventPlayer);
            $eventPlayersTable->save($entity);
        }

        $this->Flash->success($version === 1 ? 'The event has been saved.' : 'The event has been updated.');
        $this->redirect(['action' => 'edit', $eventId]);
    }

    private function getOriginalInPlayers(array $players, string $side): array
    {
        $playersSide = [];
        $actorSide = $side === 'home' ? '_H_' : '_A_';
        foreach ($players as $player) {
            $row = $player['Eventplayer'] ?? $player;
            if (strpos((string)($row['gname'] ?? ''), $actorSide) !== false) {
                $playersSide[] = $row;
            }
        }

        return $playersSide;
    }

    private function countTeamPlayer(array $players): string
    {
        $count = ['GK' => 0, 'DEF' => 0, 'MID' => 0, 'ATT' => 0];
        foreach ($players as $player) {
            $placeX = (int)($player['horizontalpos'] ?? 0);
            if ($placeX === 1) {
                $count['GK']++;
            } elseif ($placeX >= 2 && $placeX <= 3) {
                $count['DEF']++;
            } elseif ($placeX >= 4 && $placeX <= 6) {
                $count['MID']++;
            } elseif ($placeX >= 7 && $placeX <= 8) {
                $count['ATT']++;
            }
        }

        return $count['DEF'] . $count['MID'] . $count['ATT'];
    }
}
