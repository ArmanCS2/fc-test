<?php
declare(strict_types=1);

/**
 * Reset test-user passwords to Cake2 format (SimplePasswordHasher: sha1(salt+password)).
 * Same algorithm as footballclub/fc User::beforeSave + AuthComponent::password.
 *
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\_fix_test_passwords.php [cake2|fc5]
 */
$parityTarget = isset($argv[1]) ? strtolower((string)$argv[1]) : '';
$pdo = new PDO(
    'mysql:host=localhost;dbname=profc;charset=utf8',
    'root',
    '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$salt = 'DYhG93b0qyJfIxfs2guVoUubWwsavniR2G0FgaC9mi';
$passwordHash = sha1($salt . 'Test1234!');

$users = [
    'player@test.local'     => 5,
    'superadmin@test.local' => 1,
];

foreach ($users as $username => $groupId) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $id = $stmt->fetchColumn();
    if ($id) {
        $upd = $pdo->prepare('UPDATE users SET password = ?, group_id = ? WHERE id = ?');
        $upd->execute([$passwordHash, $groupId, $id]);
        echo "UPDATED $username (id=$id) group_id=$groupId\n";
    } else {
        echo "MISSING $username — register via Postman 01 Auth first\n";
    }
}

// Parity capture runs all Unity scenarios in one session — keep resources high like a fresh Cake2 capture.
$playerId = $pdo->query("SELECT id FROM users WHERE username = 'player@test.local' LIMIT 1")->fetchColumn();
if ($playerId) {
    $pdo->prepare(
        'UPDATE users SET coin = GREATEST(coin, 500000), diamond = GREATEST(diamond, 500), rndpoints = GREATEST(rndpoints, 50) WHERE id = ?'
    )->execute([(int)$playerId]);
        $pdo->prepare(
            "UPDATE users SET teamname = 'New Unity FC' WHERE id = ?"
        )->execute([(int)$playerId]);
        $pdo->prepare(
            'UPDATE user_staffs SET trainer_id = 1, transfermanager_id = 1 WHERE user_id = ?'
        )->execute([(int)$playerId]);
        echo "OK parity resource floor user id=$playerId (coin>=500000)\n";
}

$sqlFile = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'footballclub' . DIRECTORY_SEPARATOR . 'fcDB'
    . DIRECTORY_SEPARATOR . 'migrations' . DIRECTORY_SEPARATOR . 'add_team_trained_time_column.sql';
if (is_file($sqlFile)) {
    $pdo->exec((string)file_get_contents($sqlFile));
    echo "OK team_trained_time column check\n";
}

