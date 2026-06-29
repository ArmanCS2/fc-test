<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use App\PasswordHasher\Cake2PasswordHasher;
use App\Service\LocaleService;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\Locator\LocatorAwareTrait;
use ArrayObject;

class UsersTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setPrimaryKey('id');
        $this->belongsTo('Groups', ['foreignKey' => 'group_id']);
        $this->hasMany('Teams', ['foreignKey' => 'user_id']);

        // Associations from CakePHP 2
        $this->hasMany('AwardGifts', ['foreignKey' => 'user_id']);
        $this->hasMany('Banks', ['foreignKey' => 'user_id']);
        $this->hasMany('FriendlyMatches', ['foreignKey' => 'from_team_id']);
        $this->hasMany('Finances', ['foreignKey' => 'user_id']);
        $this->hasMany('SenderMessages', ['foreignKey' => 'sender_user_id', 'className' => 'Messages']);
        $this->hasMany('FriendRequesterUsers', ['foreignKey' => 'requester_user_id', 'className' => 'Friends']);
        $this->hasMany('FriendSecondUsers', ['foreignKey' => 'second_user_id', 'className' => 'Friends']);
        $this->hasMany('AwardFirstUsers', ['foreignKey' => 'first_user_id', 'className' => 'Awards']);
        $this->hasMany('AwardSecondUsers', ['foreignKey' => 'second_user_id', 'className' => 'Awards']);
        $this->hasMany('AwardThirdUsers', ['foreignKey' => 'third_user_id', 'className' => 'Awards']);
        $this->hasMany('Issues', ['foreignKey' => 'user_id']);
        $this->hasMany('IssueTracks', ['foreignKey' => 'user_id']);
        $this->hasMany('UserNotifications', ['foreignKey' => 'user_id']);
        $this->hasMany('UserTasks', ['foreignKey' => 'user_id']);
        $this->hasMany('UserTrophies', ['foreignKey' => 'user_id']);
        $this->hasMany('UserRankings', ['foreignKey' => 'user_id']);
        $this->hasOne('UserBuildings', ['foreignKey' => 'user_id']);
        $this->hasOne('UserStaffs', ['foreignKey' => 'user_id']);
        $this->hasOne('UserInfos', ['foreignKey' => 'user_id']);
        $this->hasOne('TeamLogos', ['foreignKey' => 'user_id']);
        $this->hasOne('UserSponsors', ['foreignKey' => 'user_id']);
    }

    public function findForLoginByUsername(string $username): ?EntityInterface
    {
        return $this->find()
            ->where(['Users.username' => $username])
            ->contain(['Groups', 'Teams'])
            ->first();
    }

    public function findForLoginByUniqueId(string $uniqueId): ?EntityInterface
    {
        return $this->find()
            ->where(['Users.unique_id' => $uniqueId])
            ->contain(['Groups', 'Teams'])
            ->first();
    }

    public function checkPassword(EntityInterface $user, string $password): bool
    {
        return (new Cake2PasswordHasher())->check($password, (string)$user->get('password'));
    }

    public function hashPassword(string $password): string
    {
        return (new Cake2PasswordHasher())->hash($password);
    }

    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        if (!$entity->isDirty('password')) {
            return;
        }

        $password = $entity->get('password');
        if ($password === null || $password === '') {
            return;
        }

        $entity->set('password', $this->hashPassword((string)$password));
    }

    public function setLanguage(int $userId, ?string $language): void
    {
        if ($language === null || $language === '') {
            return;
        }

        $this->updateAll(['language' => $language], ['id' => $userId]);
    }

    public function getUserInfo(int $userId): ?array
    {
        $user = $this->find()
            ->select([
                'id', 'group_id', 'teamname', 'bought_train_time', 'bought_rnd_point',
                'coin', 'diamond', 'score', 'weeklyscore', 'awardscore', 'rndpoints',
                'reputation', 'registerdate', 'lastlogindate', 'promotiondate',
                'lastsponsorseen', 'sequencelogin', 'hasphoto', 'language',
                'tutorial_step', 'tutorial_task', 'tutorial_substage',
                'app_version', 'state', 'user_experience',
            ])
            ->where(['id' => $userId])
            ->first();

        if (!$user) {
            return null;
        }

        $data = $user->toArray();
        if ($data['user_experience'] === null) {
            $data['user_experience'] = 0;
        }

        $team = $this->Teams->find()
            ->select(['id'])
            ->where(['user_id' => $userId])
            ->first();
        $data['team_id'] = $team ? (int)$team->get('id') : null;

        return $data;
    }

    public function unreadMessageCount(int $userId): int
    {
        return $this->getTableLocator()->get('Messages')->unreadCount($userId);
    }

    public function unreadIssueCount(int $userId): int
    {
        return $this->getTableLocator()->get('Issues')->unreadCount($userId);
    }

    public function addExperience(int $userId, int $amount): void
    {
        $this->adjustColumn($userId, 'user_experience', $amount);
    }

    public function adjustCoin(int $userId, int $delta): void
    {
        $this->adjustColumn($userId, 'coin', $delta);
    }

    public function adjustDiamond(int $userId, int $delta): void
    {
        $this->adjustColumn($userId, 'diamond', $delta);
    }

    public function adjustCoinAndDiamond(int $userId, int $coinDelta, int $diamondDelta): void
    {
        $sets = [];
        if ($coinDelta !== 0) {
            $sets['coin'] = $this->query()->newExpr('coin + ' . (int)$coinDelta);
        }
        if ($diamondDelta !== 0) {
            $sets['diamond'] = $this->query()->newExpr('diamond + ' . (int)$diamondDelta);
        }
        if ($sets !== []) {
            $this->updateAll($sets, ['id' => $userId]);
        }
    }

    public function adjustColumn(int $userId, string $column, int $delta): void
    {
        $allowed = ['coin', 'diamond', 'user_experience'];
        if (!in_array($column, $allowed, true)) {
            throw new \InvalidArgumentException('Invalid column');
        }
        $this->updateAll(
            [$column => $this->query()->newExpr($column . ' + ' . (int)$delta)],
            ['id' => $userId]
        );
    }

    public function footerRanking(int $length, int $start, string $type): array
    {
        $allowed = ['score', 'weeklyscore'];
        if (!in_array($type, $allowed, true)) {
            return [];
        }

        $rows = $this->find()
            ->select(['id', 'teamname', 'score', 'weeklyscore', 'hasphoto'])
            ->where(['state IN' => [1, 2], $type . ' >' => 0])
            ->orderBy([$type => 'DESC'])
            ->limit($length)
            ->offset($start)
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $result[] = ['User' => $row];
        }

        return $result;
    }

    public function updateUserInfo(array $options): void
    {
        $defaults = [
            'user_id' => 0,
            'coin' => 0,
            'diamond' => 0,
            'rndpoints' => 0,
            'bought_rnd_point' => 0,
            'score' => 0,
            'user_experience' => 0,
            'awardscore' => 0,
            'service' => '-',
            'description' => '-',
            'weeklyscore' => 0,
            'bought_train_time' => 0,
            'reputation' => 0,
        ];
        $options = array_merge($defaults, $options);
        $userId = (int)$options['user_id'];

        $diamond = (int)$options['diamond'];
        $awardscore = (int)$options['awardscore'];
        if ($diamond > 0) {
            $awardscore += (int)($diamond / 20);
        }

        $deltas = [
            'bought_train_time' => (int)$options['bought_train_time'],
            'bought_rnd_point'  => (int)$options['bought_rnd_point'],
            'coin'              => (int)$options['coin'],
            'diamond'           => $diamond,
            'reputation'        => (int)$options['reputation'],
            'rndpoints'         => (int)$options['rndpoints'],
            'score'             => (int)$options['score'],
            'user_experience'   => (int)$options['user_experience'],
            'weeklyscore'       => (int)$options['weeklyscore'],
            'awardscore'        => $awardscore,
        ];

        $sets = [];
        foreach ($deltas as $column => $delta) {
            if ($delta !== 0) {
                if ($column === 'user_experience') {
                    $sets[$column] = $this->query()->newExpr('COALESCE(' . $column . ', 0) + ' . $delta);
                } else {
                    $sets[$column] = $this->query()->newExpr($column . ' + ' . $delta);
                }
            }
        }

        if ($sets !== []) {
            $this->updateAll($sets, ['id' => $userId]);
        }

        $userInfo = $this->getUserInfo($userId);
        $financesTable = $this->getTableLocator()->get('Finances');
        $coin = (int)$options['coin'];
        $diamondDelta = (int)$options['diamond'];

        if ($coin !== 0 && $userInfo) {
            $financesTable->save($financesTable->newEntity([
                'user_id'     => $userId,
                'amount'      => abs($coin),
                'newamount'   => (int)$userInfo['coin'],
                'currency'    => 'coin',
                'service'     => (string)$options['service'],
                'description' => (string)$options['description'],
                'type'        => $coin > 0 ? 'income' : 'charge',
                'time'        => time(),
            ]));
        }

        if ($diamondDelta !== 0 && $userInfo) {
            $financesTable->save($financesTable->newEntity([
                'user_id'     => $userId,
                'amount'      => abs($diamondDelta),
                'newamount'   => (int)$userInfo['diamond'],
                'currency'    => 'diamond',
                'service'     => (string)$options['service'],
                'description' => (string)$options['description'],
                'type'        => $diamondDelta > 0 ? 'income' : 'charge',
                'time'        => time(),
            ]));
        }
    }

    public function healCalculator(int $teamId, int $injury, ?int $startTime = null): int
    {
        $team = $this->fetchTable('Teams')->getInfoSimple($teamId);
        if (!$team) {
            return time();
        }

        $userId = (int)$team['user_id'];
        $buildingInfo = $this->fetchTable('UserBuildings')->find()
            ->where(['user_id' => $userId])
            ->contain(['Hospitals'])
            ->enableHydration(false)
            ->first();
        $staffInfo = $this->fetchTable('UserStaffs')->find()
            ->where(['user_id' => $userId])
            ->contain(['Doctors'])
            ->enableHydration(false)
            ->first();

        $hospitalRecovery = (int)($buildingInfo['hospital']['injury_recovery'] ?? 0);
        $doctorReduction = (int)($staffInfo['doctor']['reduce_injury'] ?? 0);
        $totalRecovery = $hospitalRecovery + $doctorReduction;

        if ($totalRecovery > 0) {
            $injury = (int)($injury - ($injury * $totalRecovery / 100));
        }

        $startTime = $startTime ?? time();

        return $startTime + $injury * 24 * 3600;
    }

    public function searchUser(int $start, int $length, string $userIdentifier): ?array
    {
        if (is_numeric($userIdentifier)) {
            $conditions = ['Users.id' => (int)$userIdentifier];
        } else {
            $conditions = ['Users.teamname LIKE' => '%' . $userIdentifier . '%'];
        }

        $rows = $this->find()
            ->select(['id', 'teamname', 'username', 'score', 'weeklyscore', 'hasphoto'])
            ->where($conditions)
            ->contain(['UserTrophies'])
            ->offset($start)
            ->limit($length)
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return null;
        }

        $list = $this->formatUsersWithTrophySummary($rows);
        $count = $this->find()->where($conditions)->count();

        return ['list' => $list, 'count' => $count];
    }

    public function checkCurrentPassword(int $userId, string $currentPassword): bool
    {
        $user = $this->find()
            ->select(['password'])
            ->where(['id' => $userId])
            ->enableHydration(false)
            ->first();

        if (!$user || ($user['password'] ?? '') === '') {
            return false;
        }

        return (new Cake2PasswordHasher())->check($currentPassword, (string)$user['password']);
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        if (!$this->checkCurrentPassword($userId, $currentPassword)) {
            return false;
        }

        return $this->updateAll(
            ['password' => $this->hashPassword($newPassword)],
            ['id' => $userId]
        ) !== false;
    }

    public function setPasswordIfEmpty(int $userId, string $newPassword): bool
    {
        $user = $this->find()
            ->select(['password'])
            ->where(['id' => $userId])
            ->enableHydration(false)
            ->first();

        if (!$user || ($user['password'] ?? null) !== null) {
            return false;
        }

        return $this->updateAll(
            ['password' => $this->hashPassword($newPassword)],
            ['id' => $userId]
        ) !== false;
    }

    /**
     * @return array{ok: bool, reason?: string, need?: int}
     */
    public function changeEmail(int $userId, string $currentUsername, string $newUsername): array
    {
        $userInfo = $this->getUserInfo($userId);
        if (!$userInfo) {
            return ['ok' => false, 'reason' => 'fail'];
        }

        $userDiamond = (int)($userInfo['diamond'] ?? 0);
        $owner = $this->find()
            ->select(['id', 'username'])
            ->where(['username' => $currentUsername])
            ->enableHydration(false)
            ->first();

        if (!$owner || (int)$owner['id'] !== $userId || $currentUsername !== ($owner['username'] ?? '')) {
            return ['ok' => false, 'reason' => 'wrong_email'];
        }

        if ($userDiamond < 10) {
            return ['ok' => false, 'reason' => 'not_enough', 'need' => 10 - $userDiamond];
        }

        $exists = $this->exists(['username' => $newUsername, 'id !=' => $userId]);
        if ($exists) {
            return ['ok' => false, 'reason' => 'duplicate'];
        }

        if (!$this->updateAll(['username' => $newUsername], ['id' => $userId])) {
            return ['ok' => false, 'reason' => 'duplicate'];
        }

        $this->updateUserInfo([
            'user_id'     => $userId,
            'diamond'     => -10,
            'service'     => 'change_email',
            'description' => '-',
        ]);

        return ['ok' => true];
    }

    /**
     * @return array{ok: bool, reason?: string, need?: int}
     */
    public function changeTeamName(int $userId, int $teamId, string $teamName): array
    {
        $teamName = trim($teamName);
        $length = mb_strlen($teamName, 'UTF-8');
        if ($length < 3 || $length > 25) {
            return ['ok' => false, 'reason' => 'invalid_name'];
        }

        $userInfo = $this->getUserInfo($userId);
        if (!$userInfo) {
            return ['ok' => false, 'reason' => 'fail'];
        }

        $userDiamond = (int)($userInfo['diamond'] ?? 0);
        $tutorialStep = (int)($userInfo['tutorial_step'] ?? 0);

        if ($userDiamond < 10) {
            return ['ok' => false, 'reason' => 'not_enough', 'need' => 10 - $userDiamond];
        }

        if ($teamId <= 0) {
            return ['ok' => false, 'reason' => 'fail'];
        }

        $teamsTable = $this->fetchTable('Teams');
        $team = $teamsTable->find()
            ->select(['id'])
            ->where(['id' => $teamId, 'user_id' => $userId])
            ->enableHydration(false)
            ->first();

        if (!$team) {
            return ['ok' => false, 'reason' => 'fail'];
        }

        $conn = $this->getConnection();
        $conn->begin();
        try {
            $this->updateAll(['teamname' => $teamName], ['id' => $userId]);
            $teamsTable->updateAll(['name' => $teamName], ['id' => $teamId, 'user_id' => $userId]);

            if ($tutorialStep > 3) {
                $this->updateUserInfo([
                    'user_id'     => $userId,
                    'service'     => 'change_team_name',
                    'description' => 'Nick name changed to ' . $teamName,
                    'diamond'     => -10,
                ]);
            }

            $conn->commit();

            return ['ok' => true];
        } catch (\Throwable $e) {
            $conn->rollback();

            return ['ok' => false, 'reason' => 'fail'];
        }
    }

    public function unlinkGoogleAccount(int $userId): void
    {
        $this->updateAll(['gmail_account' => null], ['id' => $userId]);
    }

    public function activateEmail(string $code): ?EntityInterface
    {
        $user = $this->find()
            ->where(['emailvalidationcode' => $code, 'state' => 0])
            ->contain(['Groups', 'Teams'])
            ->first();

        if (!$user || !(string)$user->get('emailvalidationcode')) {
            return null;
        }

        $userId = (int)$user->get('id');
        $this->updateAll(
            [
                'state'   => 1,
                'diamond' => $this->query()->newExpr('diamond + 20'),
            ],
            ['id' => $userId]
        );

        $user->set('state', 1);

        return $user;
    }

    public function findForEmailActivation(string $code): ?EntityInterface
    {
        return $this->find()
            ->where(['emailvalidationcode' => $code, 'state' => 0])
            ->contain(['Groups', 'Teams'])
            ->first();
    }

    public function getAdminUserDetail(string $userIdentifier): ?array
    {
        if (filter_var($userIdentifier, FILTER_VALIDATE_EMAIL)) {
            $where = ['Users.username' => $userIdentifier];
        } elseif (is_numeric($userIdentifier)) {
            $where = ['Users.id' => (int)$userIdentifier];
        } else {
            return null;
        }

        $user = $this->find()
            ->where($where)
            ->enableHydration(false)
            ->first();

        if (!$user) {
            return null;
        }

        $userId = (int)$user['id'];
        $team = $this->Teams->find()
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->first();

        $userplayers = [];
        if ($team) {
            $rows = $this->fetchTable('UserPlayers')->find()
                ->where(['team_id' => (int)$team['id']])
                ->enableHydration(false)
                ->all()
                ->toList();
            foreach ($rows as $row) {
                $userplayers[] = ['Userplayer' => $row];
            }
        }

        $issues = [];
        foreach ($this->Issues->find()
            ->where(['user_id' => $userId, 'issuecategory_id' => 6, 'state' => 0])
            ->orderBy(['id' => 'DESC'])
            ->limit(1)
            ->enableHydration(false)
            ->all() as $issue) {
            $issues[] = ['Issue' => $issue];
        }

        $banks = [];
        foreach ($this->Banks->find()
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->all() as $bank) {
            $banks[] = ['Bank' => $bank];
        }

        $teamPayload = [];
        if ($team) {
            $teamPayload[] = [
                'Team'       => $team,
                'Userplayer' => $userplayers,
            ];
        }

        return [
            'User'  => $user,
            'Team'  => $teamPayload,
            'Issue' => $issues,
            'Bank'  => $banks,
        ];
    }

    public function editAdminUserData(array $data): bool
    {
        $userId = (int)($data['id'] ?? 0);
        if ($userId <= 0) {
            return false;
        }

        $sets = [
            'teamname'    => (string)($data['teamname'] ?? ''),
            'coin'        => (int)($data['coin'] ?? 0),
            'diamond'     => (int)($data['diamond'] ?? 0),
            'score'       => (int)($data['score'] ?? 0),
            'weeklyscore' => (int)($data['weeklyscore'] ?? 0),
            'rndpoints'   => (int)($data['rnd'] ?? 0),
            'state'       => (int)($data['state'] ?? 0),
        ];

        $email = trim((string)($data['email'] ?? ''));
        if ($email !== '') {
            $sets['username'] = $email;
        }

        $pwd = (string)($data['pwd'] ?? '');
        if ($pwd !== '') {
            $sets['password'] = $this->hashPassword($pwd);
        }

        if (!$this->updateAll($sets, ['id' => $userId])) {
            return false;
        }

        $issueId = (int)($data['issueid'] ?? 0);
        if ($issueId > 0) {
            $this->Issues->updateAll(['state' => 3], ['id' => $issueId]);
        }

        return true;
    }

    public function ranking(int $userId, int $length, ?int $start, string $type): array
    {
        $allowed = ['score', 'weeklyscore', 'awardscore'];
        if (!in_array($type, $allowed, true)) {
            return ['result' => [], 'countSelf' => 0, 'countAll' => 0, 'countFirst' => null, 'pageNumber' => null];
        }

        $countUsers = $this->find()
            ->where(['state IN' => [1, 2], $type . ' >' => 0])
            ->count();

        $rankCount = 0;
        $pageNumber = null;
        $firstCount = null;

        if ($start === null) {
            $userinfo = $this->getUserInfo($userId);
            $scoretype = (int)($userinfo[$type] ?? 0);
            $rankCount = $this->find()
                ->where(['state IN' => [1, 2], $type . ' >' => $scoretype])
                ->count();
            $rankCount++;
            $pageNumber = (int)floor($rankCount / $length);
            if ($rankCount % $length === 0) {
                $pageNumber--;
            }
            $start = $pageNumber * $length;
        }

        $users = $this->find()
            ->select(['id', 'teamname', 'score', 'weeklyscore', 'awardscore'])
            ->where(['state IN' => [1, 2], $type . ' >' => 0])
            ->orderBy([$type => 'DESC', 'id' => 'ASC'])
            ->offset($start)
            ->limit($length)
            ->contain(['UserTrophies'])
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($users !== []) {
            $firstCount = $this->firstCount($type, (int)($users[0][$type] ?? 0));
            $users = $this->formatUsersWithTrophySummary($users);
        }

        return [
            'result'     => $users,
            'countSelf'  => $rankCount,
            'countAll'   => $countUsers,
            'countFirst' => $firstCount,
            'pageNumber' => $pageNumber,
        ];
    }

    private function firstCount(string $type, int $score): int
    {
        return $this->find()
            ->where(['state IN' => [1, 2], $type . ' >' => $score])
            ->count();
    }

    private function formatUsersWithTrophySummary(array $userInfo): array
    {
        $result = [];
        foreach ($userInfo as $value) {
            $trophies = $value['user_trophies'] ?? $value['user_trophy'] ?? [];
            $counts = [
                'league_first_place' => 0,
                'league_second_place' => 0,
                'league_third_place' => 0,
                'league_winner_of_winner' => 0,
                'league_friendly' => 0,
                'knockout' => 0,
            ];
            foreach ($trophies as $userTrophy) {
                $t = $userTrophy['trophy'] ?? '';
                if (isset($counts[$t])) {
                    $counts[$t]++;
                }
            }
            unset($value['user_trophies'], $value['user_trophy']);
            $result[] = [
                'User'       => $value,
                'Usertrophy' => $counts,
            ];
        }

        return $result;
    }

    public function processSponsorLoginSequence(int $userId, int $lastLoginDate, int $sequenceLogin): void
    {
        $time = time();
        if ($lastLoginDate + 24 * 3600 >= $time) {
            return;
        }

        $sponsor = $this->getTableLocator()->get('UserSponsors')->find()
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->first();

        $sequence = null;
        if ($sponsor && (int)($sponsor['sponsor_id'] ?? 0) === 2 && (int)($sponsor['expiretime'] ?? 0) < $time) {
            if ($sequenceLogin === 3) {
                $sequence = 0;
                $this->updateUserInfo([
                    'user_id'     => $userId,
                    'diamond'     => 8,
                    'service'     => 'sponsor_reward',
                    'description' => '3 sequence days come to game sponsor reward',
                ]);
            } else {
                $sequence = $sequenceLogin + 1;
            }
        } else {
            $sequence = 0;
        }

        $this->updateAll(
            ['lastlogindate' => $time, 'sequencelogin' => $sequence],
            ['id' => $userId]
        );
    }

    public function weeklyWinners(): int
    {
        $winners = $this->find()
            ->select(['id'])
            ->orderBy(['weeklyscore' => 'DESC'])
            ->limit(5)
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($winners === []) {
            $this->updateAll(['weeklyscore' => 0], ['weeklyscore !=' => 0]);
            return 0;
        }

        $rewards = [1 => 180, 2 => 120, 3 => 100, 4 => 70, 5 => 30];
        $conn = $this->getConnection();
        $conn->begin();

        try {
            $rank = 1;
            foreach ($winners as $row) {
                $userId = (int)$row['id'];
                $description = LocaleService::withUserLanguage($userId, function () use ($rank) {
                    return __('you get %dth place in weekly scoreboard', $rank);
                });
                $this->updateUserInfo([
                    'user_id'     => $userId,
                    'diamond'     => $rewards[$rank],
                    'service'     => 'weekly_winner',
                    'description' => $description,
                ]);
                $rank++;
            }

            $this->updateAll(['weeklyscore' => 0], ['weeklyscore !=' => 0]);
            $conn->commit();

            return count($winners);
        } catch (\Throwable $e) {
            $conn->rollback();
            return 0;
        }
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('group_id');
        $validator->allowEmptyString('uuid')->maxLength('uuid', 255);
        $validator->allowEmptyString('username')->maxLength('username', 100);
        $validator->allowEmptyString('teamname')->maxLength('teamname', 100);
        $validator->allowEmptyString('password')->maxLength('password', 100);
        $validator->allowEmptyString('unique_id')->maxLength('unique_id', 32);
        $validator->allowEmptyString('gmail_account')->maxLength('gmail_account', 255);
        $validator->allowEmptyString('bought_train_time');
        $validator->allowEmptyString('bought_rnd_point');
        $validator->allowEmptyString('coin');
        $validator->allowEmptyString('diamond');
        $validator->allowEmptyString('score');
        $validator->allowEmptyString('weeklyscore');
        $validator->allowEmptyString('awardscore');
        $validator->allowEmptyString('rndpoints');
        $validator->allowEmptyString('reputation');
        $validator->allowEmptyString('introducer');
        $validator->allowEmptyString('ip')->maxLength('ip', 25);
        $validator->allowEmptyString('registerdate');
        $validator->allowEmptyString('lastlogindate');
        $validator->allowEmptyString('promotiondate');
        $validator->allowEmptyString('lastsponsorseen');
        $validator->allowEmptyString('sequencelogin');
        $validator->allowEmptyString('emailvalidationcode')->maxLength('emailvalidationcode', 50);
        $validator->allowEmptyString('resetpass')->maxLength('resetpass', 100);
        $validator->allowEmptyString('hasphoto');
        $validator->allowEmptyString('language');
        $validator->allowEmptyString('tutorial_step');
        $validator->allowEmptyString('tutorial_task');
        $validator->allowEmptyString('tutorial_substage');
        $validator->allowEmptyString('app_version')->maxLength('app_version', 15);
        $validator->allowEmptyString('state');
        $validator->allowEmptyString('user_experience');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['group_id'], 'Groups'), [
            'errorField' => 'group_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }

    /**
     * Delete one bot user and related rows (ported from Cake2 User::botRemover).
     *
     * @return array<string, mixed>
     */
    public function deleteBotUser(int $userId, bool $dryRun = true, bool $safe = true): array
    {
        $user = $this->find()
            ->select(['id', 'teamname', 'group_id'])
            ->where(['id' => $userId])
            ->enableHydration(false)
            ->first();

        if (!$user || (int)($user['group_id'] ?? 0) !== 6) {
            return [
                'user_id' => $userId,
                'action'  => 'ERROR',
                'error'   => 'not a bot user',
            ];
        }

        $teamname = (string)($user['teamname'] ?? '');
        $teamsTable = $this->fetchTable('Teams');
        $teamIds = $teamsTable->find('list', [
            'keyField'   => 'id',
            'valueField' => 'id',
        ])
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->all()
            ->toArray();
        $teamIds = array_map('intval', array_values($teamIds));

        $matchCount = 0;
        if ($safe && $teamIds !== []) {
            $matchCount = $this->fetchTable('Matches')->find()
                ->where([
                    'OR' => [
                        ['home_team_id IN' => $teamIds],
                        ['away_team_id IN' => $teamIds],
                    ],
                ])
                ->count();
        }

        if ($safe && $matchCount > 0) {
            return [
                'user_id'  => $userId,
                'teamname' => $teamname,
                'teams'    => $teamIds,
                'matches'  => $matchCount,
                'action'   => 'SKIP_MATCH_HISTORY',
            ];
        }

        $userplayerIds = [];
        if ($teamIds !== []) {
            $userplayerIds = $this->fetchTable('UserPlayers')->find('list', [
                'keyField'   => 'id',
                'valueField' => 'id',
            ])
                ->where(['team_id IN' => $teamIds])
                ->enableHydration(false)
                ->all()
                ->toArray();
            $userplayerIds = array_map('intval', array_values($userplayerIds));
        }

        $summary = [
            'user_id'     => $userId,
            'teamname'    => $teamname,
            'teams'       => $teamIds,
            'userplayers' => $userplayerIds,
            'matches'     => $matchCount,
            'action'      => $dryRun ? 'DRY_RUN' : 'DELETE',
        ];

        if ($dryRun) {
            return $summary;
        }

        $conn = $this->getConnection();
        $conn->begin();
        try {
            if ($teamIds !== []) {
                $this->fetchTable('FriendlyMatches')->deleteAll([
                    'OR' => [
                        ['from_team_id IN' => $teamIds],
                        ['to_team_id IN' => $teamIds],
                    ],
                ]);
                $this->fetchTable('Knockouts')->deleteAll([
                    'OR' => [
                        ['home_team_id IN' => $teamIds],
                        ['away_team_id IN' => $teamIds],
                    ],
                ]);
                $this->fetchTable('LeagueTables')->deleteAll(['team_id IN' => $teamIds]);
                $this->fetchTable('TeamTrainCharts')->deleteAll(['team_id IN' => $teamIds]);
                $this->fetchTable('TeamStrategies')->deleteAll(['team_id IN' => $teamIds]);
                $this->fetchTable('MatchActions')->deleteAll(['team_id IN' => $teamIds]);
                $this->fetchTable('MatchUserPlayerPlaces')->deleteAll(['team_id IN' => $teamIds]);
                $this->fetchTable('MatchTeamStrategies')->deleteAll(['team_id IN' => $teamIds]);
                $this->fetchTable('UserPlayerTransfers')->deleteAll([
                    'OR' => [
                        ['buyer_team_id IN' => $teamIds],
                        ['seller_team_id IN' => $teamIds],
                    ],
                ]);
            }

            if ($userplayerIds !== []) {
                $this->fetchTable('UserPlayerLogos')->deleteAll(['userplayer_id IN' => $userplayerIds]);
                $this->fetchTable('UserPlayerTrainCharts')->deleteAll(['userplayer_id IN' => $userplayerIds]);
                $this->fetchTable('MatchEvents')->deleteAll(['userplayer_id IN' => $userplayerIds]);
                $this->fetchTable('UserPlayerCards')->deleteAll(['userplayer_id IN' => $userplayerIds]);
                $this->fetchTable('UserPlayerTransfers')->deleteAll(['userplayer_id IN' => $userplayerIds]);
                $this->fetchTable('UserNotifications')->deleteAll(['userplayer_id IN' => $userplayerIds]);
            }

            if ($teamIds !== []) {
                $this->fetchTable('UserPlayers')->deleteAll(['team_id IN' => $teamIds]);
                $teamsTable->deleteAll(['id IN' => $teamIds]);
            }

            $this->fetchTable('UserNotifications')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('UserTasks')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('UserTrophies')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('UserRankings')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('UserInfos')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('UserSponsors')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('TeamLogos')->deleteAll(['user_id' => $userId]);

            $ub = $this->fetchTable('UserBuildings')->find()
                ->select(['id', 'userstadium_id'])
                ->where(['user_id' => $userId])
                ->enableHydration(false)
                ->first();
            if ($ub) {
                $this->fetchTable('UserBuildings')->deleteAll(['id' => (int)$ub['id']]);
                if (!empty($ub['userstadium_id'])) {
                    $this->fetchTable('UserStadiums')->deleteAll(['id' => (int)$ub['userstadium_id']]);
                }
            }

            $this->fetchTable('UserStaffs')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('Finances')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('Banks')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('AwardGifts')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('Issues')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('IssueTracks')->deleteAll(['user_id' => $userId]);
            $this->fetchTable('Messages')->deleteAll(['sender_user_id' => $userId]);
            $this->fetchTable('Friends')->deleteAll(['requester_user_id' => $userId]);
            $this->fetchTable('Friends')->deleteAll(['second_user_id' => $userId]);

            $deleted = $this->deleteAll(['id' => $userId]);
            if ($deleted === 0) {
                throw new \RuntimeException('Could not delete User row');
            }

            $conn->commit();
            $summary['action'] = 'DELETED';

            return $summary;
        } catch (\Throwable $e) {
            $conn->rollback();

            return [
                'user_id'  => $userId,
                'teamname' => $teamname,
                'teams'    => $teamIds,
                'action'   => 'ERROR',
                'error'    => $e->getMessage(),
            ];
        }
    }

    /**
     * Sync users.teamname from the linked team's name (Cake2 TeamnamefixerShell).
     */
    public function teamNameFixer(): int
    {
        $teamsTable = $this->fetchTable('Teams');
        $rows = $teamsTable->find()
            ->select(['Teams.id', 'Teams.name', 'Teams.user_id', 'Users.id', 'Users.teamname'])
            ->contain(['Users'])
            ->where(['Teams.user_id IS NOT' => null])
            ->enableHydration(false)
            ->all();

        $updated = 0;
        foreach ($rows as $row) {
            $teamName = trim((string)($row['name'] ?? ''));
            $userTeamname = trim((string)($row['user']['teamname'] ?? ''));
            $userId = (int)($row['user']['id'] ?? $row['user_id'] ?? 0);
            if ($userId <= 0 || $teamName === '' || $teamName === $userTeamname) {
                continue;
            }

            $this->updateAll(['teamname' => $teamName], ['id' => $userId]);
            $updated++;
        }

        return $updated;
    }
}
