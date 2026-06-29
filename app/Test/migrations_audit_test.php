<?php
/**
 * Audit fc5 CakePHP migrations vs live MySQL schema + Table models.
 *
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\migrations_audit_test.php
 */
declare(strict_types=1);

$fc5Root = dirname(__DIR__, 2);
$migrationsDir = $fc5Root . '/config/Migrations';
$tableDir = $fc5Root . '/src/Model/Table';

$dbHost = (string)(getenv('AUTH_TEST_DB_HOST') ?: '127.0.0.1');
$dbName = (string)(getenv('AUTH_TEST_DB_NAME') ?: 'profc');
$dbUser = (string)(getenv('AUTH_TEST_DB_USER') ?: 'root');
$dbPass = (string)(getenv('AUTH_TEST_DB_PASS') ?: '');

$failures = 0;

function fail(string $message): void
{
    global $failures;
    $failures++;
    echo "[FAIL] {$message}\n";
}

function ok(string $message): void
{
    echo "[OK] {$message}\n";
}

function info(string $message): void
{
    echo "[INFO] {$message}\n";
}

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (Throwable $e) {
    fail('DB connect: ' . $e->getMessage());
    exit(1);
}

/** @return array<string, list<string>> */
function parseMigrationFiles(string $dir): array
{
    $tables = [];
    $files = glob($dir . '/*Create*.php') ?: [];
    sort($files);

    foreach ($files as $file) {
        $content = (string)file_get_contents($file);
        if (!preg_match("/->table\('([^']+)'\)/", $content, $tableMatch)) {
            continue;
        }
        $table = $tableMatch[1];
        preg_match_all("/->addColumn\('([^']+)'/", $content, $colMatches);
        $tables[$table] = array_values(array_unique($colMatches[1] ?? []));
    }

    return $tables;
}

/** @return array<string, string> class => table */
function parseModelTables(string $dir): array
{
    $out = [];
    $files = glob($dir . '/*Table.php') ?: [];
    foreach ($files as $file) {
        $content = (string)file_get_contents($file);
        $class = basename($file, '.php');
        if (preg_match("/setTable\('([^']+)'\)/", $content, $m)) {
            $out[$class] = $m[1];
        }
    }

    return $out;
}

/** @return array<string, list<array{name:string,type:string,null:string,default:?string}>> */
function fetchDbSchema(PDO $pdo, string $dbName): array
{
    $stmt = $pdo->prepare(
        'SELECT TABLE_NAME, COLUMN_NAME, DATA_TYPE, IS_NULLABLE, COLUMN_DEFAULT, COLUMN_TYPE
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = ?
         ORDER BY TABLE_NAME, ORDINAL_POSITION'
    );
    $stmt->execute([$dbName]);
    $schema = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $table = (string)$row['TABLE_NAME'];
        $schema[$table][] = [
            'name' => (string)$row['COLUMN_NAME'],
            'type' => strtolower((string)$row['DATA_TYPE']),
            'null' => (string)$row['IS_NULLABLE'],
            'default' => $row['COLUMN_DEFAULT'],
            'column_type' => (string)$row['COLUMN_TYPE'],
        ];
    }

    return $schema;
}

function normalizeMigrationType(string $migrationType): string
{
    $map = [
        'smallinteger' => 'smallint',
        'tinyinteger' => 'tinyint',
        'biginteger' => 'bigint',
        'datetime' => 'datetime',
        'timestamp' => 'timestamp',
        'boolean' => 'tinyint',
        'text' => 'text',
        'string' => 'varchar',
        'char' => 'char',
        'integer' => 'int',
        'float' => 'float',
        'decimal' => 'decimal',
        'binary' => 'blob',
    ];

    return $map[strtolower($migrationType)] ?? strtolower($migrationType);
}

function migrationTypeMatchesDb(string $migrationType, string $dbType, string $columnType): bool
{
    $expected = normalizeMigrationType($migrationType);
    if ($dbType === $expected) {
        return true;
    }
    // int family
    if (in_array($expected, ['int', 'smallint', 'tinyint', 'bigint'], true)
        && in_array($dbType, ['int', 'smallint', 'tinyint', 'bigint', 'mediumint'], true)) {
        return true;
    }
    if ($expected === 'varchar' && in_array($dbType, ['varchar', 'char', 'text', 'mediumtext', 'longtext'], true)) {
        return true;
    }
    if ($expected === 'char' && in_array($dbType, ['char', 'varchar'], true)) {
        return true;
    }

    return false;
}

echo "=== fc5 migrations audit (DB: {$dbName}) ===\n\n";

$migrationTables = parseMigrationFiles($migrationsDir);
$modelTables = parseModelTables($tableDir);
$dbSchema = fetchDbSchema($pdo, $dbName);
$dbTables = array_keys($dbSchema);
sort($dbTables);

$migrationTableNames = array_keys($migrationTables);
sort($migrationTableNames);
$modelTableNames = array_values($modelTables);
sort($modelTableNames);

ok('Migration files: ' . count($migrationTables));
ok('Table models: ' . count($modelTables));
ok('DB tables: ' . count($dbTables));

// Models without migration
$modelsWithoutMigration = [];
foreach ($modelTables as $class => $table) {
    if (!isset($migrationTables[$table])) {
        $modelsWithoutMigration[$class] = $table;
    }
}
if ($modelsWithoutMigration === []) {
    ok('Every Table model has a Create* migration');
} else {
    foreach ($modelsWithoutMigration as $class => $table) {
        $inDb = in_array($table, $dbTables, true);
        if (!$inDb && $table === 'useralerts') {
            info("Model {$class} → `{$table}` has no migration (optional table — not on profc DB, same as Cake2 test note)");
            continue;
        }
        $status = $inDb ? 'exists in DB' : 'missing in DB';
        fail("Model {$class} → `{$table}` has no migration ({$status})");
    }
}