$playerId = $pdo->query("SELECT id FROM users WHERE username = 'player@test.local' LIMIT 1")->fetchColumn();
if ($playerId) {
    $fin = $pdo->prepare('SELECT COUNT(*) FROM finances WHERE user_id = ? AND time = 0');
    $fin->execute([(int)$playerId]);
    if ((int)$fin->fetchColumn() === 0) {
        $pdo->prepare(
            'INSERT INTO finances (user_id, amount, newamount, currency, description, type, service, time)
             VALUES (?, 100, 100100, ?, ?, ?, ?, 0)'
        )->execute([(int)$playerId, 'coin', 'parity test seed', 'income', 'stadium_income']);
        echo "OK parity finance seed for user id=$playerId\n";
    }

    $teamId = $pdo->query(
        "SELECT t.id FROM teams t
         INNER JOIN users u ON u.id = t.user_id
         WHERE u.username = 'player@test.local' LIMIT 1"
    )->fetchColumn();
    if ($teamId) {
        $pdo->prepare(
            "UPDATE teams SET name = 'Player FC', team_trained_time = 0, player_trained_time = 0, used_bought_trained_time = 0, player_transfers = 0 WHERE id = ?"
        )->execute([(int)$teamId]);
        $pdo->prepare(
            'UPDATE user_players SET istrained = 0 WHERE team_id = ?'
        )->execute([(int)$teamId]);
        $pdo->prepare(
            'DELETE FROM user_player_train_charts WHERE userplayer_id IN (SELECT id FROM user_players WHERE team_id = ?)'
        )->execute([(int)$teamId]);
        $pdo->prepare(
            'DELETE FROM team_train_charts WHERE team_id = ?'
        )->execute([(int)$teamId]);
        $pdo->prepare(
            'DELETE mc FROM message_contents mc
             INNER JOIN messages m ON m.id = mc.message_id
             WHERE m.sender_user_id = ? OR m.receiver_user_id = ?'
        )->execute([(int)$playerId, (int)$playerId]);
        $pdo->prepare(
            'DELETE FROM finances WHERE user_id = ? AND time > 0'
        )->execute([(int)$playerId]);
        echo "OK parity state reset (charts, finances) user id=$playerId\n";

        $pdo->prepare(
            'INSERT INTO message_contents (message_id, user_id, content, date)
             SELECT m.id, m.sender_user_id, \'Test body\', m.senddate
             FROM messages m
             LEFT JOIN message_contents mc ON mc.message_id = m.id
             WHERE (m.sender_user_id = ? OR m.receiver_user_id = ?) AND mc.id IS NULL'
        )->execute([(int)$playerId, (int)$playerId]);
        echo "OK parity message_contents backfill user id=$playerId\n";

        $pdo->prepare(
            'DELETE it FROM issue_tracks it
             INNER JOIN issues i ON i.id = it.issue_id
             WHERE i.requsteruser_id = ? AND i.subject = ?'
        )->execute([(int)$playerId, 'Unity test']);
        $pdo->prepare(
            "DELETE FROM issues WHERE requsteruser_id = ? AND subject = 'Unity test'"
        )->execute([(int)$playerId]);
        echo "OK parity unity-test issues reset user id=$playerId\n";

        if ($teamId) {
            $teamCacheFiles = [
                dirname(__DIR__, 2) . '/tmp/cache/long/cake_TeamInfoSimple_' . (int)$teamId,
                dirname(__DIR__, 3) . '/footballclub/fc/app/tmp/cache/long/TeamInfoSimple_' . (int)$teamId,
            ];
            foreach ($teamCacheFiles as $cacheFile) {
                if (is_file($cacheFile)) {
                    unlink($cacheFile);
                }
            }
            echo "OK parity team cache cleared team_id=$teamId\n";
        }

        $now = time();
        $dayStart = strtotime('today');
        $dayEnd = strtotime('tomorrow');
        $stmt = $pdo->prepare(
            'SELECT id FROM matches
             WHERE (home_team_id = ? OR away_team_id = ?)
               AND matchtime >= ? AND matchtime < ?
             ORDER BY matchtime ASC'
        );
        $stmt->execute([(int)$teamId, (int)$teamId, $dayStart, $dayEnd]);
        $matchIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
        if ($matchIds === []) {
            $matchIds = $pdo->query(
                'SELECT id FROM matches
                 WHERE (home_team_id = ' . (int)$teamId . ' OR away_team_id = ' . (int)$teamId . ')
                   AND matchtype = \'tutorial\'
                 ORDER BY id DESC LIMIT 1'
            )->fetchAll(PDO::FETCH_COLUMN);
        }
        if ($matchIds !== []) {
            $upd = $pdo->prepare(
                'UPDATE matches SET matchtime = ?, state = 2, matchtype = \'tutorial\'
                 WHERE id = ?'
            );
            foreach ($matchIds as $matchId) {
                $upd->execute([$now - 120, (int)$matchId]);
            }
            echo 'OK parity live matches: ' . implode(',', array_map('strval', $matchIds))
                . " (tutorial, state=2, matchtime=now-120)\n";
        }

        $now = time();
        $pdo->prepare('DELETE FROM user_auctions WHERE team_id = ?')->execute([(int)$teamId]);

        $idsFile = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'tmp'
            . DIRECTORY_SEPARATOR . 'parity_auction_transfer_ids.json';
        $transferIds = [];
        if (is_file($idsFile)) {
            $decoded = json_decode((string)file_get_contents($idsFile), true);
            if (is_array($decoded)) {
                $transferIds = array_values(array_unique(array_map('intval', $decoded)));
                if ($transferIds !== [] && min($transferIds) <= 1000) {
                    $transferIds = [];
                }
            }
        }
        if (count($transferIds) < 10) {
            $transferIds = $pdo->query(
                'SELECT id FROM transfers
                 WHERE type = \'auction\' AND state = 0 AND endtime > ' . $now . ' AND id > 1000
                 ORDER BY id DESC LIMIT 10'
            )->fetchAll(PDO::FETCH_COLUMN);
            $transferIds = array_values(array_unique(array_map('intval', $transferIds)));
            sort($transferIds, SORT_NUMERIC);
            while (count($transferIds) < 10) {
                $player = $pdo->query(
                    'SELECT id, coin_price, diamond_price FROM players ORDER BY id ASC LIMIT 1'
                )->fetch(PDO::FETCH_ASSOC);
                if (!$player) {
                    break;
                }
                $pdo->prepare(
                    'INSERT INTO transfers
                        (player_id, type, mindivision, maxdivision, mincoin, mindiamond,
                         starttime, endtime, extratime, state, registered_user)
                     VALUES (?, \'auction\', 1, 100, ?, ?, ?, ?, ?, 0, 0)'
                )->execute([
                    (int)$player['id'],
                    (int)$player['coin_price'],
                    (int)$player['diamond_price'],
                    $now - 60,
                    $now + 7200,
                    $now + 7200,
                ]);
                $transferIds[] = (int)$pdo->lastInsertId();
                sort($transferIds);
            }
            $transferIds = array_slice($transferIds, 0, 10);
            $idsDir = dirname($idsFile);
            if (!is_dir($idsDir)) {
                mkdir($idsDir, 0777, true);
            }
            file_put_contents($idsFile, json_encode($transferIds, JSON_UNESCAPED_UNICODE));
        }

        $resetTransfer = $pdo->prepare(
            'UPDATE transfers
             SET state = 0, type = \'auction\', starttime = ?, endtime = ?, extratime = ?, registered_user = 0
             WHERE id = ?'
        );
        $clearBids = $pdo->prepare('DELETE FROM user_bids WHERE transfer_id = ?');
        foreach ($transferIds as $transferId) {
            $resetTransfer->execute([$now - 60, $now + 7200, $now + 7200, (int)$transferId]);
            $clearBids->execute([(int)$transferId]);
        }

        foreach ($transferIds as $transferId) {
            $pdo->prepare('INSERT INTO user_auctions (team_id, transfer_id) VALUES (?, ?)')
                ->execute([(int)$teamId, (int)$transferId]);
            $pdo->prepare(
                'UPDATE transfers SET registered_user = registered_user + 1 WHERE id = ?'
            )->execute([(int)$transferId]);
        }
        echo 'OK parity auction joins: ' . implode(',', array_map('strval', $transferIds)) . "\n";

        $transferIdForBid = (int)$transferIds[0];
        if ($transferIdForBid > 0) {
            $tr = $pdo->prepare('SELECT mincoin, mindiamond FROM transfers WHERE id = ?');
            $tr->execute([$transferIdForBid]);
            $trRow = $tr->fetch(PDO::FETCH_ASSOC);
            if ($trRow) {
                $pdo->prepare(
                    'INSERT INTO user_bids (transfer_id, user_id, coin, diamond, time)
                     VALUES (?, 100, ?, ?, ?)'
                )->execute([
                    $transferIdForBid,
                    (int)$trRow['mincoin'] + 10000,
                    (int)$trRow['mindiamond'] + 1,
                    time(),
                ]);
                echo "OK parity auction seed bid transfer_id=$transferIdForBid\n";
            }
        }

        $rosterFile = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'tmp'
            . DIRECTORY_SEPARATOR . 'parity_roster_snapshot.json';
        if ($parityTarget === 'fc5' && is_file($rosterFile)) {
            $snapshotRows = json_decode((string)file_get_contents($rosterFile), true);
            if (is_array($snapshotRows) && $snapshotRows !== []) {
                $snapshotIds = array_values(array_map('intval', array_column($snapshotRows, 'id')));
                $idList = implode(',', $snapshotIds);
                $pdo->exec(
                    'UPDATE user_players SET isretired = 1 WHERE team_id = ' . (int)$teamId
                    . ' AND isretired = 0 AND id NOT IN (' . $idList . ')'
                );
                foreach ($snapshotRows as $row) {
                    if (!is_array($row) || empty($row['id'])) {
                        continue;
                    }
                    $playerId = (int)$row['id'];
                    $rowData = $row;
                    unset($rowData['id']);
                    $check = $pdo->prepare('SELECT id FROM user_players WHERE id = ?');
                    $check->execute([$playerId]);
                    if ($check->fetchColumn()) {
                        $sets = [];
                        $vals = [];
                        foreach ($rowData as $col => $val) {
                            $sets[] = '`' . $col . '` = ?';
                            $vals[] = $val;
                        }
                        $vals[] = $playerId;
                        $pdo->prepare(
                            'UPDATE user_players SET ' . implode(', ', $sets) . ' WHERE id = ?'
                        )->execute($vals);
                    } else {
                        $rowData['id'] = $playerId;
                        $cols = array_keys($rowData);
                        $placeholders = implode(',', array_fill(0, count($cols), '?'));
                        $pdo->prepare(
                            'INSERT INTO user_players (`' . implode('`,`', $cols) . '`) VALUES (' . $placeholders . ')'
                        )->execute(array_values($rowData));
                    }
                }
                $pdo->prepare(
                    'DELETE FROM user_player_transfers WHERE userplayer_id IN (SELECT id FROM user_players WHERE team_id = ?)'
                )->execute([(int)$teamId]);
                echo 'OK parity roster restored (' . count($snapshotIds) . " players)\n";
            }
        }
        if ($parityTarget === 'cake2') {
            $snapshotRows = $pdo->query(
                'SELECT * FROM user_players WHERE team_id = ' . (int)$teamId . ' AND isretired = 0 ORDER BY id ASC'
            )->fetchAll(PDO::FETCH_ASSOC);
            $rosterDir = dirname($rosterFile);
            if (!is_dir($rosterDir)) {
                mkdir($rosterDir, 0777, true);
            }
            file_put_contents($rosterFile, json_encode($snapshotRows, JSON_UNESCAPED_UNICODE));
            echo 'OK parity roster snapshot saved (' . count($snapshotRows) . " players)\n";
        }
    }
}