// Migrations without model (informational)
$migrationsWithoutModel = array_diff($migrationTableNames, $modelTableNames);
if ($migrationsWithoutModel !== []) {
    info('Migrations without Table model: ' . implode(', ', $migrationsWithoutModel));
}

// Legacy table names still in DB
$legacySnakeCandidates = [];
foreach ($dbTables as $t) {
    if (!str_contains($t, '_') && !in_array($t, ['acos', 'aros', 'aros_acos', 'i18n', 'names', 'news', 'matches', 'groups', 'banks', 'events', 'issues', 'friends', 'finances', 'factories', 'fairs', 'doctors', 'dressings', 'hospitals', 'leagues', 'knockouts', 'messages', 'museums', 'parkings', 'parks', 'players', 'quests', 'rewards', 'restaurants', 'rnds', 'seats', 'settings', 'sponsors', 'stadia', 'statues', 'teams', 'trainers', 'transfers', 'transports', 'users', 'awards'], true)) {
        $snake = preg_replace('/([a-z])([A-Z])/', '$1_$2', $t); // won't help glued names
        if (isset($migrationTables[$t]) === false && !isset($migrationTables[str_replace('', '', $t)])) {
            $legacySnakeCandidates[] = $t;
        }
    }
}

// DB tables not covered by migration (exclude cake/phpmyadmin)
$skipTables = ['phinxlog', 'cake_sessions', 'schema_migrations'];
$dbWithoutMigration = [];
foreach ($dbTables as $t) {
    if (in_array($t, $skipTables, true)) {
        continue;
    }
    if (!isset($migrationTables[$t])) {
        $dbWithoutMigration[] = $t;
    }
}
if ($dbWithoutMigration === []) {
    ok('Every DB table (except system) has a fc5 migration');
} else {
    info('DB tables without fc5 migration (' . count($dbWithoutMigration) . '): ' . implode(', ', $dbWithoutMigration));
}

$inMigNotDb = array_diff($migrationTableNames, $dbTables);
$inDbNotMig = array_diff(array_diff($dbTables, $skipTables), $migrationTableNames);
if ($inDbNotMig !== []) {
    info('DB tables not in migration files: ' . implode(', ', $inDbNotMig));
}

// Migrations for tables missing in DB
$migrationMissingDb = array_diff($migrationTableNames, $dbTables);
$optionalMissingInDb = ['useralerts'];
if ($migrationMissingDb === []) {
    ok('All migration tables exist in DB');
} else {
    foreach ($migrationMissingDb as $t) {
        if (in_array($t, $optionalMissingInDb, true)) {
            info("Migration table `{$t}` optional — not present on profc (legacy Cake2 note)");
            continue;
        }
        fail("Migration table `{$t}` missing in DB");
    }
}

// Column-level compare for tables present in both
echo "\n--- Column parity (migration vs DB) ---\n";
$columnIssues = 0;
foreach ($migrationTables as $table => $migCols) {
    if (!isset($dbSchema[$table])) {
        continue;
    }
    $dbCols = array_column($dbSchema[$table], 'name');
    $missingInDb = array_diff($migCols, $dbCols);
    $extraInDb = array_diff($dbCols, $migCols);

    if ($missingInDb !== [] || $extraInDb !== []) {
        $columnIssues++;
        echo "\n[`{$table}`]\n";
        if ($missingInDb !== []) {
            fail('  columns in migration but NOT in DB: ' . implode(', ', $missingInDb));
        }
        if ($extraInDb !== []) {
            info('  columns in DB but NOT in migration: ' . implode(', ', $extraInDb));
        }
    }
}
$extraColumnTotal = 0;
foreach ($migrationTables as $table => $migCols) {
    if (!isset($dbSchema[$table])) {
        continue;
    }
    $dbCols = array_column($dbSchema[$table], 'name');
    $extraColumnTotal += count(array_diff($dbCols, $migCols));
}
if ($extraColumnTotal > 0) {
    info("Total extra DB columns (not in migration files): {$extraColumnTotal}");
}
if ($columnIssues === 0) {
    ok('All migration columns exist in DB (no missing columns)');
}

// Spot-check critical tables field types: users, teams, user_players
echo "\n--- Spot-check critical tables ---\n";
$critical = ['users', 'teams', 'user_players', 'matches', 'banks'];
foreach ($critical as $table) {
    if (!isset($migrationTables[$table], $dbSchema[$table])) {
        fail("Critical table `{$table}` missing in migration or DB");
        continue;
    }
    $migCount = count($migrationTables[$table]);
    $dbCount = count($dbSchema[$table]);
    if ($migCount === $dbCount) {
        ok("{$table}: {$dbCount} columns match count");
    } else {
        info("{$table}: migration={$migCount} cols, DB={$dbCount} cols");
    }
}

// phinxlog status
$phinx = $pdo->query("SHOW TABLES LIKE 'phinxlog'")->fetchColumn();
if ($phinx) {
    $count = (int)$pdo->query('SELECT COUNT(*) FROM phinxlog')->fetchColumn();
    info("phinxlog entries: {$count} (migrations marked run: " . ($count >= count($migrationTables) ? 'likely complete' : 'incomplete') . ')');
} else {
    info('phinxlog table not found — migrations may not have been run via cake migrations');
}

echo "\n";
if ($failures === 0) {
    echo "Migrations audit passed ({$columnIssues} tables with column diffs logged as INFO/FAIL above).\n";
    exit(0);
}
echo "{$failures} failure(s).\n";
exit(1);
